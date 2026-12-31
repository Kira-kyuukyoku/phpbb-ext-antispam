<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\captcha;

use kirakyuukyoku\antispam\application\report_activity;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\activity_report;
use kirakyuukyoku\antispam\domain\activity\activity_unavailable;
use kirakyuukyoku\antispam\domain\activity\period;
use kirakyuukyoku\antispam\domain\submission\form_type;
use phpbb\language\language;
use phpbb\template\template;

class activity_panel
{
	public function __construct(
		private readonly report_activity $report_activity,
		private readonly template $template,
		private readonly language $language,
	)
	{
	}

	public function show(): void
	{
		try
		{
			$report = $this->report_activity->execute();
		}
		catch (activity_unavailable)
		{
			$this->template->assign_vars(['S_ALTCHA_ACTIVITY_UNAVAILABLE' => true]);

			return;
		}

		$this->template->assign_vars(['S_ALTCHA_ACTIVITY_UNAVAILABLE' => false]);
		foreach (form_type::cases() as $form)
		{
			if ($form === form_type::Registration || $report->is_active($form))
			{
				$this->show_form($form, $report);
			}
		}
	}

	private function show_form(form_type $form, activity_report $report): void
	{
		$this->template->assign_block_vars('altcha_form', [
			'NAME' => $form->value,
			'LABEL' => $this->language->lang('ACP_ALTCHA_FORM_' . strtoupper($form->value)),
		]);
		foreach (activity::cases() as $activity)
		{
			if ($activity === activity::DisposableEmail && $form !== form_type::Registration)
			{
				continue;
			}
			$this->template->assign_block_vars('altcha_form.line', [
				'NAME' => $activity->value,
				'LABEL' => $this->language->lang('ACP_ALTCHA_ACTIVITY_' . strtoupper($activity->value)),
				'TODAY' => $report->total($form, $activity, period::Today),
				'WEEK' => $report->total($form, $activity, period::Week),
				'MONTH' => $report->total($form, $activity, period::Month),
			]);
		}
	}
}
