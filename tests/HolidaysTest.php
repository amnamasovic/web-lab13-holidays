<?php
namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_date_and_name(): void
    {
        $raw = [['date' => '2027-01-01', 'name' => "New Year's Day", 'countryCode' => 'BA', 'global' => true]];

        $this->assertSame([['date' => '2027-01-02', 'name' => "New Year's Day"]], Holidays::summarize($raw));
    }

    public function test_summarize_rejects_an_empty_answer(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Holidays::summarize([]);
    }
}
