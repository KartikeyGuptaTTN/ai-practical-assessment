<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Repository;

use Drupal\Core\Database\Connection;

/**
 * Data access for ticket comments.
 */
final class CommentRepository {

  public function __construct(
    private readonly Connection $database,
  ) {}

  /**
   * Lists comments for a ticket ordered oldest first.
   *
   * @return array<int, array<string, mixed>>
   */
  public function findByTicketId(int $ticketId): array {
    $db_query = $this->database->select('ticket_comment', 'c');
    $db_query->fields('c', ['id', 'ticket_id', 'message', 'created_at']);
    $db_query->innerJoin('ticket_user', 'u', 'c.created_by = u.id');
    $db_query->addField('u', 'id', 'creator_id');
    $db_query->addField('u', 'name', 'creator_name');
    $db_query->condition('c.ticket_id', $ticketId);
    $db_query->orderBy('c.created_at', 'ASC');

    return $db_query->execute()->fetchAll(\PDO::FETCH_ASSOC);
  }

  /**
   * Inserts a comment and returns the new ID.
   */
  public function create(int $ticketId, int $createdBy, string $message): int {
    return (int) $this->database->insert('ticket_comment')
      ->fields([
        'ticket_id' => $ticketId,
        'message' => $message,
        'created_by' => $createdBy,
      ])
      ->execute();
  }

  /**
   * Loads a single comment with author info.
   *
   * @return array<string, mixed>|null
   */
  public function findById(int $id): ?array {
    $db_query = $this->database->select('ticket_comment', 'c');
    $db_query->fields('c', ['id', 'ticket_id', 'message', 'created_at']);
    $db_query->innerJoin('ticket_user', 'u', 'c.created_by = u.id');
    $db_query->addField('u', 'id', 'creator_id');
    $db_query->addField('u', 'name', 'creator_name');
    $db_query->condition('c.id', $id);

    $row = $db_query->execute()->fetchAssoc();
    return $row ?: NULL;
  }

}
