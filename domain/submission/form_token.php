<?php

/**
 * ALTCHA extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\domain\submission;

use kirakyuukyoku\altcha\domain\challenge\secret_key;

/** Tells when a form was displayed. Signed, so that a script cannot backdate it. */
final class form_token
{
	private const string SEPARATOR = '.';

	public static function issue(secret_key $key, int $now): string
	{
		return $now . self::SEPARATOR . self::signature($key, (string) $now);
	}

	/** @throws invalid_token */
	public static function issued_at(string $token, secret_key $key): int
	{
		[$issued_at, $signature] = explode(self::SEPARATOR, $token, 2) + ['', ''];
		if (!hash_equals(self::signature($key, $issued_at), $signature))
		{
			throw new invalid_token('This form token was not signed by the forum.');
		}

		return (int) $issued_at;
	}

	private static function signature(secret_key $key, string $issued_at): string
	{
		return $key->sign('form_token' . self::SEPARATOR . $issued_at);
	}
}
