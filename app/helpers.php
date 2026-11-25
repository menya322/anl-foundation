<?php

if (! function_exists('ugx')) {
    /** Format a whole-shilling amount, e.g. ugx(1500000) => "UGX 1,500,000". */
    function ugx(int|float|string|null $amount): string
    {
        return 'UGX '.number_format((int) round((float) $amount));
    }
}

if (! function_exists('fact')) {
    /**
     * Read config('anl.<key>'), returning null while the value is empty or still a "[TODO…]" placeholder,
     * so views can simply skip unknown facts.
     */
    function fact(string $key): mixed
    {
        $value = config("anl.{$key}");

        if ($value === null || $value === '' || (is_string($value) && str_starts_with($value, '[TODO'))) {
            return null;
        }

        return $value;
    }
}
