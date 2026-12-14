<?php
declare(strict_types=1);

function createDate(int $y, int $m, int $d): \DateTime
{
    $dt = new \DateTime('now', new \DateTimeZone('UTC'));
    $dt->setDate($y, $m, $d);
    $dt->setTime(0, 0, 0, 0);

    return $dt;
}

function canonicalDateImpl(callable $ctor, int $y, int $m, int $d): mixed
{
    $date = createDate($y, $m, $d);

    return $ctor((int) $date->format('Y'))((int) $date->format('n'))((int) $date->format('j'));
}

function calcWeekday(int $y, int $m, int $d): int
{
    $date = createDate($y, $m, $d);

    // 0 (Sunday) through 6 (Saturday)
    return (int) $date->format('w');
}

function calcDiff(int $y1, int $m1, int $d1, int $y2, int $m2, int $d2): float
{
    $dt1 = createDate($y1, $m1, $d1);
    $dt2 = createDate($y2, $m2, $d2);

    // Diff in milliseconds
    return ($dt1->getTimestamp() - $dt2->getTimestamp()) * 1000.0;
}
