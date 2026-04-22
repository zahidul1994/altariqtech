<?php

namespace App\Constants;

class ActiveStatus
{
    public const INACTIVE = 0;

    public const ACTIVE = 1;
    public const Deactive = 2;

    public static function getLabel(int $value): string
    {
        return match ($value) {
            0 => 'Inactive',
            1 => 'Active',
            default => '',
        };
    }
    public static function getTrueFalseValue($value)
    {
        return match ($value) {
            'false' => 1,
            'true' => 0,
            default => true,
        };
    }
 public static function getYesNoValue($value)
    {
        return match ($value) {
             1=> 'no',
             0 => 'yes',
             default => 'no',
        };
    }

    public static function getStatuses(): array
    {
        return [
            self::INACTIVE => 'Inactive',
            self::ACTIVE => 'Active',
            self::Deactive => 'Deactive',
        ];
    }
 public static function getCustomerStatus($value)
    {
        return match ((int) $value) {
            1 => 'Active',
            0 => 'Inactive',
            2 => 'Deactive',
            default => 'Active',
        };
    }

    public static function getCustomerValue($value)
    {
        return match ((int) $value) {
            1 => 'false',
            0 => 'true',
            2 => 'true',
            default => 'false',
        };
    }

public static function getOnlineStatus($value)
    {
        return match ($value) {
             default => 'Online',
             'false'=> 'Online',
             'true' => 'Offline',
            
            
        };
    }


}