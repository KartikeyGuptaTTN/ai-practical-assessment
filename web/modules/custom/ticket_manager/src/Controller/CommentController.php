<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Controller;

use Drupal\ticket_manager\Service\CommentService;
use Drupal\ticket_manager\Service\TicketSerializer;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Comment REST endpoints.
 */
final class CommentController extends ApiControllerBase {

  public function __construct(
    private readonly CommentService $commentService,
    private readonly TicketSerializer $serializer,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('ticket_manager.comment_service'),
      $container->get('ticket_manager.serializer'),
    );
  }

  /**
   * Adds a comment to a ticket.
   */
  public function addComment(int $ticket, Request $request): JsonResponse {
    $row = $this->commentService->addComment(
      $ticket,
      $this->decodeJson($request),
      (int) $this->getActAsUserId($request),
    );

    return $this->json($this->serializer->comment($row), Response::HTTP_CREATED);
  }

}
