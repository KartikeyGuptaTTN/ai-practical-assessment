<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Exception;

/**
 * Thrown when a requested resource does not exist.
 */
class NotFoundException extends \Exception {

  /**
   * Constructs a not-found exception.
   */
  public function __construct(
    string $message,
    public readonly string $errorCode = 'NOT_FOUND',
  ) {
    parent::__construct($message);
  }

}
