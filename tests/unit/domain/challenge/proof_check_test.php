<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\challenge;

use kirakyuukyoku\antispam\domain\challenge\proof_check;
use kirakyuukyoku\antispam\domain\submission\verdict;
use kirakyuukyoku\antispam\tests\unit\fake\in_memory_used_challenge_store;
use kirakyuukyoku\antispam\tests\unit\fake\scripted_proof_of_work;
use kirakyuukyoku\antispam\tests\unit\fake\settings;
use kirakyuukyoku\antispam\tests\unit\fake\submissions;
use PHPUnit\Framework\TestCase;

final class proof_check_test extends TestCase
{
	private in_memory_used_challenge_store $store;

	protected function setUp(): void
	{
		$this->store = new in_memory_used_challenge_store();
	}

	public function test_accepts_a_right_answer_only_once(): void
	{
		self::assertSame(verdict::Accepted, $this->submit(scripted_proof_of_work::payload()));
		self::assertSame(verdict::ProofRefused, $this->submit(scripted_proof_of_work::payload()));
	}

	public function test_a_wrong_answer_does_not_spend_the_challenge(): void
	{
		self::assertSame(verdict::ProofRefused, $this->submit(scripted_proof_of_work::payload(counter: 1)));
		self::assertSame(verdict::Accepted, $this->submit(scripted_proof_of_work::payload()));
	}

	public function test_refuses_an_expired_challenge_without_spending_it(): void
	{
		self::assertSame(verdict::ProofRefused, $this->submit(scripted_proof_of_work::payload(expires_at: submissions::NOW - 1)));
		self::assertSame([], $this->store->spent);
	}

	#[\PHPUnit\Framework\Attributes\TestWith(['garbage'])]
	public function test_refuses_a_malformed_answer(string $payload): void
	{
		self::assertSame(verdict::ProofRefused, $this->submit($payload));
	}

	/** A robot without JavaScript, or a widget that does not work: worth telling apart from a wrong answer. */
	public function test_a_missing_answer_has_its_own_verdict(): void
	{
		self::assertSame(verdict::ProofMissing, $this->submit(''));
	}

	private function submit(string $payload): verdict
	{
		return (new proof_check(new scripted_proof_of_work(), $this->store))
			->check(submissions::with(payload: $payload), settings::with());
	}
}
