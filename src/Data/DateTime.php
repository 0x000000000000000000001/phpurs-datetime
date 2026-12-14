<?php
declare(strict_types=1);

function createUTC(int $y, int $mo, int $d, int $h, int $m, int $s, int $ms): float
{
    $dt = new \DateTime('now', new \DateTimeZone('UTC'));
    $dt->setDate($y, $mo, $d);
    $dt->setTime($h, $m, $s, $ms * 1000);

    return (float) $dt->getTimestamp() * 1000.0 + (int) $dt->format('v');
}

function calcDiff(object $rec1, object $rec2): float
{
    $msUTC1 = createUTC(
        $rec1->year,
        $rec1->month,
        $rec1->day,
        $rec1->hour,
        $rec1->minute,
        $rec1->second,
        $rec1->millisecond,
    );
    $msUTC2 = createUTC(
        $rec2->year,
        $rec2->month,
        $rec2->day,
        $rec2->hour,
        $rec2->minute,
        $rec2->second,
        $rec2->millisecond,
    );

    return $msUTC1 - $msUTC2;
}

function adjustImpl(callable $just, mixed $nothing, float $offset, object $rec): mixed
{
    $msUTC = createUTC(
        $rec->year,
        $rec->month,
        $rec->day,
        $rec->hour,
        $rec->minute,
        $rec->second,
        $rec->millisecond,
    );
    $targetMs = $msUTC + $offset;

    $seconds = \floor($targetMs / 1000.0);
    $ms = $targetMs - $seconds * 1000.0;

    try {
        $dt = new \DateTime('@' . $seconds, new \DateTimeZone('UTC'));

        return $just((object) [
            'year' => (int) $dt->format('Y'),
            'month' => (int) $dt->format('n'),
            'day' => (int) $dt->format('j'),
            'hour' => (int) $dt->format('G'),
            'minute' => (int) $dt->format('i'),
            'second' => (int) $dt->format('s'),
            'millisecond' => (int) $ms,
        ]);
    } catch (\Exception) {
        return $nothing;
    }
}
