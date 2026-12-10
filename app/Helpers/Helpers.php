<?php

declare(strict_types=1);

use Illuminate\Support\Str;

if (! function_exists('make_slug')) {
    /**
     * تبدیل متن به اسلاگ مناسب URL (فارسی و لاتین)
     */
    function make_slug(string $text, string $fallback = 'n-a'): string
    {
        // نیم‌فاصله و کشیده را به فاصله تبدیل می‌کنیم
        $text = str_replace(["\u{200C}", "\u{200D}", "\u{0640}"], ' ', $text);

        // اعداد فارسی و عربی را به لاتین تبدیل می‌کنیم
        $text = strtr($text, [
            '۰' => '0',
            '۱' => '1',
            '۲' => '2',
            '۳' => '3',
            '۴' => '4',
            '۵' => '5',
            '۶' => '6',
            '۷' => '7',
            '۸' => '8',
            '۹' => '9',
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ]);

        // فقط حرف، عدد، فاصله و خط تیره می‌مونه
        $text = preg_replace('/[^\p{L}\p{N}\s-]+/u', '', $text);

        // هر تعداد فاصله یا خط تیره را به یک خط تیره تبدیل می‌کنیم
        $text = preg_replace('/[\s-]+/u', '-', $text);

        // حروف کوچک و حذف خط تیره از ابتدا و انتها
        $slug = trim(Str::lower($text), '-');

        return $slug !== '' ? $slug : $fallback;
    }
}

if (! function_exists('make_unique_slug')) {
    /**
     * اگر اسلاگ تکراری بود، یک عدد به انتهاش اضافه می‌کنه
     */
    function make_unique_slug(string $text, string $model): string
    {
        $base = make_slug($text);
        $slug = $base;
        $i = 2;

        while ($model::query()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
