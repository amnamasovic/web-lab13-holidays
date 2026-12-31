<?php
namespace App;

class HolidayClient
{
    public function get(string $country, string $year): array
    {
        $body = @file_get_contents("https://date.nager.at/api/v3/PublicHolidays/$year/$country");
        $data = json_decode((string) $body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The holiday API cannot be reached.');
        }
        return $data;
    }
}
