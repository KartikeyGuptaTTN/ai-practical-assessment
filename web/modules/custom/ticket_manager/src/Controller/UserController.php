<?php

declare(strict_types=1);

namespace Drupal\ticket_manager\Controller;

use Drupal\ticket_manager\Repository\UserRepository;
use Drupal\ticket_manager\Service\TicketSerializer;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Returns seeded users for Act-as-user selector.
 */
final class UserController extends ApiControllerBase {

  public function __construct(
    private readonly UserRepository $userRepository,
    private readonly TicketSerializer $serializer,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('ticket_manager.user_repository'),
      $container->get('ticket_manager.serializer'),
    );
  }

  /**
   * Lists seeded users.
   */
  public function list(): JsonResponse {
    $users = array_map(
      fn(array $row): array => $this->serializer->user($row),
      $this->userRepository->findAll(),
    );

    return $this->jsonCollection($users);
  }

}
