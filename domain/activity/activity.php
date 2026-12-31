<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\activity;

use kirakyuukyoku\antispam\domain\submission\verdict;

/** What happens on a protected form. The values are stored. */
enum activity: string
{
	case FormShown = 'form_shown';
	case ChallengeIssued = 'challenge_issued';
	case Accepted = 'accepted';
	case AccountCreated = 'account_created';
	case ProofMissing = 'proof_missing';
	case ProofRefused = 'proof_refused';
	case FormInvalid = 'form_invalid';
	case HoneypotFilled = 'honeypot_filled';
	case TooFast = 'too_fast';
	case DisposableEmail = 'disposable_email';
	case Throttled = 'throttled';

	public static function of(verdict $verdict): self
	{
		return match ($verdict)
		{
			verdict::Accepted => self::Accepted,
			verdict::HoneypotFilled => self::HoneypotFilled,
			verdict::TokenInvalid, verdict::TokenExpired => self::FormInvalid,
			verdict::TooFast => self::TooFast,
			verdict::Throttled => self::Throttled,
			verdict::ProofMissing => self::ProofMissing,
			verdict::ProofRefused => self::ProofRefused,
		};
	}
}
