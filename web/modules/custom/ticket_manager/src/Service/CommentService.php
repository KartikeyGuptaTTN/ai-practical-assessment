<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Service;

use Drupal\ticket_manager\Exception\NotFoundException;
use Drupal\ticket_manager\Repository\CommentRepository;
use Drupal\ticket_manager\Repository\TicketRepository;

/**
 * Comment business logic orchestration.
 */
final class CommentService {

  public function __construct(
    private readonly CommentRepository $commentRepository,
    private readonly TicketRepository $ticketRepository,
    private readonly TicketValidator $validator,
  ) {}

  /**
   * Lists comments for a ticket.
   *
   * @return array<int, array<string, mixed>>
   */
  public function listComments(int $ticketId): array {
    $this->assertTicketExists($ticketId);
    return $this->commentRepository->findByTicketId($ticketId);
  }

  /**
   * Adds a comment to a ticket.
   *
   * @param array<string, mixed> $data
   *
   * @return array<string, mixed>
   */
  public function addComment(int $ticketId, array $data, int $createdBy): array {
    $this->assertTicketExists($ticketId);
    $message = $this->validator->validateComment($data, $createdBy);

    $commentId = $this->commentRepository->create($ticketId, $createdBy, $message);
    $comment = $this->commentRepository->findById($commentId);

    if ($comment === NULL) {
      throw new NotFoundException('Comment not found');
    }

    return $comment;
  }

  /**
   * Asserts ticket exists.
   *
   * @throws \Drupal\ticket_manager\Exception\NotFoundException
   */
  private function assertTicketExists(int $ticketId): void {
    if ($this->ticketRepository->findById($ticketId) === NULL) {
      throw new NotFoundException('Ticket not found');
    }
  }

}
