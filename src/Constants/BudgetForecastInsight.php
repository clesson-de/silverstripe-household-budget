<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\HouseholdBudget\Constants;

/**
 * Stable machine-readable forecast classifications and explanation codes.
 *
 * @package Clesson\Silverstripe\HouseholdBudget
 * @subpackage Constants
 */
final class BudgetForecastInsight
{
    /** Costs are clearly above the monthly average of the year. */
    public const EXPENSIVE = 'expensive';

    /** Costs are clearly below the monthly average of the year. */
    public const CHEAP = 'cheap';

    /** Costs are close to the monthly average of the year. */
    public const USUAL = 'usual';

    /** There is no annual average to compare with. */
    public const NO_COMPARISON = 'no_comparison';

    /** Planned costs exceed the planned income. */
    public const DEFICIT = 'deficit';

    /** Planned income exceeds the planned costs. */
    public const SURPLUS = 'surplus';

    /** Planned income and costs are equal. */
    public const BALANCED = 'balanced';

    /** The month has no bookings at all. */
    public const NO_BOOKINGS = 'no_bookings';

    /** Reviewing variable bookings could cover the deficit. */
    public const VARIABLE_CHECK = 'variable_check';

    /** Variable bookings are too small to cover the deficit. */
    public const VARIABLE_INSUFFICIENT = 'variable_insufficient';

    /** The month contains transfers, which do not count as costs. */
    public const TRANSFERS_NEUTRAL = 'transfers_neutral';

    /**
     * Returns translated insight labels.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::EXPENSIVE => _t(__CLASS__ . '.EXPENSIVE', 'Higher than the annual monthly average'),
            self::CHEAP => _t(__CLASS__ . '.CHEAP', 'Lower than the annual monthly average'),
            self::USUAL => _t(__CLASS__ . '.USUAL', 'Within the usual range'),
            self::NO_COMPARISON => _t(__CLASS__ . '.NO_COMPARISON', 'No annual cost comparison is available'),
            self::DEFICIT => _t(__CLASS__ . '.DEFICIT', 'Planned deficit'),
            self::SURPLUS => _t(__CLASS__ . '.SURPLUS', 'Planned surplus'),
            self::BALANCED => _t(__CLASS__ . '.BALANCED', 'Balanced plan'),
            self::NO_BOOKINGS => _t(__CLASS__ . '.NO_BOOKINGS', 'No bookings are recorded for this month'),
            self::VARIABLE_CHECK => _t(__CLASS__ . '.VARIABLE_CHECK', 'Review variable bookings'),
            self::VARIABLE_INSUFFICIENT => _t(__CLASS__ . '.VARIABLE_INSUFFICIENT', 'Variable bookings alone do not cover the deficit'),
            self::TRANSFERS_NEUTRAL => _t(__CLASS__ . '.TRANSFERS_NEUTRAL', 'Transfers are not costs'),
        ];
    }

    /**
     * Returns a translated insight label or the unknown identifier.
     */
    public static function label(mixed $value): string
    {
        return self::options()[$value] ?? (string)$value;
    }
}
