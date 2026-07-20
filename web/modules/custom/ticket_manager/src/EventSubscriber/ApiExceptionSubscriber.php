<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\EventSubscriber;

use Drupal\ticket_manager\Exception\InvalidTransitionException;
use Drupal\ticket_manager\Exception\NotFoundException;
use Drupal\ticket_manager\Exception\ValidationException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Maps domain exceptions to JSON API error responses.
 */
final class ApiExceptionSubscriber implements EventSubscriberInterface {

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [
      KernelEvents::EXCEPTION => ['onException', 200],
    ];
  }

  /**
   * Converts known exceptions to JSON responses on API routes.
   */
  public function onException(ExceptionEvent $event): void {
    $request = $event->getRequest();
    if (!str_starts_with($request->getPathInfo(), '/api')) {
      return;
    }

    $throwable = $event->getThrowable();

    if ($throwable instanceof ValidationException) {
      $event->setResponse(new JsonResponse([
        'error' => $throwable->getMessage(),
        'code' => $throwable->errorCode,
      ], Response::HTTP_BAD_REQUEST));
      $event->stopPropagation();
      return;
    }

    if ($throwable instanceof NotFoundException) {
      $event->setResponse(new JsonResponse([
        'error' => $throwable->getMessage(),
        'code' => $throwable->errorCode,
      ], Response::HTTP_NOT_FOUND));
      $event->stopPropagation();
      return;
    }

    if ($throwable instanceof InvalidTransitionException) {
      $event->setResponse(new JsonResponse([
        'error' => $throwable->getMessage(),
        'code' => 'INVALID_TRANSITION',
      ], Response::HTTP_UNPROCESSABLE_ENTITY));
      $event->stopPropagation();
    }
  }

}
