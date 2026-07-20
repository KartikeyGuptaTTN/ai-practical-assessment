<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Service;

use Drupal\ticket_manager\Exception\NotFoundException;
use Drupal\ticket_manager\Repository\TicketRepository;

/**
 * Ticket business logic orchestration.
 */
final class TicketService {

  public function __construct(
    private readonly TicketRepository $ticketRepository,
    private readonly TicketStateMachine $stateMachine,
    private readonly TicketValidator $validator,
  ) {}

  /**
   * Lists tickets with optional filters.
   *
   * @return array<int, array<string, mixed>>
   */
  public function listTickets(
    ?string $query,
    ?string $status,
    ?string $priority = NULL,
    ?string $assignedTo = NULL,
  ): array {
    return $this->ticketRepository->findAll($query, $status, $priority, $assignedTo);
  }

  /**
   * Loads a ticket row.
   *
   * @return array<string, mixed>
   *
   * @throws \Drupal\ticket_manager\Exception\NotFoundException
   */
  public function getTicket(int $id): array {
    $ticket = $this->ticketRepository->findById($id);
    if ($ticket === NULL) {
      throw new NotFoundException('Ticket not found');
    }

    return $ticket;
  }

  /**
   * Creates a ticket.
   *
   * @param array<string, mixed> $data
   *
   * @return array<string, mixed>
   */
  public function createTicket(array $data, int $createdBy): array {
    $this->validator->validateCreateTicket($data, $createdBy);

    $id = $this->ticketRepository->create([
      'title' => trim((string) $data['title']),
      'description' => trim((string) $data['description']),
      'priority' => (string) ($data['priority'] ?? 'medium'),
      'assigned_to' => $this->normalizeAssignee($data['assignedTo'] ?? NULL),
      'created_by' => $createdBy,
      'status' => 'open',
    ]);

    return $this->getTicket($id);
  }

  /**
   * Updates mutable ticket fields.
   *
   * @param array<string, mixed> $data
   *
   * @return array<string, mixed>
   */
  public function updateTicket(int $id, array $data): array {
    $this->getTicket($id);
    $this->validator->validateUpdateTicket($data);

    $fields = [];
    if (array_key_exists('title', $data)) {
      $fields['title'] = trim((string) $data['title']);
    }
    if (array_key_exists('description', $data)) {
      $fields['description'] = trim((string) $data['description']);
    }
    if (array_key_exists('priority', $data)) {
      $fields['priority'] = (string) $data['priority'];
    }
    if (array_key_exists('assignedTo', $data)) {
      $fields['assigned_to'] = $this->normalizeAssignee($data['assignedTo']);
    }

    $this->ticketRepository->update($id, $fields);
    return $this->getTicket($id);
  }

  /**
   * Returns allowed transitions for a ticket.
   *
   * @return array{currentStatus: string, allowedTransitions: array<int, array<string, string>>}
   */
  public function getTransitions(int $id): array {
    $ticket = $this->getTicket($id);

    return [
      'currentStatus' => (string) $ticket['status'],
      'allowedTransitions' => $this->stateMachine->getTransitionOptions((string) $ticket['status']),
    ];
  }

  /**
   * Updates ticket status via state machine rules.
   *
   * @param array<string, mixed> $data
   *
   * @return array<string, mixed>
   */
  public function updateStatus(int $id, array $data): array {
    $ticket = $this->getTicket($id);
    $newStatus = $this->validator->validateStatusUpdate($data);

    $this->stateMachine->assertTransition((string) $ticket['status'], $newStatus);
    $this->ticketRepository->updateStatus($id, $newStatus);

    return $this->getTicket($id);
  }

  /**
   * Normalizes assignee input to int or NULL.
   */
  private function normalizeAssignee(mixed $assignee): ?int {
    if ($assignee === NULL || $assignee === '') {
      return NULL;
    }

    return (int) $assignee;
  }

}
