<?php

declare(strict_types=1);

namespace Drupal\Tests\ticket_manager\Kernel;

use Symfony\Component\HttpFoundation\Response;

/**
 * Kernel tests for ticket status API endpoints.
 *
 * @group ticket_manager
 */
final class TicketStatusApiTest extends ApiKernelTestBase {

  /**
   * @dataProvider validStatusTransitionProvider
   */
  public function testValidStatusTransitions(int $ticketId, string $status): void {
    $response = $this->request('PATCH', "/api/tickets/{$ticketId}/status", [
      'status' => $status,
    ]);

    $this->assertSame(200, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame($status, $body['status']);
  }

  /**
   * @return array<string, array{0: int, 1: string}>
   */
  public static function validStatusTransitionProvider(): array {
    return [
      'open to in_progress' => [1, 'in_progress'],
      'open to cancelled' => [4, 'cancelled'],
      'in_progress to resolved' => [2, 'resolved'],
      'in_progress to cancelled' => [2, 'cancelled'],
      'resolved to closed' => [6, 'closed'],
    ];
  }

  /**
   * @dataProvider invalidStatusTransitionProvider
   */
  public function testInvalidStatusTransitionReturns422(int $ticketId, string $status): void {
    $response = $this->request('PATCH', "/api/tickets/{$ticketId}/status", [
      'status' => $status,
    ]);

    $this->assertSame(422, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('INVALID_TRANSITION', $body['code']);
  }

  /**
   * @return array<string, array{0: int, 1: string}>
   */
  public static function invalidStatusTransitionProvider(): array {
    return [
      'open to closed' => [1, 'closed'],
      'open to resolved' => [1, 'resolved'],
      'closed to open' => [3, 'open'],
      'cancelled to in_progress' => [5, 'in_progress'],
      'resolved to cancelled' => [6, 'cancelled'],
    ];
  }

  /**
   * Tests create ticket requires Act-as-user header.
   */
  public function testCreateTicketRequiresActAsUser(): void {
    $response = $this->request('POST', '/api/tickets', [
      'title' => 'Missing header',
      'description' => 'Should fail validation',
      'priority' => 'low',
    ]);

    $this->assertSame(400, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('VALIDATION_ERROR', $body['code']);
  }

}
