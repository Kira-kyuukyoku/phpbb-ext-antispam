<?php

namespace kirakyuukyoku\antispam\tests\integration\captcha;

use kirakyuukyoku\antispam\application\calendar;
use kirakyuukyoku\antispam\application\clear_activity;
use kirakyuukyoku\antispam\application\report_activity;
use kirakyuukyoku\antispam\captcha\activity_panel;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\activity_store;
use kirakyuukyoku\antispam\domain\activity\activity_unavailable;
use kirakyuukyoku\antispam\domain\activity\daily_count;
use kirakyuukyoku\antispam\domain\activity\day;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\tests\integration\english;

class activity_panel_test extends \phpbb_test_case
{
	/** @var array<string, list<array<string, mixed>>> */
	private $blocks = [];

	/** @var array<string, mixed> */
	private $assigned = [];

	public function test_each_activity_has_a_label_and_its_three_totals()
	{
		$this->show([
			new daily_count(new day('2026-12-31'), form_type::Registration, activity::TooFast, 1),
			new daily_count(new day('2026-12-30'), form_type::Registration, activity::TooFast, 2),
			new daily_count(new day('2026-12-10'), form_type::Registration, activity::TooFast, 4),
		]);

		$lines = array_column($this->blocks['altcha_form.line'], null, 'NAME');
		$this->assertSame(['TODAY' => 1, 'WEEK' => 3, 'MONTH' => 7], array_intersect_key($lines['too_fast'], ['TODAY' => 0, 'WEEK' => 0, 'MONTH' => 0]));
		$this->assertCount(count(activity::cases()), $lines);
		foreach ($lines as $line)
		{
			$this->assertStringNotContainsString('ACP_ALTCHA', $line['LABEL']);
		}
		$this->assertFalse($this->assigned['S_ALTCHA_ACTIVITY_UNAVAILABLE']);
	}

	public function test_registration_is_always_shown_and_the_other_forms_once_used()
	{
		$this->show([]);
		$this->assertSame(['Registration'], array_column($this->blocks['altcha_form'], 'LABEL'));

		$this->blocks = [];
		$this->show([new daily_count(new day('2026-12-31'), form_type::Report, activity::FormShown, 1)]);
		$this->assertSame(['Registration', 'Reports'], array_column($this->blocks['altcha_form'], 'LABEL'));
	}

	public function test_accounts_and_disposable_addresses_are_only_counted_at_registration()
	{
		$this->show([new daily_count(new day('2026-12-31'), form_type::Login, activity::FormShown, 1)]);

		$names = array_count_values(array_column($this->blocks['altcha_form.line'], 'NAME'));
		$this->assertSame([1, 1, 2], [$names['disposable_email'], $names['account_created'], $names['accepted']]);
	}

	public function test_the_administrator_is_told_when_nothing_can_be_counted()
	{
		$this->show(null);

		$this->assertTrue($this->assigned['S_ALTCHA_ACTIVITY_UNAVAILABLE']);
		$this->assertSame([], $this->blocks);
	}

	/** @param daily_count[]|null $counts null when the table is missing */
	private function show(?array $counts): void
	{
		$store = $this->createMock(activity_store::class);
		$counts === null
			? $store->method('since')->willThrowException(new activity_unavailable())
			: $store->method('since')->willReturn($counts);
		$calendar = $this->createMock(calendar::class);
		$calendar->method('today')->willReturn(new day('2026-12-31'));
		$template = $this->createMock('\phpbb\template\template');
		$template->method('assign_block_vars')->willReturnCallback(function (string $block, array $variables) {
			$this->blocks[$block][] = $variables;
		});
		$template->method('assign_vars')->willReturnCallback(function (array $variables) {
			$this->assigned = $variables + $this->assigned;
		});
		$language = english::language();
		$language->add_lang('acp', 'kirakyuukyoku/antispam');

		(new activity_panel(new report_activity($store, $calendar), new clear_activity($store), new \phpbb_mock_request(), $template, $language))->display('');
	}
}
