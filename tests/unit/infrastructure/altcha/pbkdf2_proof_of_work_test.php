<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\infrastructure\altcha;

use AltchaOrg\Altcha\Algorithm\Pbkdf2;
use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\Challenge;
use AltchaOrg\Altcha\ChallengeParameters;
use AltchaOrg\Altcha\SolveChallengeOptions;
use kirakyuukyoku\antispam\domain\challenge\complexity;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\challenge\solution;
use kirakyuukyoku\antispam\infrastructure\altcha\pbkdf2_proof_of_work;
use PHPUnit\Framework\TestCase;

final class pbkdf2_proof_of_work_test extends TestCase
{
	private static secret_key $key;

	/** @var array{challenge: array{parameters: array<string, mixed>, signature: string}, solution: array{counter: int, derivedKey: string}} */
	private static array $solved;

	public static function setUpBeforeClass(): void
	{
		self::$key = secret_key::generate();
		self::$solved = self::solve((new pbkdf2_proof_of_work())->issue(complexity::Low, time() + 600, self::$key));
	}

	public function test_accepts_a_solved_challenge(): void
	{
		self::assertTrue($this->accepts(self::$solved, self::$key));
	}

	public function test_refuses_a_challenge_signed_with_another_key(): void
	{
		self::assertFalse($this->accepts(self::$solved, secret_key::generate()));
	}

	public function test_refuses_a_challenge_whose_cost_was_lowered(): void
	{
		$tampered = self::$solved;
		$tampered['challenge']['parameters']['cost'] = 1;

		self::assertFalse($this->accepts($tampered, self::$key));
	}

	public function test_refuses_a_challenge_whose_expiry_was_postponed(): void
	{
		$tampered = self::$solved;
		$tampered['challenge']['parameters']['expiresAt'] = time() + 9999;

		self::assertFalse($this->accepts($tampered, self::$key));
	}

	public function test_refuses_a_wrong_answer(): void
	{
		$wrong = self::$solved;
		$wrong['solution']['counter']++;

		self::assertFalse($this->accepts($wrong, self::$key));
	}

	#[\PHPUnit\Framework\Attributes\TestWith(['cost', 'x'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['nonce', []])]
	#[\PHPUnit\Framework\Attributes\TestWith(['salt', 'zz'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['algorithm', 1])]
	public function test_refuses_parameters_of_the_wrong_type_without_an_error(string $parameter, mixed $value): void
	{
		$tampered = self::$solved;
		$tampered['challenge']['parameters'][$parameter] = $value;

		self::assertFalse($this->accepts($tampered, self::$key));
	}

	/** @param array<string, mixed> $payload */
	private function accepts(array $payload, secret_key $key): bool
	{
		$solution = solution::from_payload(base64_encode(json_encode($payload, JSON_THROW_ON_ERROR)));

		return (new pbkdf2_proof_of_work())->accepts($solution, $key);
	}

	/**
	 * @param array<string, mixed> $challenge
	 * @return array{challenge: array{parameters: array<string, mixed>, signature: string}, solution: array{counter: int, derivedKey: string}}
	 */
	private static function solve(array $challenge): array
	{
		self::assertIsArray($challenge['parameters']);
		self::assertIsString($challenge['signature']);
		/** @var array<string, mixed> $parameters */
		$parameters = $challenge['parameters'];

		$solution = (new Altcha())->solveChallenge(new SolveChallengeOptions(
			challenge: new Challenge(ChallengeParameters::fromArray($parameters), $challenge['signature']),
			algorithm: new Pbkdf2(),
		));
		self::assertNotNull($solution);

		return [
			'challenge' => ['parameters' => $parameters, 'signature' => $challenge['signature']],
			'solution' => ['counter' => $solution->counter, 'derivedKey' => $solution->derivedKey],
		];
	}
}
