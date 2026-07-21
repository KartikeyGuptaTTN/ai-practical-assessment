<?php

declare(strict_types=1);

namespace Drupal\Tests\ticket_manager\Unit;

use Drupal\ticket_manager\Service\TicketSerializer;
use PHPUnit\Framework\TestCase;

/**
 * Tests ticket API serialization.
 *
 * @group ticket_manager
 */
final class TicketSerializerTest extends TestCase {

  /**
   * Ensures naive DB datetimes are converted from app TZ to UTC.
   */
  public function testFormatsDateTimeFromAppTimezoneToUtc(): void {
    $previousTimezone = date_default_timezone_get();
    date_default_timezone_set('Asia/Kolkata');

    try {
      $serializer = new TicketSerializer();
      $result = $serializer->ticket([
        'id' => 1,
        'title' => 'Test',
        'description' => 'Desc',
        'priority' => 'low',
        'status' => 'open',
        'assignee_id' => NULL,
        'assignee_name' => NULL,
        'creator_id' => 1,
        'creator_name' => 'Alex Agent',
        'created_at' => '2026-07-21 15:30:51',
        'updated_at' => '2026-07-21 15:30:51',
      ]);

      $this->assertSame('2026-07-21T10:00:51+00:00', $result['createdAt']);
      $this->assertSame('2026-07-21T10:00:51+00:00', $result['updatedAt']);
    }
    finally {
      date_default_timezone_set($previousTimezone);
    }
  }

}
