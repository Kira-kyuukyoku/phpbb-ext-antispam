<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\setting;

enum setting_name: string
{
	case Complexity = 'complexity';
	case Lifetime = 'lifetime';
	case MinimumDelay = 'minimum_delay';
	case Burst = 'burst';
	case Refill = 'refill';
}
