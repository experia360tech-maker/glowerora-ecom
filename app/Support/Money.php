<?php

namespace App\Support;

class Money
{
    public static function format(string|float|int $amount): string
    {
        if (config('shop.currency') === 'INR') {
            [$whole, $paise] = explode('.', number_format((float) $amount, 2, '.', ''));
            $whole = preg_replace('/(\d)(?=(?:\d{2})*\d{3}$)/', '$1,', $whole);

            return '₹'.$whole.($paise === '00' ? '' : '.'.$paise);
        }

        return config('shop.currency', 'INR').' '.number_format((float) $amount, 2);
    }
}
