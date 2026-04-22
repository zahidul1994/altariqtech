<?php

namespace App\Constants;

class Pages
{
    

    public const PAGES = [
        'contact' => 1,
        'brand' => 2,
        'blog' => 3,
        'procategory' => 4,
    ];

    public static function GetPage($name): ?int
    {
        $key = (string) $name;
        return self::PAGES[$key] ?? null;
    }


}