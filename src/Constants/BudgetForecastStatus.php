<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\HouseholdBudget\Constants;

/**
 * Persistent states for an individual forecast email delivery.
 *
 * @package Clesson\Silverstripe\HouseholdBudget
 * @subpackage Constants
 */
final class BudgetForecastStatus
{
    /** Claimed by a run; forecast and PDF are being created. */
    public const PREPARING = 'preparing';

    /** Handed over to the mail transport, no answer yet. */
    public const SENDING = 'sending';

    /** Accepted by the mail transport, which does not guarantee delivery. */
    public const SENT = 'sent';

    /** Stopped before the handover to the mail transport. */
    public const FAILED = 'failed';

    /** Unknown outcome; never repeated automatically. */
    public const UNCERTAIN = 'uncertain';

    /** Deliberately not sent, for example because access was missing. */
    public const SKIPPED = 'skipped';

    /**
     * Returns translated delivery-state labels.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::PREPARING => _t(__CLASS__ . '.PREPARING', 'Preparing'),
            self::SENDING => _t(__CLASS__ . '.SENDING', 'Sending'),
            self::SENT => _t(__CLASS__ . '.SENT', 'Accepted by transport'),
            self::FAILED => _t(__CLASS__ . '.FAILED', 'Failed before transport'),
            self::UNCERTAIN => _t(__CLASS__ . '.UNCERTAIN', 'Outcome uncertain; manual review required'),
            self::SKIPPED => _t(__CLASS__ . '.SKIPPED', 'Skipped'),
        ];
    }

    /**
     * Returns a translated status label or the unknown identifier.
     */
    public static function label(mixed $value): string
    {
        return self::options()[$value] ?? (string)$value;
    }
}
