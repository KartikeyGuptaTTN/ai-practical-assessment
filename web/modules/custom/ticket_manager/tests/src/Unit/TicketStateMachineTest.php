<?php

declare(strict_types=1);

namespace Drupal\Tests\ticket_manager\Unit;

use Drupal\ticket_manager\Exception\InvalidTransitionException;
use Drupal\ticket_manager\Service\TicketStateMachine;
use PHPUnit\Framework\TestCase;

/**
 * Tests ticket status state machine rules.
 *
 * @group ticket_manager
 */
final class TicketStateMachineTest extends TestCase {

  /**
   * The state machine under test.
   */
  private TicketStateMachine $stateMachine;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->stateMachine = new TicketStateMachine();
  }

  /**
   * @dataProvider validTransitionsProvider
   */
  public function testValidTransitions(string $from, string $to): void {
    $this->stateMachine->assertTransition($from, $to);
    $this->assertContains($to, $this->stateMachine->getAllowedTransitions($from));
  }

  /**
   * @return array<string, array{0: string, 1: string}>
   */
  public static function validTransitionsProvider(): array {
    return [
      'open to in_progress' => ['open', 'in_progress'],
      'open to cancelled' => ['open', 'cancelled'],
      'in_progress to resolved' => ['in_progress', 'resolved'],
      'in_progress to cancelled' => ['in_progress', 'cancelled'],
      'resolved to closed' => ['resolved', 'closed'],
    ];
  }

  /**
   * @dataProvider invalidTransitionsProvider
   */
  public function testInvalidTransitions(string $from, string $to): void {
    $this->expectException(InvalidTransitionException::class);
    $this->stateMachine->assertTransition($from, $to);
  }

  /**
   * @return array<string, array{0: string, 1: string}>
   */
  public static function invalidTransitionsProvider(): array {
    return [
      'open to closed' => ['open', 'closed'],
      'open to resolved' => ['open', 'resolved'],
      'closed to open' => ['closed', 'open'],
      'cancelled to in_progress' => ['cancelled', 'in_progress'],
      'resolved to cancelled' => ['resolved', 'cancelled'],
    ];
  }

  /**
   * Tests terminal states have no transitions.
   */
  public function testTerminalStatesHaveNoTransitions(): void {
    $this->assertSame([], $this->stateMachine->getAllowedTransitions('closed'));
    $this->assertSame([], $this->stateMachine->getAllowedTransitions('cancelled'));
  }

}
