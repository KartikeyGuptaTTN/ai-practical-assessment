<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Adds CORS headers for local React development on API routes.
 */
final class CorsSubscriber implements EventSubscriberInterface {

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [
      KernelEvents::REQUEST => ['onRequest', 100],
      KernelEvents::RESPONSE => ['onResponse', 0],
    ];
  }

  /**
   * Handles CORS preflight requests.
   */
  public function onRequest(RequestEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }

    $request = $event->getRequest();
    if (!str_starts_with($request->getPathInfo(), '/api')) {
      return;
    }

    if ($request->getMethod() !== 'OPTIONS') {
      return;
    }

    $response = new Response();
    $this->applyCorsHeaders($response, $request->headers->get('Origin', '*'));
    $event->setResponse($response);
  }

  /**
   * Adds CORS headers to API responses.
   */
  public function onResponse(ResponseEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }

    $request = $event->getRequest();
    if (!str_starts_with($request->getPathInfo(), '/api')) {
      return;
    }

    $this->applyCorsHeaders($event->getResponse(), $request->headers->get('Origin', '*'));
  }

  /**
   * Applies permissive CORS headers for local development.
   */
  private function applyCorsHeaders(Response $response, string $origin): void {
    $response->headers->set('Access-Control-Allow-Origin', $origin === '' ? '*' : $origin);
    $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PATCH, OPTIONS');
    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, X-Act-As-User');
    $response->headers->set('Access-Control-Max-Age', '3600');
  }

}
