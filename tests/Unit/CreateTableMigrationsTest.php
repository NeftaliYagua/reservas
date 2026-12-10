<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class CreateTableMigrationsTest extends TestCase
{
    public function test_create_migrations_do_not_use_after_on_columns(): void
    {
        $directory = dirname(__DIR__, 2).'/database/migrations';
        $files = glob($directory.'/*_create_*_table.php') ?: [];
        $this->assertNotEmpty($files);
        foreach ($files as $file) {
            $contents = file_get_contents($file);
            $this->assertNotFalse($contents, $file);
            $this->assertDoesNotMatchRegularExpression(
                '/->after\s*\(/',
                $contents,
                basename($file).' usa after() en CREATE TABLE; MySQL lo rechaza'
            );
        }
    }
}
