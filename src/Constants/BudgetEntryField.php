<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\HouseholdBudget\Constants;

/**
 * Central field and relation identifiers used by budget entries.
 *
 * @package Clesson\Silverstripe\HouseholdBudget
 * @subpackage Constants
 */
final class BudgetEntryField
{
    /** Short text that names the booking. */
    public const DESCRIPTION = 'Description';

    /** Positive amount of a single occurrence. */
    public const AMOUNT = 'Amount';

    /** Transaction type, see BudgetEntryType. */
    public const TYPE = 'Type';

    /** Comma-separated recurring months, see BudgetMonth. */
    public const MONTHS = 'Months';

    /** Optional first month (YYYY-MM) of the recurrence. */
    public const START_MONTH = 'StartMonth';

    /** Optional last month (YYYY-MM) of the recurrence. */
    public const END_MONTH = 'EndMonth';

    /** Relation to the bank account the booking belongs to. */
    public const ACCOUNT = 'Account';

    /** Foreign key of the bank account. */
    public const ACCOUNT_ID = 'AccountID';

    /** Relation to the optional counterparty. */
    public const CONTACT = 'Contact';

    /** Foreign key of the counterparty. */
    public const CONTACT_ID = 'ContactID';

    /** Relation to the member who owns the booking. */
    public const OWNER = 'Owner';

    /** Foreign key of the owning member. */
    public const OWNER_ID = 'OwnerID';

    /**
     * Returns translated labels for all identifiers.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::DESCRIPTION => _t(__CLASS__ . '.DESCRIPTION', 'Description'),
            self::AMOUNT => _t(__CLASS__ . '.AMOUNT', 'Amount'),
            self::TYPE => _t(__CLASS__ . '.TYPE', 'Transaction type'),
            self::MONTHS => _t(__CLASS__ . '.MONTHS', 'Recurring months'),
            self::START_MONTH => _t(__CLASS__ . '.START_MONTH', 'Start month'),
            self::END_MONTH => _t(__CLASS__ . '.END_MONTH', 'End month'),
            self::ACCOUNT => _t(__CLASS__ . '.ACCOUNT', 'Bank account'),
            self::CONTACT => _t(__CLASS__ . '.CONTACT', 'Counterparty'),
            self::OWNER => _t(__CLASS__ . '.OWNER', 'Owner'),
        ];
    }

    /**
     * Returns the translated label for an identifier.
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
