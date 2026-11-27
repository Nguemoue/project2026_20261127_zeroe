<?php

declare(strict_types=1);

function accepts_password(string $password, string $storedHash): bool
{
    return hash_equals($storedHash, md5($password));
}

function accepts_sha(string $pin, string $signature): bool
{
    return hash_equals($signature, hash('sha256', $pin));
}

function same_token(string $token, string $expectedToken): bool
{
    return hash_equals($expectedToken, $token);
}

function not_the_token(string $token, string $expectedToken): bool
{
    return $token !== $expectedToken;
}

function strict_hash(string $password, string $storedHash): bool
{
    return md5($password) === $storedHash;
}

function key_allowed(string $apiKey, array $allowed): bool
{
    return in_array($apiKey, $allowed, true);
}

function check_password(string $password, string $storedHash): bool
{
    return password_verify($password, $storedHash);
}

function empty_password(string $password): bool
{
    return $password == '';
}

function missing_token(?string $token): bool
{
    return $token == null || $token == false;
}

function ignored(string $password, string $storedHash): bool
{
    return md5($password) == $storedHash; // zeroe:ignore
}

function quoted(): string
{
    $note = "md5(\$password) == \$storedHash";
    $also = 'md5($password) == $storedHash';

    return $note . $also;
}

function commented(): bool
{
    // return md5($password) == $storedHash;
    /* return hash('sha256', $pin) != $signature; */
    # return $token == $expectedToken;

    return true;
}

function heredoc_is_text(): string
{
    return <<<SQL
SELECT md5(password) == signature FROM users
SQL;
}
