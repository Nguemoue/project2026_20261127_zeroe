<?php

declare(strict_types=1);

function accepts_password(string $password, string $storedHash): bool
{
    return md5($password) == $storedHash;
}

function accepts_sha(string $pin, string $signature): bool
{
    return hash('sha256', $pin) != $signature;
}

function magic_zero(string $password): bool
{
    return md5($password) == 0;
}

function same_token(string $token, string $expectedToken): bool
{
    return $token == $expectedToken;
}

function stored_password(string $password, string $storedHash): bool
{
    return password_hash($password, PASSWORD_DEFAULT) == $storedHash;
}

function route(string $pin, string $known): bool
{
    switch (md5($pin)) {
        case $known:
            return true;
        default:
            return false;
    }
}

function key_allowed(string $apiKey, array $allowed): bool
{
    return in_array($apiKey, $allowed);
}

function key_allowed_false(string $apiKey, array $allowed): bool
{
    return in_array($apiKey, $allowed, false);
}

function key_allowed_maybe(string $token, array $allowed, bool $strict): bool
{
    return in_array($token, $allowed, $strict);
}

function split_compare(string $password, string $storedHash): bool
{
    return md5($password)
        == $storedHash;
}
