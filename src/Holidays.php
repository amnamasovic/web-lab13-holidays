<?php
namespace App;

class Holidays
{
    public static function summarize(array $raw): array
    {
        if ($raw === []) {
            throw new \InvalidArgumentException('No holidays found.');
        }
        $result = [];
        foreach ($raw as $holiday) {
            $result[] = ['date' => $holiday['date'], 'name' => $holiday['name']];
        }
        return $result;
    }
}
