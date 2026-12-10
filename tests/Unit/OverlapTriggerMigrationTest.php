<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class OverlapTriggerMigrationTest extends TestCase
{
    public function test_overlap_triggers_do_not_use_concat_in_message_text(): void
    {
        $path = dirname(__DIR__, 2).'/database/migrations/2026_01_29_105150_add_overlap_prevention_to_reservations_table.php';
        $contents = file_get_contents($path);
        $this->assertNotFalse($contents);
        $this->assertDoesNotMatchRegularExpression(
            '/MESSAGE_TEXT\s*=\s*CONCAT\s*\(/i',
            $contents,
            'MySQL SIGNAL MESSAGE_TEXT solo admite literales, no CONCAT()'
        );
    }

    public function test_overlap_triggers_define_insert_and_update(): void
    {
        $path = dirname(__DIR__, 2).'/database/migrations/2026_01_29_105150_add_overlap_prevention_to_reservations_table.php';
        $contents = file_get_contents($path);
        $this->assertNotFalse($contents);
        $this->assertStringContainsString('check_reservation_overlap_before_insert', $contents);
        $this->assertStringContainsString('check_reservation_overlap_before_update', $contents);
        $this->assertMatchesRegularExpression('/MESSAGE_TEXT\s*=\s*\'[^\']+\'/', $contents);
    }
}
