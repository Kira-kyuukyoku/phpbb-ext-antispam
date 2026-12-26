<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\setting;

use kirakyuukyoku\antispam\domain\challenge\lifetime;
use kirakyuukyoku\antispam\domain\setting\invalid_setting;
use kirakyuukyoku\antispam\domain\setting\setting_name;
use kirakyuukyoku\antispam\domain\submission\minimum_delay;
use kirakyuukyoku\antispam\domain\throttle\quota;
use PHPUnit\Framework\TestCase;

final class setting_bounds_test extends TestCase
{
	/** @return iterable<string, array{setting_name, \Closure(int): object, int, int}> */
	public static function bounded_settings(): iterable
	{
		yield 'challenge lifetime' => [setting_name::Lifetime, lifetime::from_seconds(...), 60, 3600];
		yield 'minimum delay' => [setting_name::MinimumDelay, minimum_delay::from_seconds(...), 0, 60];
		yield 'burst' => [setting_name::Burst, static fn (int $value): quota => quota::of($value, 5), 1, 100];
		yield 'refill' => [setting_name::Refill, static fn (int $value): quota => quota::of(10, $value), 1, 100];
	}

	/** @param \Closure(int): object $create */
	#[\PHPUnit\Framework\Attributes\DataProvider('bounded_settings')]
	public function test_accepts_its_limits_and_names_itself_when_outside(setting_name $name, \Closure $create, int $min, int $max): void
	{
		$create($min);
		$create($max);

		self::assertSame($name, self::refused_setting($create, $min - 1));
		self::assertSame($name, self::refused_setting($create, $max + 1));
	}

	/** @param \Closure(int): object $create */
	private static function refused_setting(\Closure $create, int $value): setting_name
	{
		try
		{
			$create($value);
		}
		catch (invalid_setting $refusal)
		{
			return $refusal->setting;
		}

		self::fail(sprintf('%d should have been refused.', $value));
	}
}
