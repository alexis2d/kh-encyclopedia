<?php

namespace App\Audit;

final class ValueNormalizer
{
    public function normalize(mixed $value): mixed
    {
        return match (true) {
            $value instanceof \DateTimeInterface => $value->format(\DATE_ATOM),
            \is_object($value) && method_exists($value, 'getId') => $value->getId(),
            \is_object($value) => $value::class,
            \is_array($value) => array_map($this->normalize(...), $value),
            default => $value,
        };
    }
}
