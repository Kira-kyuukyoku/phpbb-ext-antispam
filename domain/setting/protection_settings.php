<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\domain\setting;

use kirakyuukyoku\altcha\domain\challenge\complexity;
use kirakyuukyoku\altcha\domain\challenge\lifetime;
use kirakyuukyoku\altcha\domain\challenge\secret_key;
use kirakyuukyoku\altcha\domain\submission\minimum_delay;
use kirakyuukyoku\altcha\domain\throttle\quota;

final readonly class protection_settings
{
	public function __construct(
		public secret_key $key,
		public complexity $complexity,
		public lifetime $lifetime,
		public minimum_delay $minimum_delay,
		public quota $quota,
		public bool $block_disposable_emails,
	)
	{
	}
}
