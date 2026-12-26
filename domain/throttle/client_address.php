<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\throttle;

use kirakyuukyoku\antispam\domain\challenge\secret_key;

final readonly class client_address
{
	private const string IPV4_IN_IPV6_PREFIX = "\0\0\0\0\0\0\0\0\0\0\xff\xff";
	private const int IPV6_NETWORK_BYTES = 8;

	private function __construct(private string $bytes)
	{
	}

	public static function from_string(string $address): self
	{
		$bytes = filter_var($address, FILTER_VALIDATE_IP) === false ? '' : (string) inet_pton($address);
		if (str_starts_with($bytes, self::IPV4_IN_IPV6_PREFIX))
		{
			$bytes = substr($bytes, strlen(self::IPV4_IN_IPV6_PREFIX));
		}

		return new self($bytes);
	}

	/** A private address is a proxy or a local network: many visitors may stand behind it. */
	public function is_public(): bool
	{
		return $this->bytes !== ''
			&& filter_var(inet_ntop($this->bytes), FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE) !== false;
	}

	/** One subscriber owns a whole IPv6 /64 network, so its addresses count as one client. */
	public function fingerprint(secret_key $key, throttle_scope $scope): string
	{
		$network = strlen($this->bytes) === 4 ? $this->bytes : substr($this->bytes, 0, self::IPV6_NETWORK_BYTES);

		return $key->sign($scope->value . '.' . bin2hex($network));
	}
}
