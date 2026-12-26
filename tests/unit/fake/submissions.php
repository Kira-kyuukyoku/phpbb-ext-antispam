<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\fake;

use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\domain\submission\submission;
use kirakyuukyoku\antispam\domain\throttle\client_address;

final class submissions
{
	public const int NOW = 1_800_000_000;
	public const string SESSION = 'visitor session';

	public static function with(
		form_type $form = form_type::Registration,
		string $client = '8.8.8.8',
		string $honeypot = '',
		string $token = '',
		string $session_id = self::SESSION,
		string $payload = '',
		int $received_at = self::NOW,
	): submission
	{
		return new submission($form, client_address::from_string($client), $honeypot, $token, $session_id, $payload, $received_at);
	}
}
