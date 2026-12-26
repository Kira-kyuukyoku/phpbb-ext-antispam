<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\email;

final readonly class disposable_email_policy
{
	public function __construct(private disposable_domain_list $disposable_domains)
	{
	}

	public function is_disposable(string $email): bool
	{
		$labels = explode('.', $this->domain_of($email));
		while (count($labels) > 1)
		{
			if ($this->disposable_domains->contains(implode('.', $labels)))
			{
				return true;
			}
			array_shift($labels);
		}

		return false;
	}

	/** Without its optional final dot: "example.com." and "example.com" receive the same mail. */
	private function domain_of(string $email): string
	{
		$at = strrpos($email, '@');

		return $at === false ? '' : rtrim(strtolower(trim(substr($email, $at + 1))), '.');
	}
}
