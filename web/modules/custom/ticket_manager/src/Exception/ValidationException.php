<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Exception;

/**
 * Thrown when request validation fails.
 */
class ValidationException extends \Exception {

  /**
   * Constructs a validation exception.
   */
  public function __construct(
    string $message,
    public readonly string $errorCode = 'VALIDATION_ERROR',
  ) {
    parent::__construct($message);
  }

}
