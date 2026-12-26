<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\submission;

use kirakyuukyoku\antispam\domain\challenge\secret_key;

/** Tells when a form was displayed. Signed for one session: a script can neither backdate it nor share it. */
final class form_token
{
	private const string SEPARATOR = '.';

	public static function issue(secret_key $key, string $session_id, int $now): string
	{
		return $now . self::SEPARATOR . self::signature($key, $session_id, (string) $now);
	}

	/** @throws invalid_token */
	public static function issued_at(string $token, secret_key $key, string $session_id): int
	{
		[$issued_at, $signature] = explode(self::SEPARATOR, $token, 2) + ['', ''];
		if (!hash_equals(self::signature($key, $session_id, $issued_at), $signature))
		{
			throw new invalid_token('This form token was not signed by the forum.');
		}

		return (int) $issued_at;
	}

	private static function signature(secret_key $key, string $session_id, string $issued_at): string
	{
		return $key->sign(implode(self::SEPARATOR, ['form_token', $issued_at, $session_id]));
	}
}
