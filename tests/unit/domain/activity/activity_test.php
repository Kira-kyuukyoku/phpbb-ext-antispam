<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\activity;

use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\verdict;
use PHPUnit\Framework\TestCase;

final class activity_test extends TestCase
{
	#[\PHPUnit\Framework\Attributes\TestWith([verdict::Accepted, activity::Accepted])]
	#[\PHPUnit\Framework\Attributes\TestWith([verdict::HoneypotFilled, activity::HoneypotFilled])]
	#[\PHPUnit\Framework\Attributes\TestWith([verdict::TokenInvalid, activity::FormInvalid])]
	#[\PHPUnit\Framework\Attributes\TestWith([verdict::TokenExpired, activity::FormInvalid])]
	#[\PHPUnit\Framework\Attributes\TestWith([verdict::TooFast, activity::TooFast])]
	#[\PHPUnit\Framework\Attributes\TestWith([verdict::Throttled, activity::Throttled])]
	#[\PHPUnit\Framework\Attributes\TestWith([verdict::ProofMissing, activity::ProofMissing])]
	#[\PHPUnit\Framework\Attributes\TestWith([verdict::ProofRefused, activity::ProofRefused])]
	public function test_every_verdict_is_counted(verdict $verdict, activity $activity): void
	{
		self::assertSame($activity, activity::of($verdict));
	}
}
