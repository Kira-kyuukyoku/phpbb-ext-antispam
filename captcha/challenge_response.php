<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\captcha;

use kirakyuukyoku\antispam\application\challenge_limit_reached;
use kirakyuukyoku\antispam\application\issue_challenge;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\domain\throttle\client_address;
use phpbb\user;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class challenge_response
{
	private const array NOT_CACHED = ['Cache-Control' => 'no-store, private'];

	public function __construct(private readonly issue_challenge $issue_challenge, private readonly user $user)
	{
	}

	public function create(form_type $form): JsonResponse
	{
		try
		{
			$challenge = $this->issue_challenge->execute($form, client_address::from_string($this->user->ip), time());
		}
		catch (challenge_limit_reached)
		{
			return new JsonResponse(null, Response::HTTP_TOO_MANY_REQUESTS, self::NOT_CACHED);
		}

		return new JsonResponse($challenge, Response::HTTP_OK, self::NOT_CACHED);
	}
}
