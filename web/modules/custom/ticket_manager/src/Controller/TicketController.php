<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Controller;

use Drupal\ticket_manager\Service\CommentService;
use Drupal\ticket_manager\Service\TicketSerializer;
use Drupal\ticket_manager\Service\TicketService;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ticket REST endpoints.
 */
final class TicketController extends ApiControllerBase {

  public function __construct(
    private readonly TicketService $ticketService,
    private readonly CommentService $commentService,
    private readonly TicketSerializer $serializer,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('ticket_manager.ticket_service'),
      $container->get('ticket_manager.comment_service'),
      $container->get('ticket_manager.serializer'),
    );
  }

  /**
   * Lists tickets.
   */
  public function list(Request $request): JsonResponse {
    $rows = $this->ticketService->listTickets(
      $request->query->get('q'),
      $request->query->get('status'),
      $request->query->get('priority'),
      $request->query->get('assignedTo'),
    );

    $tickets = array_map(
      fn(array $row): array => $this->serializer->ticket($row),
      $rows,
    );

    return $this->jsonCollection($tickets);
  }

  /**
   * Creates a ticket.
   */
  public function createTicket(Request $request): JsonResponse {
    $row = $this->ticketService->createTicket(
      $this->decodeJson($request),
      (int) $this->getActAsUserId($request),
    );

    return $this->json($this->serializer->ticket($row), Response::HTTP_CREATED);
  }

  /**
   * Returns a single ticket with comments.
   */
  public function get(int $ticket): JsonResponse {
    $row = $this->ticketService->getTicket($ticket);
    $comments = $this->commentService->listComments($ticket);

    return $this->json($this->serializer->ticket($row, $comments));
  }

  /**
   * Updates ticket fields.
   */
  public function update(int $ticket, Request $request): JsonResponse {
    $row = $this->ticketService->updateTicket($ticket, $this->decodeJson($request));
    return $this->json($this->serializer->ticket($row));
  }

  /**
   * Returns allowed status transitions.
   */
  public function transitions(int $ticket): JsonResponse {
    return $this->json($this->ticketService->getTransitions($ticket));
  }

  /**
   * Updates ticket status.
   */
  public function updateStatus(int $ticket, Request $request): JsonResponse {
    $row = $this->ticketService->updateStatus($ticket, $this->decodeJson($request));
    return $this->json($this->serializer->ticket($row));
  }

}
