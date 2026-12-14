<?php
declare(strict_types=1);

function fromDateTimeImpl(int $y, int $mo, int $d, int $h, int $mi, int $s, int $ms): float
{
    $dt = new \DateTime('now', new \DateTimeZone('UTC'));
    $dt->setDate($y, $mo, $d);
    $dt->setTime($h, $mi, $s, $ms * 1000);

    return (float) $dt->getTimestamp() * 1000.0 + (int) $dt->format('v');
}

function toDateTimeImpl(callable $ctor, float $instant): mixed
{
    $seconds = \floor($instant / 1000.0);
    $ms = $instant - $seconds * 1000.0;
    $dt = new \DateTime('@' . $seconds, new \DateTimeZone('UTC'));

    return $ctor((int) $dt->format('Y'))((int) $dt->format('n'))((int) $dt->format('j'))(
        (int) $dt->format('G'),
    )((int) $dt->format('i'))((int) $dt->format('s'))((int) $ms);
}
