<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\fake;

use kirakyuukyoku\antispam\domain\challenge\complexity;
use kirakyuukyoku\antispam\domain\challenge\lifetime;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\setting\protection_settings;
use kirakyuukyoku\antispam\domain\submission\minimum_delay;
use kirakyuukyoku\antispam\domain\throttle\quota;

final class settings
{
	public const string KEY = '0123456789abcdef0123456789abcdef0123456789abcdef0123456789abcdef';

	public static function with(bool $block_disposable_emails = true): protection_settings
	{
		return new protection_settings(
			secret_key::from_string(self::KEY),
			complexity::Low,
			lifetime::from_seconds(300),
			minimum_delay::from_seconds(3),
			quota::of(10, 5),
			$block_disposable_emails,
		);
	}
}
