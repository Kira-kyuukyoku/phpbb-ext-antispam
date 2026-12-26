<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\challenge;

final readonly class secret_key
{
	private const int BYTES = 32;

	private function __construct(
		#[\SensitiveParameter]
		private string $key,
	)
	{
	}

	public static function generate(): self
	{
		return new self(bin2hex(random_bytes(self::BYTES)));
	}

	/** @throws invalid_secret_key */
	public static function from_string(#[\SensitiveParameter] string $key): self
	{
		if (strlen($key) !== self::BYTES * 2 || !ctype_xdigit($key))
		{
			throw new invalid_secret_key('The secret key must be 64 hexadecimal characters long.');
		}

		return new self($key);
	}

	public function sign(string $message): string
	{
		return hash_hmac('sha256', $message, $this->key);
	}

	public function to_string(): string
	{
		return $this->key;
	}
}
