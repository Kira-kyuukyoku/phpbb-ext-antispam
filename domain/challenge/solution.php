<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\challenge;

/** A well-formed answer sent by the browser. Only a proof_of_work can tell whether it is right. */
final readonly class solution
{
	/** @param array<string, mixed> $parameters */
	private function __construct(
		public array $parameters,
		public string $signature,
		public int $counter,
		public string $derived_key,
		public int $expires_at,
	)
	{
	}

	/** @throws invalid_solution */
	public static function from_payload(string $payload): self
	{
		$content = json_decode((string) base64_decode($payload, true), true);
		$challenge = self::section($content, 'challenge');
		$parameters = self::section($challenge, 'parameters');
		$answer = self::section($content, 'solution');

		return new self(
			$parameters,
			self::text($challenge, 'signature'),
			self::number($answer, 'counter'),
			self::text($answer, 'derivedKey'),
			self::number($parameters, 'expiresAt'),
		);
	}

	public function is_expired(int $now): bool
	{
		return $now > $this->expires_at;
	}

	/** Identifies the challenge, not the answer: one challenge must not be spent twice with two answers. */
	public function fingerprint(): string
	{
		return hash('sha256', $this->signature);
	}

	/** @return array<string, mixed> */
	private static function section(mixed $content, string $name): array
	{
		$section = is_array($content) ? ($content[$name] ?? null) : null;
		if (!is_array($section))
		{
			throw self::missing($name);
		}

		/** @var array<string, mixed> $section */
		return $section;
	}

	/** @param array<string, mixed> $section */
	private static function text(array $section, string $name): string
	{
		$value = $section[$name] ?? null;

		return is_string($value) && $value !== '' ? $value : throw self::missing($name);
	}

	/** @param array<string, mixed> $section */
	private static function number(array $section, string $name): int
	{
		$value = $section[$name] ?? null;

		return is_int($value) ? $value : throw self::missing($name);
	}

	private static function missing(string $name): invalid_solution
	{
		return new invalid_solution(sprintf('The solution has no usable "%s".', $name));
	}
}
