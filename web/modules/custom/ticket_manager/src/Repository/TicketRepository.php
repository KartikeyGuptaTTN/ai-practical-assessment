<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Repository;

use Drupal\Core\Database\Connection;

/**
 * Data access for ticket records.
 */
final class TicketRepository {

  public function __construct(
    private readonly Connection $database,
  ) {}

  /**
   * Lists tickets with optional search and status filter.
   *
   * @return array<int, array<string, mixed>>
   */
  public function findAll(
    ?string $query = NULL,
    ?string $status = NULL,
    ?string $priority = NULL,
    ?string $assignedTo = NULL,
  ): array {
    $db_query = $this->database->select('ticket', 't');
    $db_query->fields('t');
    $db_query->leftJoin('ticket_user', 'assignee', 't.assigned_to = assignee.id');
    $db_query->addField('assignee', 'id', 'assignee_id');
    $db_query->addField('assignee', 'name', 'assignee_name');
    $db_query->innerJoin('ticket_user', 'creator', 't.created_by = creator.id');
    $db_query->addField('creator', 'id', 'creator_id');
    $db_query->addField('creator', 'name', 'creator_name');

    if ($status !== NULL && $status !== '') {
      $db_query->condition('t.status', $status);
    }

    if ($priority !== NULL && $priority !== '') {
      $db_query->condition('t.priority', $priority);
    }

    if ($assignedTo !== NULL && $assignedTo !== '') {
      $db_query->condition('t.assigned_to', (int) $assignedTo);
    }

    if ($query !== NULL && $query !== '') {
      $or = $db_query->orConditionGroup()
        ->condition('t.title', '%' . $this->database->escapeLike($query) . '%', 'LIKE')
        ->condition('t.description', '%' . $this->database->escapeLike($query) . '%', 'LIKE');
      $db_query->condition($or);
    }

    $db_query->orderBy('t.updated_at', 'DESC');

    return $db_query->execute()->fetchAll(\PDO::FETCH_ASSOC);
  }

  /**
   * Loads a ticket row with joined user names.
   *
   * @return array<string, mixed>|null
   */
  public function findById(int $id): ?array {
    $db_query = $this->database->select('ticket', 't');
    $db_query->fields('t');
    $db_query->leftJoin('ticket_user', 'assignee', 't.assigned_to = assignee.id');
    $db_query->addField('assignee', 'id', 'assignee_id');
    $db_query->addField('assignee', 'name', 'assignee_name');
    $db_query->innerJoin('ticket_user', 'creator', 't.created_by = creator.id');
    $db_query->addField('creator', 'id', 'creator_id');
    $db_query->addField('creator', 'name', 'creator_name');
    $db_query->condition('t.id', $id);

    $row = $db_query->execute()->fetchAssoc();
    return $row ?: NULL;
  }

  /**
   * Inserts a ticket and returns the new ID.
   *
   * @param array<string, mixed> $data
   */
  public function create(array $data): int {
    return (int) $this->database->insert('ticket')
      ->fields([
        'title' => $data['title'],
        'description' => $data['description'],
        'priority' => $data['priority'],
        'status' => $data['status'] ?? 'open',
        'assigned_to' => $data['assigned_to'] ?? NULL,
        'created_by' => $data['created_by'],
      ])
      ->execute();
  }

  /**
   * Updates mutable ticket fields (not status).
   *
   * @param array<string, mixed> $data
   */
  public function update(int $id, array $data): void {
    if ($data === []) {
      return;
    }

    $this->database->update('ticket')
      ->fields($data)
      ->condition('id', $id)
      ->execute();
  }

  /**
   * Updates ticket status.
   */
  public function updateStatus(int $id, string $status): void {
    $this->database->update('ticket')
      ->fields(['status' => $status])
      ->condition('id', $id)
      ->execute();
  }

}
