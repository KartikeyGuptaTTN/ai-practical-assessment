<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Service;

/**
 * Serializes database rows to API JSON shapes.
 */
final class TicketSerializer {

  /**
   * Formats a ticket list/detail row.
   *
   * @param array<string, mixed> $row
   * @param array<int, array<string, mixed>> $comments
   *
   * @return array<string, mixed>
   */
  public function ticket(array $row, array $comments = []): array {
    $payload = [
      'id' => (int) $row['id'],
      'title' => $row['title'],
      'description' => $row['description'],
      'priority' => $row['priority'],
      'status' => $row['status'],
      'assignedTo' => $this->userRef($this->toIntOrNull($row['assignee_id'] ?? NULL), $row['assignee_name'] ?? NULL),
      'createdBy' => $this->userRef((int) $row['creator_id'], (string) $row['creator_name']),
      'createdAt' => $this->formatDateTime($row['created_at']),
      'updatedAt' => $this->formatDateTime($row['updated_at']),
    ];

    if ($comments !== []) {
      $payload['comments'] = array_map(fn(array $comment): array => $this->comment($comment), $comments);
    }

    return $payload;
  }

  /**
   * Formats a comment row.
   *
   * @param array<string, mixed> $row
   *
   * @return array<string, mixed>
   */
  public function comment(array $row): array {
    return [
      'id' => (int) $row['id'],
      'message' => $row['message'],
      'createdBy' => $this->userRef((int) $row['creator_id'], (string) $row['creator_name']),
      'createdAt' => $this->formatDateTime($row['created_at']),
    ];
  }

  /**
   * Formats a seeded user row.
   *
   * @param array<string, mixed> $row
   *
   * @return array<string, mixed>
   */
  public function user(array $row): array {
    return [
      'id' => (int) $row['id'],
      'name' => $row['name'],
      'email' => $row['email'],
      'role' => $row['role'],
    ];
  }

  /**
   * Converts mixed DB value to int or NULL.
   */
  private function toIntOrNull(mixed $value): ?int {
    if ($value === NULL || $value === '') {
      return NULL;
    }

    return (int) $value;
  }

  /**
   * Builds a user reference or null.
   *
   * @return array{id: int, name: string}|null
   */
  private function userRef(?int $id, ?string $name): ?array {
    if ($id === NULL || $name === NULL) {
      return NULL;
    }

    return [
      'id' => $id,
      'name' => $name,
    ];
  }

  /**
   * Converts MySQL datetime (app timezone) to ISO-8601 UTC.
   */
  private function formatDateTime(?string $datetime): ?string {
    if ($datetime === NULL || $datetime === '') {
      return NULL;
    }

    try {
      $storageTimezone = new \DateTimeZone(date_default_timezone_get());
      $date = new \DateTimeImmutable($datetime, $storageTimezone);

      return $date->setTimezone(new \DateTimeZone('UTC'))->format('c');
    }
    catch (\Exception) {
      return NULL;
    }
  }

}
