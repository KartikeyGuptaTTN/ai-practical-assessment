<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Base helpers for JSON API controllers.
 */
abstract class ApiControllerBase extends ControllerBase {

  /**
   * Decodes JSON request body.
   *
   * @return array<string, mixed>
   */
  protected function decodeJson(Request $request): array {
    $content = $request->getContent();
    if ($content === '') {
      return [];
    }

    $data = json_decode($content, TRUE);
    return is_array($data) ? $data : [];
  }

  /**
   * Reads Act-as-user header.
   */
  protected function getActAsUserId(Request $request): ?int {
    $header = $request->headers->get('X-Act-As-User');
    if ($header === NULL || $header === '') {
      return NULL;
    }

    if (!ctype_digit($header)) {
      return NULL;
    }

    return (int) $header;
  }

  /**
   * Builds a JSON success response.
   *
   * @param array<string, mixed>|array<int, mixed> $data
   */
  protected function json(mixed $data, int $status = Response::HTTP_OK): JsonResponse {
    return new JsonResponse($data, $status);
  }

  /**
   * Builds a JSON collection response.
   *
   * @param array<int, mixed> $items
   */
  protected function jsonCollection(array $items, int $status = Response::HTTP_OK): JsonResponse {
    return new JsonResponse(['data' => $items], $status);
  }

}
