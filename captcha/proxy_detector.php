<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\captcha;

use phpbb\request\request_interface;
use phpbb\user;

/** Visitors can forge these headers: they may only trigger a warning, never identify anyone. */
class proxy_detector
{
	private const array VISITOR_HEADERS = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR'];

	public function __construct(private readonly request_interface $request, private readonly user $user)
	{
	}

	/** @return string the address a proxy announces while PHP sees another one, or an empty string */
	public function hidden_visitor(): string
	{
		$announced = $this->announced_addresses();
		$seen_by_php = inet_pton($this->user->ip);

		return in_array($seen_by_php, array_map(inet_pton(...), $announced), true) ? '' : ($announced[0] ?? '');
	}

	/** @return list<string> */
	private function announced_addresses(): array
	{
		$addresses = [];
		foreach (self::VISITOR_HEADERS as $header)
		{
			$address = trim(explode(',', $this->request->server($header))[0]);
			if (filter_var($address, FILTER_VALIDATE_IP) !== false)
			{
				$addresses[] = $address;
			}
		}

		return $addresses;
	}
}
