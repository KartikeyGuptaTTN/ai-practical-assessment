<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Exception;

/**
 * Thrown when a ticket status transition is not allowed.
 */
class InvalidTransitionException extends \Exception {

  /**
   * {@inheritdoc}
   */
  public function __construct(string $from, string $to) {
    parent::__construct(sprintf('Cannot transition from %s to %s', $from, $to));
  }

}
