<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\fake;

use kirakyuukyoku\antispam\domain\challenge\complexity;
use kirakyuukyoku\antispam\domain\challenge\proof_of_work;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\challenge\solution;

/** Accepts the counter 7 only. */
final class scripted_proof_of_work implements proof_of_work
{
	public const int RIGHT_COUNTER = 7;

	public function issue(complexity $complexity, int $expires_at, secret_key $key): array
	{
		return ['cost' => $complexity->cost(), 'expiresAt' => $expires_at];
	}

	public function accepts(solution $solution, secret_key $key): bool
	{
		return $solution->counter === self::RIGHT_COUNTER;
	}

	public static function payload(int $counter = self::RIGHT_COUNTER, int $expires_at = submissions::NOW): string
	{
		return base64_encode(json_encode([
			'challenge' => ['parameters' => ['expiresAt' => $expires_at], 'signature' => 'signed'],
			'solution' => ['counter' => $counter, 'derivedKey' => 'aa'],
		], JSON_THROW_ON_ERROR));
	}
}
