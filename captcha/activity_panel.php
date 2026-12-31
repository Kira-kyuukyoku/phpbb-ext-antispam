<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\captcha;

use kirakyuukyoku\antispam\application\clear_activity;
use kirakyuukyoku\antispam\application\report_activity;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\activity_report;
use kirakyuukyoku\antispam\domain\activity\activity_unavailable;
use kirakyuukyoku\antispam\domain\activity\period;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\ext;
use phpbb\language\language;
use phpbb\request\request_interface;
use phpbb\template\template;

class activity_panel
{
	private const string CLEAR = 'altcha_clear_activity';
	private const array REGISTRATION_ONLY = [activity::AccountCreated, activity::DisposableEmail];

	public function __construct(
		private readonly report_activity $report_activity,
		private readonly clear_activity $clear_activity,
		private readonly request_interface $request,
		private readonly template $template,
		private readonly language $language,
	)
	{
	}

	public function display(string $u_action): void
	{
		if ($this->request->is_set_post(self::CLEAR))
		{
			$this->clear($u_action);
		}

		$this->show();
	}

	/** phpBB asks for a confirmation on a page of its own, which also protects from forged requests. */
	private function clear(string $u_action): void
	{
		if (confirm_box(true))
		{
			$this->clear_activity->execute();
			trigger_error($this->language->lang('ACP_ALTCHA_ACTIVITY_CLEARED') . adm_back_link($u_action), E_USER_NOTICE);
		}

		confirm_box(false, 'ACP_ALTCHA_CLEAR_ACTIVITY', build_hidden_fields([
			self::CLEAR => 1,
			'configure' => 1,
			'select_captcha' => ext::CAPTCHA,
		]));
	}

	private function show(): void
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
			if ($form !== form_type::Registration && in_array($activity, self::REGISTRATION_ONLY, true))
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
