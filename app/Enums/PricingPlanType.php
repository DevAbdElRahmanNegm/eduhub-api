<?php

namespace App\Enums;

enum PricingPlanType: string
{
    case ONE_TIME = 'one_time';
    case SUBSCRIPTION = 'subscription';
    case BUNDLE = 'bundle';

    /**
     * Get all values as array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get the label for the pricing plan type.
     */
    public function label(): string
    {
        return match ($this) {
            self::ONE_TIME => 'One Time Payment',
            self::SUBSCRIPTION => 'Subscription',
            self::BUNDLE => 'Bundle',
        };
    }
}
