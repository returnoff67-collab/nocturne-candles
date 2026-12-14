<?php

namespace App\Services;

class AmountInWords
{
    private const ONES = [
        '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine',
        'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen',
        'seventeen', 'eighteen', 'nineteen',
    ];

    private const TENS = [
        '', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety',
    ];

    private const SCALES = ['', 'thousand', 'million', 'billion'];

    public static function format(float $amount, string $currency = 'EUR'): string
    {
        $whole = (int) floor($amount);
        $cents = (int) round(($amount - $whole) * 100);
        if ($cents === 100) {
            $whole++;
            $cents = 0;
        }

        $words = $whole === 0 ? 'zero' : self::convertInteger($whole);
        $centsFormatted = str_pad((string) $cents, 2, '0', STR_PAD_LEFT);

        return ucfirst(trim("{$words} {$currency} {$centsFormatted}/100"));
    }

    private static function convertInteger(int $number): string
    {
        $parts = [];
        $scaleIndex = 0;

        while ($number > 0) {
            $chunk = $number % 1000;
            if ($chunk > 0) {
                $chunkWords = self::convertHundreds($chunk);
                $scale = self::SCALES[$scaleIndex] ?? '';
                $parts[] = trim("{$chunkWords} {$scale}");
            }
            $number = intdiv($number, 1000);
            $scaleIndex++;
        }

        return implode(' ', array_reverse($parts));
    }

    private static function convertHundreds(int $number): string
    {
        $parts = [];
        if ($number >= 100) {
            $parts[] = self::ONES[intdiv($number, 100)] . ' hundred';
            $number %= 100;
        }
        if ($number >= 20) {
            $ten = self::TENS[intdiv($number, 10)];
            $one = self::ONES[$number % 10];
            $parts[] = $one ? "{$ten}-{$one}" : $ten;
        } elseif ($number > 0) {
            $parts[] = self::ONES[$number];
        }

        return implode(' ', $parts);
    }
}
