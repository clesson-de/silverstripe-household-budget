<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\HouseholdBudget\Constants;

/**
 * Database and form identifiers used by monthly budget forecasts.
 *
 * @package Clesson\Silverstripe\HouseholdBudget
 * @subpackage Constants
 */
final class BudgetForecastField
{
    /** Relation to the budget plan. */
    public const HOUSEHOLD_BUDGET = 'HouseholdBudget';

    /** Foreign key of the budget plan. */
    public const HOUSEHOLD_BUDGET_ID = 'HouseholdBudgetID';

    /** Relation to the bank account of an individual forecast. */
    public const ACCOUNT = 'Account';

    /** Foreign key of the bank account. */
    public const ACCOUNT_ID = 'AccountID';

    /** Whether the forecast for one account is switched on. */
    public const ENABLED = 'Enabled';

    /** Main switch for all forecast emails of a budget plan. */
    public const FORECAST_EMAILS_ENABLED = 'ForecastEmailsEnabled';

    /** Switch for the additional forecast across all own accounts. */
    public const COMBINED_FORECAST_EMAIL_ENABLED = 'CombinedForecastEmailEnabled';

    /** Relation to the settings per account. */
    public const ACCOUNT_FORECAST_SETTINGS = 'AccountForecastSettings';

    /** Relation to the delivery records. */
    public const FORECAST_DELIVERIES = 'ForecastDeliveries';

    /** Month (YYYY-MM) the forecast describes. */
    public const TARGET_MONTH = 'TargetMonth';

    /** Scope of the forecast, see BudgetForecastScope. */
    public const SCOPE = 'Scope';

    /** State of the delivery, see BudgetForecastStatus. */
    public const STATUS = 'Status';

    /** Number of delivery attempts so far. */
    public const ATTEMPT_COUNT = 'AttemptCount';

    /** Token of the run that currently processes the delivery. */
    public const CLAIM_TOKEN = 'ClaimToken';

    /** Time at which a run claimed the delivery. */
    public const CLAIMED_AT = 'ClaimedAt';

    /** Time at which the transport accepted the email. */
    public const SENT_AT = 'SentAt';

    /** Last result code, see BudgetForecastErrorCode. */
    public const LAST_ERROR_CODE = 'LastErrorCode';

    /** Foreign key of the member who owns the budget plan. */
    public const OWNER_ID = 'OwnerID';

    /**
     * Returns translated field labels.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::HOUSEHOLD_BUDGET => _t(__CLASS__ . '.HOUSEHOLD_BUDGET', 'Budget plan'),
            self::ACCOUNT => _t(__CLASS__ . '.ACCOUNT', 'Bank account'),
            self::ENABLED => _t(__CLASS__ . '.ENABLED', 'Enabled'),
            self::FORECAST_EMAILS_ENABLED => _t(__CLASS__ . '.FORECAST_EMAILS_ENABLED', 'Monthly forecast emails'),
            self::COMBINED_FORECAST_EMAIL_ENABLED => _t(__CLASS__ . '.COMBINED_FORECAST_EMAIL_ENABLED', 'All own accounts'),
            self::TARGET_MONTH => _t(__CLASS__ . '.TARGET_MONTH', 'Forecast month'),
            self::SCOPE => _t(__CLASS__ . '.SCOPE', 'Scope'),
            self::STATUS => _t(__CLASS__ . '.STATUS', 'Delivery status'),
            self::ATTEMPT_COUNT => _t(__CLASS__ . '.ATTEMPT_COUNT', 'Attempts'),
            self::CLAIM_TOKEN => _t(__CLASS__ . '.CLAIM_TOKEN', 'Claim token'),
            self::CLAIMED_AT => _t(__CLASS__ . '.CLAIMED_AT', 'Claimed at'),
            self::SENT_AT => _t(__CLASS__ . '.SENT_AT', 'Accepted at'),
            self::LAST_ERROR_CODE => _t(__CLASS__ . '.LAST_ERROR_CODE', 'Last result'),
        ];
    }

    /**
     * Returns a translated field label or the unknown identifier.
     */
    public static function label(mixed $value): string
    {
        return self::options()[$value] ?? (string)$value;
    }
}
