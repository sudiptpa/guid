<?php

declare(strict_types=1);

namespace Sujip\Guid;

final class DefaultGenerator implements GeneratorInterface
{
    /**
     * Generates a lowercase, random version 4 GUID.
     *
     * @link https://www.rfc-editor.org/rfc/rfc9562#section-5.4
     */
    public function generate(bool $trim = true): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

        $uuid = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));

        return $trim ? $uuid : '{' . $uuid . '}';
    }
}
