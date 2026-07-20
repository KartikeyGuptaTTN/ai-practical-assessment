<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Service;

use Drupal\ticket_manager\Exception\InvalidTransitionException;

/**
 * Enforces ticket status transition rules (single source of truth).
 */
final class TicketStateMachine {

  /**
   * Allowed transitions keyed by current status.
   */
  private const TRANSITIONS = [
    'open' => ['in_progress', 'cancelled'],
    'in_progress' => ['resolved', 'cancelled'],
    'resolved' => ['closed'],
    'closed' => [],
    'cancelled' => [],
  ];

  /**
   * Human-readable labels for transition buttons.
   */
  private const LABELS = [
    'in_progress' => 'Start progress',
    'cancelled' => 'Cancel',
    'resolved' => 'Resolve',
    'closed' => 'Close',
  ];

  /**
   * Returns allowed next status values for a current status.
   *
   * @return string[]
   *   List of status machine values.
   */
  public function getAllowedTransitions(string $current): array {
    return self::TRANSITIONS[$current] ?? [];
  }

  /**
   * Asserts a transition is valid or throws.
   *
   * @throws \Drupal\ticket_manager\Exception\InvalidTransitionException
   */
  public function assertTransition(string $from, string $to): void {
    if (!in_array($to, $this->getAllowedTransitions($from), TRUE)) {
      throw new InvalidTransitionException($from, $to);
    }
  }

  /**
   * Returns transition options for API responses.
   *
   * @return array<int, array{status: string, label: string}>
   *   Transition options.
   */
  public function getTransitionOptions(string $current): array {
    $options = [];
    foreach ($this->getAllowedTransitions($current) as $status) {
      $options[] = [
        'status' => $status,
        'label' => self::LABELS[$status] ?? ucfirst(str_replace('_', ' ', $status)),
      ];
    }
    return $options;
  }

}
