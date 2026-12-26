<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\challenge;

use kirakyuukyoku\antispam\domain\challenge\complexity;
use PHPUnit\Framework\TestCase;

final class complexity_test extends TestCase
{
	#[\PHPUnit\Framework\Attributes\TestWith(['low', 5000])]
	#[\PHPUnit\Framework\Attributes\TestWith(['medium', 50000])]
	#[\PHPUnit\Framework\Attributes\TestWith(['high', 200000])]
	public function test_each_level_has_its_own_solving_cost(string $level, int $expected_cost): void
	{
		self::assertSame($expected_cost, complexity::from($level)->cost());
	}
}
