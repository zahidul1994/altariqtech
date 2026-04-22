<?php
namespace App\Constants;

class Cars
{
    public const bodyTypes = [
        'sedan' => 1,
        'hatchback' => 2,
        'suv' => 3,
        'coupe' => 5,
        'crossover' => 6,
        'wagon' => 7,
        'convertible' => 8,
        'pickup' => 9,
        'mpv' => 10,
       ];
    public const fuelTypes = [
        'petrol' => "1",
        'diesel' => "2",
        'electric' => "6",
        'hybrid' => "5",
        
       ];

    public static function getBodyType($name): ?int
    {
        $key = (string) $name;
        return self::bodyTypes[$key] ?? null;
    }

    public static function getFuelType($name): ?string
    {
        $key = (string) $name;
        return self::fuelTypes[$key] ?? null;
    }
}


