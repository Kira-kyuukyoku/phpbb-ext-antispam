<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\fake;

use kirakyuukyoku\antispam\application\settings_store;
use kirakyuukyoku\antispam\domain\setting\protection_settings;

final class fixed_settings_store implements settings_store
{
	public function __construct(private protection_settings $settings)
	{
	}

	public function load(): protection_settings
	{
		return $this->settings;
	}

	public function save(protection_settings $settings): void
	{
		$this->settings = $settings;
	}
}
