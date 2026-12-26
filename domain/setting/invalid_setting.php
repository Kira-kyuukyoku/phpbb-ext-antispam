<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\setting;

final class invalid_setting extends \InvalidArgumentException
{
	public function __construct(public readonly setting_name $setting)
	{
		parent::__construct(sprintf('The "%s" setting is outside its limits.', $setting->value));
	}
}
