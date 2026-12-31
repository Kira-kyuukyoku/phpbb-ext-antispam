<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\submission;

enum verdict
{
	case Accepted;
	case HoneypotFilled;
	case TokenInvalid;
	case TokenExpired;
	case TooFast;
	case Throttled;
	case ProofMissing;
	case ProofRefused;

	public function is_accepted(): bool
	{
		return $this === self::Accepted;
	}
}
