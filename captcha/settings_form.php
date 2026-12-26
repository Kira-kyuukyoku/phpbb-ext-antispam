<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\captcha;

use kirakyuukyoku\antispam\domain\challenge\complexity;
use kirakyuukyoku\antispam\domain\challenge\lifetime;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\setting\invalid_setting;
use kirakyuukyoku\antispam\domain\setting\protection_settings;
use kirakyuukyoku\antispam\domain\setting\setting_name;
use kirakyuukyoku\antispam\domain\submission\minimum_delay;
use kirakyuukyoku\antispam\domain\throttle\quota;
use phpbb\request\request_interface;

class settings_form
{
	public function __construct(private readonly request_interface $request)
	{
	}

	/**
	 * The secret key is not a field: it is never displayed nor edited.
	 *
	 * @throws invalid_setting
	 */
	public function read(secret_key $key): protection_settings
	{
		$complexity = complexity::tryFrom($this->request->variable('altcha_complexity', ''));

		return new protection_settings(
			$key,
			$complexity ?? throw new invalid_setting(setting_name::Complexity),
			lifetime::from_seconds($this->request->variable('altcha_lifetime', 0)),
			minimum_delay::from_seconds($this->request->variable('altcha_minimum_delay', 0)),
			quota::of($this->request->variable('altcha_burst', 0), $this->request->variable('altcha_refill', 0)),
			$this->request->variable('altcha_block_disposable', false),
		);
	}
}
