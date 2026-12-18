<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\HouseholdBudget\Constants;

/**
 * Safe, non-sensitive result codes stored for delivery troubleshooting.
 *
 * @package Clesson\Silverstripe\HouseholdBudget
 * @subpackage Constants
 */
final class BudgetForecastErrorCode
{
    /** The settings needed for sending are incomplete. */
    public const CONFIGURATION = 'configuration';

    /** The owner has no usable email address. */
    public const RECIPIENT = 'recipient';

    /** The selected account is no longer linked to the owner. */
    public const ACCOUNT_SCOPE = 'account_scope';

    /** The forecast or its PDF could not be created. */
    public const PREPARATION = 'preparation';

    /** The mail transport failed, so the outcome is unknown. */
    public const TRANSPORT = 'transport';

    /** The claim ran out before the email was sent. */
    public const CLAIM_EXPIRED = 'claim_expired';

    /** The new delivery state could not be saved reliably. */
    public const STATE_UPDATE = 'state_update';

    /** The owner is not allowed to use the budget planning. */
    public const ACCESS = 'access';

    /** The run stopped unexpectedly before it was complete. */
    public const DISPATCH = 'dispatch';

    /**
     * Returns translated descriptions for safe technical outcome codes.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::CONFIGURATION => _t(__CLASS__ . '.CONFIGURATION', 'Forecast dispatch configuration is incomplete.'),
            self::RECIPIENT => _t(__CLASS__ . '.RECIPIENT', 'The member recipient address is unavailable or invalid.'),
            self::ACCOUNT_SCOPE => _t(__CLASS__ . '.ACCOUNT_SCOPE', 'The selected account is no longer linked to the owner.'),
            self::PREPARATION => _t(__CLASS__ . '.PREPARATION', 'The forecast or PDF could not be prepared.'),
            self::TRANSPORT => _t(__CLASS__ . '.TRANSPORT', 'Transport outcome is uncertain; manual review is required.'),
            self::CLAIM_EXPIRED => _t(__CLASS__ . '.CLAIM_EXPIRED', 'The preparation claim expired before sending.'),
            self::STATE_UPDATE => _t(__CLASS__ . '.STATE_UPDATE', 'The delivery state could not be confirmed.'),
            self::ACCESS => _t(__CLASS__ . '.ACCESS', 'The budget owner is not currently authorized for budget access.'),
            self::DISPATCH => _t(__CLASS__ . '.DISPATCH', 'Forecast dispatch stopped before it could complete.'),
        ];
    }

    /**
     * Returns a translated safe code or a generic review message.
     */
    public static function label(mixed $value): string
    {
        return self::options()[$value] ?? _t(__CLASS__ . '.UNKNOWN', 'Review the delivery status.');
    }
}
