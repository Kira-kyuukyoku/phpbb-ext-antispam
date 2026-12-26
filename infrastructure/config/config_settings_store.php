<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\config;

use kirakyuukyoku\antispam\application\settings_store;
use kirakyuukyoku\antispam\domain\challenge\complexity;
use kirakyuukyoku\antispam\domain\challenge\lifetime;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\setting\protection_settings;
use kirakyuukyoku\antispam\domain\submission\minimum_delay;
use kirakyuukyoku\antispam\domain\throttle\quota;
use phpbb\config\config;

final readonly class config_settings_store implements settings_store
{
	public function __construct(private config $config)
	{
	}

	public function load(): protection_settings
	{
		return new protection_settings(
			secret_key::from_string($this->text('key')),
			complexity::from($this->text('complexity')),
			lifetime::from_seconds((int) $this->text('lifetime')),
			minimum_delay::from_seconds((int) $this->text('minimum_delay')),
			quota::of((int) $this->text('burst'), (int) $this->text('refill')),
			$this->text('block_disposable') === '1',
		);
	}

	public function save(protection_settings $settings): void
	{
		$values = [
			'key' => $settings->key->to_string(),
			'complexity' => $settings->complexity->value,
			'lifetime' => $settings->lifetime->seconds,
			'minimum_delay' => $settings->minimum_delay->seconds,
			'burst' => $settings->quota->burst,
			'refill' => $settings->quota->per_minute,
			'block_disposable' => (int) $settings->block_disposable_emails,
		];
		foreach ($values as $name => $value)
		{
			$this->config->set('kk_antispam_' . $name, (string) $value);
		}
	}

	private function text(string $name): string
	{
		return (string) $this->config['kk_antispam_' . $name];
	}
}
