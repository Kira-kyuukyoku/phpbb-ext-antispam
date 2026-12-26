<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\challenge;

use kirakyuukyoku\antispam\domain\challenge\invalid_solution;
use kirakyuukyoku\antispam\domain\challenge\solution;
use PHPUnit\Framework\TestCase;

final class solution_test extends TestCase
{
	private const array VALID = [
		'challenge' => [
			'parameters' => [
				'algorithm' => 'PBKDF2/SHA-256',
				'nonce' => 'aa',
				'salt' => 'bb',
				'cost' => 5000,
				'expiresAt' => 1000,
			],
			'signature' => 'signed',
		],
		'solution' => ['counter' => 7, 'derivedKey' => 'cc'],
	];

	/** @return iterable<string, array{string}> */
	public static function malformed_payloads(): iterable
	{
		yield 'empty' => [''];
		yield 'not base64' => ['%%%'];
		yield 'not JSON' => [base64_encode('{')];
		yield 'JSON but not an object' => [base64_encode('42')];

		$broken_values = [
			'no challenge' => ['challenge' => null],
			'challenge is text' => ['challenge' => 'x'],
			'no solution' => ['solution' => null],
			'counter is text' => ['solution' => ['counter' => '7']],
			'derived key is a list' => ['solution' => ['derivedKey' => []]],
			'no signature' => ['challenge' => ['signature' => null]],
			'empty signature' => ['challenge' => ['signature' => '']],
			'parameters are text' => ['challenge' => ['parameters' => 'x']],
			'no expiry' => ['challenge' => ['parameters' => ['expiresAt' => null]]],
			'expiry is text' => ['challenge' => ['parameters' => ['expiresAt' => 'soon']]],
		];
		foreach ($broken_values as $name => $broken_value)
		{
			yield $name => [self::encode(array_replace_recursive(self::VALID, $broken_value))];
		}
	}

	#[\PHPUnit\Framework\Attributes\DataProvider('malformed_payloads')]
	public function test_refuses_a_malformed_payload(string $payload): void
	{
		$this->expectException(invalid_solution::class);

		solution::from_payload($payload);
	}

	public function test_expires_once_its_last_second_has_passed(): void
	{
		$solution = solution::from_payload(self::encode(self::VALID));

		self::assertFalse($solution->is_expired(1000));
		self::assertTrue($solution->is_expired(1001));
	}

	public function test_the_same_challenge_has_the_same_fingerprint_whatever_the_answer(): void
	{
		$other_answer = array_replace_recursive(self::VALID, ['solution' => ['counter' => 8]]);
		$other_challenge = array_replace_recursive(self::VALID, ['challenge' => ['signature' => 'other']]);
		$fingerprint = solution::from_payload(self::encode(self::VALID))->fingerprint();

		self::assertSame($fingerprint, solution::from_payload(self::encode($other_answer))->fingerprint());
		self::assertNotSame($fingerprint, solution::from_payload(self::encode($other_challenge))->fingerprint());
	}

	/** @param array<mixed> $payload */
	private static function encode(array $payload): string
	{
		return base64_encode(json_encode($payload, JSON_THROW_ON_ERROR));
	}
}
