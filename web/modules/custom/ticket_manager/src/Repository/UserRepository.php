<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Repository;

use Drupal\Core\Database\Connection;

/**
 * Data access for seeded ticket_user records.
 */
final class UserRepository {

  public function __construct(
    private readonly Connection $database,
  ) {}

  /**
   * Returns all seeded users.
   *
   * @return array<int, array<string, mixed>>
   */
  public function findAll(): array {
    return $this->database->select('ticket_user', 'u')
      ->fields('u', ['id', 'name', 'email', 'role'])
      ->orderBy('name')
      ->execute()
      ->fetchAll(\PDO::FETCH_ASSOC);
  }

  /**
   * Checks whether a user exists.
   */
  public function exists(int $id): bool {
    return (bool) $this->database->select('ticket_user', 'u')
      ->fields('u', ['id'])
      ->condition('id', $id)
      ->range(0, 1)
      ->execute()
      ->fetchField();
  }

  /**
   * Loads a user by ID.
   *
   * @return array<string, mixed>|null
   */
  public function findById(int $id): ?array {
    $row = $this->database->select('ticket_user', 'u')
      ->fields('u', ['id', 'name', 'email', 'role'])
      ->condition('id', $id)
      ->execute()
      ->fetchAssoc();

    return $row ?: NULL;
  }

}
