<?php

declare(strict_types=1);

namespace Drupal\Tests\ticket_manager\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Base helpers for ticket_manager API kernel tests.
 */
abstract class ApiKernelTestBase extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'ticket_manager',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installSchema('ticket_manager', ['ticket_user', 'ticket', 'ticket_comment']);
    $this->seedTicketData();
  }

  /**
   * Dispatches an HTTP request to the kernel.
   *
   * @param array<string, mixed> $payload
   */
  protected function request(
    string $method,
    string $path,
    array $payload = [],
    ?int $actAsUser = NULL,
  ): Response {
    $server = ['CONTENT_TYPE' => 'application/json'];
    if ($actAsUser !== NULL) {
      $server['HTTP_X_ACT_AS_USER'] = (string) $actAsUser;
    }

    $request = Request::create(
      $path,
      $method,
      [],
      [],
      [],
      $server,
      $payload === [] ? NULL : json_encode($payload),
    );

    return $this->container->get('http_kernel')->handle($request);
  }

  /**
   * Decodes a JSON response body.
   *
   * @return array<string, mixed>
   */
  protected function decodeJsonResponse(Response $response): array {
    return json_decode((string) $response->getContent(), TRUE);
  }

  /**
   * Seeds ticket data for API tests.
   */
  protected function seedTicketData(): void {
    $now = '2026-07-18 09:00:00';

    \Drupal::database()->insert('ticket_user')
      ->fields(['id', 'name', 'email', 'role', 'created_at'])
      ->values([1, 'Alex Agent', 'alex@example.com', 'agent', $now])
      ->values([2, 'Sam Agent', 'sam@example.com', 'agent', $now])
      ->execute();

    \Drupal::database()->insert('ticket')
      ->fields([
        'id', 'title', 'description', 'priority', 'status',
        'assigned_to', 'created_by', 'created_at', 'updated_at',
      ])
      ->values([
        1, 'Cannot access VPN', 'Remote staff unable to connect.', 'high', 'open',
        2, 1, $now, $now,
      ])
      ->values([
        2, 'Printer offline floor 3', 'HP LaserJet shows offline in print queue.', 'medium', 'in_progress',
        2, 1, $now, $now,
      ])
      ->values([
        3, 'Resolved email sync', 'Outlook mobile not syncing.', 'low', 'closed',
        1, 1, $now, $now,
      ])
      ->values([
        4, 'Open unassigned ticket', 'No assignee yet.', 'low', 'open',
        NULL, 1, $now, $now,
      ])
      ->values([
        5, 'Cancelled ticket', 'Already cancelled.', 'low', 'cancelled',
        NULL, 1, $now, $now,
      ])
      ->values([
        6, 'Resolved ticket', 'Awaiting closure.', 'medium', 'resolved',
        2, 1, $now, $now,
      ])
      ->execute();
  }

}
