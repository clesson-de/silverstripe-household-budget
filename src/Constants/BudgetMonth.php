<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\HouseholdBudget\Constants;

/**
 * Month values used to define recurring budget entries.
 *
 * @package Clesson\Silverstripe\HouseholdBudget
 * @subpackage Constants
 */
final class BudgetMonth
{
    /** Two-digit value of January as stored in the recurring months. */
    public const JANUARY = '01';

    /** Two-digit value of February as stored in the recurring months. */
    public const FEBRUARY = '02';

    /** Two-digit value of March as stored in the recurring months. */
    public const MARCH = '03';

    /** Two-digit value of April as stored in the recurring months. */
    public const APRIL = '04';

    /** Two-digit value of May as stored in the recurring months. */
    public const MAY = '05';

    /** Two-digit value of June as stored in the recurring months. */
    public const JUNE = '06';

    /** Two-digit value of July as stored in the recurring months. */
    public const JULY = '07';

    /** Two-digit value of August as stored in the recurring months. */
    public const AUGUST = '08';

    /** Two-digit value of September as stored in the recurring months. */
    public const SEPTEMBER = '09';

    /** Two-digit value of October as stored in the recurring months. */
    public const OCTOBER = '10';

    /** Two-digit value of November as stored in the recurring months. */
    public const NOVEMBER = '11';

    /** Two-digit value of December as stored in the recurring months. */
    public const DECEMBER = '12';

    /**
     * Returns translated month labels keyed by their two-digit month number.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::JANUARY => _t(__CLASS__ . '.JANUARY', 'January'),
            self::FEBRUARY => _t(__CLASS__ . '.FEBRUARY', 'February'),
            self::MARCH => _t(__CLASS__ . '.MARCH', 'March'),
            self::APRIL => _t(__CLASS__ . '.APRIL', 'April'),
            self::MAY => _t(__CLASS__ . '.MAY', 'May'),
            self::JUNE => _t(__CLASS__ . '.JUNE', 'June'),
            self::JULY => _t(__CLASS__ . '.JULY', 'July'),
            self::AUGUST => _t(__CLASS__ . '.AUGUST', 'August'),
            self::SEPTEMBER => _t(__CLASS__ . '.SEPTEMBER', 'September'),
            self::OCTOBER => _t(__CLASS__ . '.OCTOBER', 'October'),
            self::NOVEMBER => _t(__CLASS__ . '.NOVEMBER', 'November'),
            self::DECEMBER => _t(__CLASS__ . '.DECEMBER', 'December'),
        ];
    }

    /**
     * Returns the translated label for a month value.
     *
     * @param mixed $value
     * @return string
     */
    public static function label(mixed $value): string
    {
        $options = self::options();
        return isset($options[$value]) ? $options[$value] : (string)$value;
    }
}
