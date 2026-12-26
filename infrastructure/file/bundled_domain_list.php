<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\file;

use kirakyuukyoku\antispam\domain\email\disposable_domain_list;

final class bundled_domain_list implements disposable_domain_list
{
	private const string FILE = __DIR__ . '/../../data/disposable_domains.txt';

	/** @var array<string, int>|null */
	private ?array $domains = null;

	public function contains(string $domain): bool
	{
		$this->domains ??= array_flip(file(self::FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []);

		return isset($this->domains[$domain]);
	}
}
