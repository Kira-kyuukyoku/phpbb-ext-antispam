<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\altcha;

use AltchaOrg\Altcha\Algorithm\Pbkdf2;
use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\Challenge;
use AltchaOrg\Altcha\ChallengeParameters;
use AltchaOrg\Altcha\CreateChallengeOptions;
use AltchaOrg\Altcha\Payload;
use AltchaOrg\Altcha\Solution as altcha_solution;
use AltchaOrg\Altcha\VerifySolutionOptions;
use kirakyuukyoku\antispam\domain\challenge\complexity;
use kirakyuukyoku\antispam\domain\challenge\proof_of_work;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\challenge\solution;

final readonly class pbkdf2_proof_of_work implements proof_of_work
{
	public function issue(complexity $complexity, int $expires_at, secret_key $key): array
	{
		return $this->altcha($key)->createChallenge(new CreateChallengeOptions(
			algorithm: new Pbkdf2(),
			cost: $complexity->cost(),
			expiresAt: $expires_at,
		))->toArray();
	}

	public function accepts(solution $solution, secret_key $key): bool
	{
		$payload = new Payload(
			new Challenge(ChallengeParameters::fromArray($solution->parameters), $solution->signature),
			new altcha_solution($solution->counter, $solution->derived_key),
		);

		return $this->altcha($key)->verifySolution(new VerifySolutionOptions($payload, new Pbkdf2()))->verified;
	}

	private function altcha(secret_key $key): Altcha
	{
		return new Altcha(hmacSignatureSecret: $key->to_string());
	}
}
