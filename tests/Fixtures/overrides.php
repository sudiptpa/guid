<?php

declare(strict_types=1);

namespace Sujip\Guid;

/*
 * Namespaced stand-ins for the global functions used by DefaultGenerator.
 * Load only in an isolated test process.
 */

function function_exists(string $name): bool
{
    return match ($name) {
        'com_create_guid' => isset($GLOBALS['guid_com']),
        'openssl_random_pseudo_bytes' => ($GLOBALS['guid_openssl'] ?? null) !== null,
        default => \function_exists($name),
    };
}

function com_create_guid(): string|false
{
    return $GLOBALS['guid_com'];
}

function random_bytes(int $length): string
{
    if ($GLOBALS['guid_random_fails'] ?? false) {
        throw new \RuntimeException('No randomness source.');
    }

    return \random_bytes(max(1, $length));
}

function openssl_random_pseudo_bytes(int $length): string
{
    return $GLOBALS['guid_openssl'];
}
