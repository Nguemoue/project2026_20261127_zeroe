<?php

declare(strict_types=1);

$magicA = md5('240610708');
$magicB = md5('QNKCDZO');

echo 'hash_equals=' . (hash_equals($magicA, $magicB) ? 'true' : 'false') . PHP_EOL;
echo 'strict=' . (($magicA === $magicB) ? 'true' : 'false') . PHP_EOL;

function pin_matches(string $pin, string $known): bool
{
    return hash_equals($known, md5($pin));
}
