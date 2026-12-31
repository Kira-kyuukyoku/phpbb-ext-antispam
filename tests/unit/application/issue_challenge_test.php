<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\application;

use kirakyuukyoku\antispam\application\challenge_limit_reached;
use kirakyuukyoku\antispam\application\issue_challenge;
use kirakyuukyoku\antispam\application\record_activity;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\domain\throttle\client_address;
use kirakyuukyoku\antispam\domain\throttle\throttle;
use kirakyuukyoku\antispam\tests\unit\fake\fixed_calendar;
use kirakyuukyoku\antispam\tests\unit\fake\fixed_settings_store;
use kirakyuukyoku\antispam\tests\unit\fake\in_memory_activity_store;
use kirakyuukyoku\antispam\tests\unit\fake\in_memory_bucket_store;
use kirakyuukyoku\antispam\tests\unit\fake\scripted_proof_of_work;
use kirakyuukyoku\antispam\tests\unit\fake\settings;
use kirakyuukyoku\antispam\tests\unit\fake\submissions;
use PHPUnit\Framework\TestCase;

final class issue_challenge_test extends TestCase
{
	private issue_challenge $issue_challenge;
	private in_memory_activity_store $activities;

	protected function setUp(): void
	{
		$this->activities = new in_memory_activity_store();
		$this->issue_challenge = new issue_challenge(
			new scripted_proof_of_work(),
			new throttle(new in_memory_bucket_store()),
			new fixed_settings_store(settings::with()),
			new record_activity($this->activities, new fixed_calendar()),
		);
	}

	public function test_issues_a_challenge_with_the_forum_complexity_and_lifetime(): void
	{
		self::assertSame(['cost' => 5000, 'expiresAt' => submissions::NOW + 300], $this->issue());
	}

	public function test_refuses_the_eleventh_challenge_of_the_minute(): void
	{
		for ($i = 0; $i < 10; $i++)
		{
			$this->issue();
		}

		try
		{
			$this->issue();
			self::fail('The eleventh challenge was issued.');
		}
		catch (challenge_limit_reached)
		{
			$recorded = $this->activities->recorded();
			self::assertCount(11, $recorded);
			self::assertSame([form_type::Login, activity::ChallengeIssued], $recorded[9]);
			self::assertSame([form_type::Login, activity::Throttled], $recorded[10]);
		}
	}

	/** @return array<string, mixed> */
	private function issue(): array
	{
		return $this->issue_challenge->execute(form_type::Login, client_address::from_string('8.8.8.8'), submissions::NOW);
	}
}
