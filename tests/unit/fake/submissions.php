<?php

declare(strict_types=1);

namespace kirakyuukyoku\altcha\tests\unit\fake;

use kirakyuukyoku\altcha\domain\submission\form_type;
use kirakyuukyoku\altcha\domain\submission\submission;
use kirakyuukyoku\altcha\domain\throttle\client_address;

final class submissions
{
	public const int NOW = 1_800_000_000;

	public static function with(
		form_type $form = form_type::Registration,
		string $client = '8.8.8.8',
		string $honeypot = '',
		string $token = '',
		string $payload = '',
		int $received_at = self::NOW,
	): submission
	{
		return new submission($form, client_address::from_string($client), $honeypot, $token, $payload, $received_at);
	}
}
