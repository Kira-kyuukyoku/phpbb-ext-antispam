<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\submission;

use kirakyuukyoku\antispam\domain\throttle\client_address;

final readonly class submission
{
	public function __construct(
		public form_type $form,
		public client_address $client,
		public string $honeypot,
		public string $token,
		public string $session_id,
		public string $payload,
		public int $received_at,
	)
	{
	}
}
