<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Service;

use Drupal\ticket_manager\Exception\ValidationException;
use Drupal\ticket_manager\Repository\UserRepository;

/**
 * Validates ticket and comment input.
 */
final class TicketValidator {

  /**
   * Valid priority values.
   */
  private const PRIORITIES = ['low', 'medium', 'high'];

  /**
   * Valid status values.
   */
  private const STATUSES = ['open', 'in_progress', 'resolved', 'closed', 'cancelled'];

  public function __construct(
    private readonly UserRepository $userRepository,
  ) {}

  /**
   * Validates create-ticket payload.
   *
   * @param array<string, mixed> $data
   *
   * @throws \Drupal\ticket_manager\Exception\ValidationException
   */
  public function validateCreateTicket(array $data, ?int $createdBy): void {
    $this->assertActAsUser($createdBy);
    $this->assertRequiredString($data['title'] ?? NULL, 'Title is required', 255);
    $this->assertRequiredString($data['description'] ?? NULL, 'Description is required', 5000);
    $this->assertPriority($data['priority'] ?? 'medium');

    if (array_key_exists('assignedTo', $data) && $data['assignedTo'] !== NULL && $data['assignedTo'] !== '') {
      $this->assertUserExists((int) $data['assignedTo']);
    }
  }

  /**
   * Validates update-ticket payload.
   *
   * @param array<string, mixed> $data
   *
   * @throws \Drupal\ticket_manager\Exception\ValidationException
   */
  public function validateUpdateTicket(array $data): void {
    if ($data === []) {
      throw new ValidationException('No fields provided to update');
    }

    if (array_key_exists('title', $data)) {
      $this->assertRequiredString($data['title'], 'Title is required', 255);
    }

    if (array_key_exists('description', $data)) {
      $this->assertRequiredString($data['description'], 'Description is required', 5000);
    }

    if (array_key_exists('priority', $data)) {
      $this->assertPriority((string) $data['priority']);
    }

    if (array_key_exists('assignedTo', $data)) {
      if ($data['assignedTo'] === NULL || $data['assignedTo'] === '') {
        return;
      }
      $this->assertUserExists((int) $data['assignedTo']);
    }
  }

  /**
   * Validates status update payload.
   *
   * @param array<string, mixed> $data
   *
   * @throws \Drupal\ticket_manager\Exception\ValidationException
   */
  public function validateStatusUpdate(array $data): string {
    $status = $data['status'] ?? NULL;
    if (!is_string($status) || $status === '') {
      throw new ValidationException('Status is required');
    }

    if (!in_array($status, self::STATUSES, TRUE)) {
      throw new ValidationException('Invalid status value');
    }

    return $status;
  }

  /**
   * Validates comment payload.
   *
   * @param array<string, mixed> $data
   *
   * @throws \Drupal\ticket_manager\Exception\ValidationException
   */
  public function validateComment(array $data, ?int $createdBy): string {
    $this->assertActAsUser($createdBy);
    return $this->assertRequiredString($data['message'] ?? NULL, 'Comment message is required', 2000);
  }

  /**
   * Asserts Act-as-user header is present and valid.
   *
   * @throws \Drupal\ticket_manager\Exception\ValidationException
   */
  public function assertActAsUser(?int $userId): void {
    if ($userId === NULL || $userId <= 0) {
      throw new ValidationException('X-Act-As-User header is required');
    }

    $this->assertUserExists($userId);
  }

  /**
   * Asserts a user exists.
   *
   * @throws \Drupal\ticket_manager\Exception\ValidationException
   */
  private function assertUserExists(int $userId): void {
    if (!$this->userRepository->exists($userId)) {
      throw new ValidationException('User not found');
    }
  }

  /**
   * Asserts priority is valid.
   *
   * @throws \Drupal\ticket_manager\Exception\ValidationException
   */
  private function assertPriority(string $priority): void {
    if (!in_array($priority, self::PRIORITIES, TRUE)) {
      throw new ValidationException('Invalid priority value');
    }
  }

  /**
   * Asserts a required string field.
   *
   * @throws \Drupal\ticket_manager\Exception\ValidationException
   */
  private function assertRequiredString(mixed $value, string $message, int $maxLength): string {
    if (!is_string($value)) {
      throw new ValidationException($message);
    }

    $trimmed = trim($value);
    if ($trimmed === '') {
      throw new ValidationException($message);
    }

    if (mb_strlen($trimmed) > $maxLength) {
      throw new ValidationException(sprintf('%s must not exceed %d characters', $message, $maxLength));
    }

    return $trimmed;
  }

}
