<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\setting;

final class bounded
{
	/** @throws invalid_setting */
	public static function between(int $value, int $min, int $max, setting_name $setting): int
	{
		return ($value >= $min && $value <= $max) ? $value : throw new invalid_setting($setting);
	}
}
