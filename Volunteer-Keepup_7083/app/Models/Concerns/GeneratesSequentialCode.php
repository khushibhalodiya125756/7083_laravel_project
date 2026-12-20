<?php

namespace App\Models\Concerns;

trait GeneratesSequentialCode
{
    /**
     * Generate the next unique yearly sequential code such as VOL-2026-0001 or EVT-2026-0001.
     */
    protected static function generateSequentialCode(string $codePrefix, string $column): string
    {
        $prefix = $codePrefix.'-'.now()->format('Y').'-';

        $maxNumber = static::query()
            ->where($column, 'like', $prefix.'%')
            ->pluck($column)
            ->map(function (string $code) use ($prefix): int {
                $suffix = substr($code, strlen($prefix));

                return ctype_digit($suffix) ? (int) $suffix : 0;
            })
            ->max() ?? 0;

        $next = $maxNumber + 1;

        do {
            $candidate = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (static::query()->where($column, $candidate)->exists());

        return $candidate;
    }
}
