<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\cron;

use kirakyuukyoku\antispam\application\purge_expired;
use phpbb\config\config;
use phpbb\cron\task\base;

class purge_expired_task extends base
{
	private const int ONE_DAY = 86_400;
	private const string LAST_RUN = 'kk_antispam_last_purge';

	public function __construct(private readonly purge_expired $purge_expired, private readonly config $config)
	{
	}

	public function run()
	{
		$now = time();
		$this->purge_expired->execute($now);
		$this->config->set(self::LAST_RUN, (string) $now, false);

		return null;
	}

	public function should_run()
	{
		return (int) $this->config[self::LAST_RUN] < time() - self::ONE_DAY;
	}
}
