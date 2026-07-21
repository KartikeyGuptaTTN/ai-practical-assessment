<?php

declare(strict_types=1);

namespace Drupal\Tests\ticket_manager\Kernel;

use Symfony\Component\HttpFoundation\Response;

/**
 * Kernel tests for ticket and comment API endpoints.
 *
 * @group ticket_manager
 */
final class TicketApiKernelTest extends ApiKernelTestBase {

  /**
   * Tests listing tickets filtered by status.
   */
  public function testListTicketsFilterByStatus(): void {
    $response = $this->request('GET', '/api/tickets?status=open');
    $body = $this->decodeJsonResponse($response);

    $this->assertSame(200, $response->getStatusCode());
    $this->assertCount(2, $body['data']);
    foreach ($body['data'] as $ticket) {
      $this->assertSame('open', $ticket['status']);
    }
  }

  /**
   * Tests keyword search on title and description.
   */
  public function testListTicketsSearchQuery(): void {
    $response = $this->request('GET', '/api/tickets?q=printer');
    $body = $this->decodeJsonResponse($response);

    $this->assertSame(200, $response->getStatusCode());
    $this->assertCount(1, $body['data']);
    $this->assertSame('Printer offline floor 3', $body['data'][0]['title']);
  }

  /**
   * Tests listing tickets filtered by priority.
   */
  public function testListTicketsFilterByPriority(): void {
    $response = $this->request('GET', '/api/tickets?priority=high');
    $body = $this->decodeJsonResponse($response);

    $this->assertSame(200, $response->getStatusCode());
    $this->assertCount(1, $body['data']);
    $this->assertSame('high', $body['data'][0]['priority']);
  }

  /**
   * Tests listing tickets filtered by assignee.
   */
  public function testListTicketsFilterByAssignee(): void {
    $response = $this->request('GET', '/api/tickets?assignedTo=2');
    $body = $this->decodeJsonResponse($response);

    $this->assertSame(200, $response->getStatusCode());
    $this->assertCount(3, $body['data']);
    foreach ($body['data'] as $ticket) {
      $this->assertSame(2, $ticket['assignedTo']['id']);
    }
  }

  /**
   * Tests create ticket with missing title returns 400.
   */
  public function testCreateTicketMissingTitleReturns400(): void {
    $response = $this->request('POST', '/api/tickets', [
      'description' => 'No title provided',
      'priority' => 'low',
    ], 1);

    $this->assertSame(400, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('VALIDATION_ERROR', $body['code']);
  }

  /**
   * Tests create ticket with invalid assignee returns 400.
   */
  public function testCreateTicketInvalidAssigneeReturns400(): void {
    $response = $this->request('POST', '/api/tickets', [
      'title' => 'Bad assignee',
      'description' => 'Assignee does not exist',
      'priority' => 'low',
      'assignedTo' => 999,
    ], 1);

    $this->assertSame(400, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('VALIDATION_ERROR', $body['code']);
    $this->assertSame('User not found', $body['error']);
  }

  /**
   * Tests create ticket with invalid Act-as-user returns 400.
   */
  public function testCreateTicketInvalidActAsUserReturns400(): void {
    $response = $this->request('POST', '/api/tickets', [
      'title' => 'Valid title',
      'description' => 'Valid description',
      'priority' => 'low',
    ], 999);

    $this->assertSame(400, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('VALIDATION_ERROR', $body['code']);
  }

  /**
   * Tests successful ticket creation.
   */
  public function testCreateTicketSuccess(): void {
    $response = $this->request('POST', '/api/tickets', [
      'title' => 'New kernel test ticket',
      'description' => 'Created via kernel test',
      'priority' => 'medium',
      'assignedTo' => 2,
    ], 1);

    $this->assertSame(201, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('New kernel test ticket', $body['title']);
    $this->assertSame('open', $body['status']);
    $this->assertSame(2, $body['assignedTo']['id']);
  }

  /**
   * Tests empty comment message returns 400.
   */
  public function testAddCommentEmptyMessageReturns400(): void {
    $response = $this->request('POST', '/api/tickets/1/comments', [
      'message' => '   ',
    ], 1);

    $this->assertSame(400, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('VALIDATION_ERROR', $body['code']);
  }

  /**
   * Tests comment on missing ticket returns 404.
   */
  public function testAddCommentOnMissingTicketReturns404(): void {
    $response = $this->request('POST', '/api/tickets/999/comments', [
      'message' => 'Should not persist',
    ], 1);

    $this->assertSame(404, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('NOT_FOUND', $body['code']);
  }

  /**
   * Tests transitions for a closed ticket are empty.
   */
  public function testGetTransitionsForClosedTicket(): void {
    $response = $this->request('GET', '/api/tickets/3/transitions');
    $body = $this->decodeJsonResponse($response);

    $this->assertSame(200, $response->getStatusCode());
    $this->assertSame('closed', $body['currentStatus']);
    $this->assertSame([], $body['allowedTransitions']);
  }

  /**
   * Tests status update on missing ticket returns 404.
   */
  public function testUpdateStatusOnMissingTicketReturns404(): void {
    $response = $this->request('PATCH', '/api/tickets/999/status', [
      'status' => 'in_progress',
    ]);

    $this->assertSame(404, $response->getStatusCode());
    $body = $this->decodeJsonResponse($response);
    $this->assertSame('NOT_FOUND', $body['code']);
  }

  /**
   * Tests GET ticket detail returns comments.
   */
  public function testGetTicketDetail(): void {
    \Drupal::database()->insert('ticket_comment')
      ->fields(['ticket_id', 'message', 'created_by', 'created_at'])
      ->values([1, 'Investigating VPN gateway.', 2, '2026-07-18 10:00:00'])
      ->execute();

    $response = $this->request('GET', '/api/tickets/1');
    $body = $this->decodeJsonResponse($response);

    $this->assertSame(200, $response->getStatusCode());
    $this->assertSame('Cannot access VPN', $body['title']);
    $this->assertCount(1, $body['comments']);
  }

}
