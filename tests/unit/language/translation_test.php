<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\language;

final class translation_test extends \PHPUnit\Framework\TestCase
{
	#[\PHPUnit\Framework\Attributes\TestWith(['common'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['acp'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['install'])]
	public function test_french_translates_every_english_string(string $file): void
	{
		self::assertSame(array_keys(self::strings('en', $file)), array_keys(self::strings('fr', $file)));
	}

	/** @return array<string, string> */
	private static function strings(string $language, string $file): array
	{
		if (!defined('IN_PHPBB'))
		{
			define('IN_PHPBB', true);
		}
		$lang = [];
		include __DIR__ . '/../../../language/' . $language . '/' . $file . '.php';
		/** @var array<string, string> $lang */

		return $lang;
	}
}
