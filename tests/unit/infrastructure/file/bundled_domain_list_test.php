<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\infrastructure\file;

use kirakyuukyoku\antispam\infrastructure\file\bundled_domain_list;
use PHPUnit\Framework\TestCase;

final class bundled_domain_list_test extends TestCase
{
	public function test_knows_the_domains_of_the_bundled_file(): void
	{
		$list = new bundled_domain_list();

		self::assertTrue($list->contains('mailinator.com'));
		self::assertFalse($list->contains('gmail.com'));
		self::assertFalse($list->contains(''));
	}
}
