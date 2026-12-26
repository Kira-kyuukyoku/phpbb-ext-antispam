<?php

/**
 * ALTCHA extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\captcha;

use kirakyuukyoku\altcha\application\settings_store;
use kirakyuukyoku\altcha\domain\challenge\complexity;
use kirakyuukyoku\altcha\domain\setting\invalid_setting;
use kirakyuukyoku\altcha\domain\setting\protection_settings;
use phpbb\language\language;
use phpbb\log\log_interface;
use phpbb\request\request_interface;
use phpbb\template\template;
use phpbb\user;

class settings_page
{
	private const string FORM_KEY = 'acp_altcha';

	public function __construct(
		private readonly settings_form $form,
		private readonly settings_store $settings_store,
		private readonly request_interface $request,
		private readonly template $template,
		private readonly language $language,
		private readonly log_interface $log,
		private readonly user $user,
	)
	{
	}

	/** @param \acp_captcha $module */
	public function display($module): void
	{
		$this->language->add_lang('acp', 'kirakyuukyoku/altcha');
		add_form_key(self::FORM_KEY);
		$module->tpl_name = '@kirakyuukyoku_altcha/acp_altcha';
		$module->page_title = 'ACP_VC_SETTINGS';

		if ($this->request->is_set_post('submit'))
		{
			$this->save($module->u_action);
		}

		$this->show($this->settings_store->load(), $module->u_action);
	}

	private function save(string $u_action): void
	{
		if (!check_form_key(self::FORM_KEY))
		{
			$this->stop('FORM_INVALID', $u_action, E_USER_WARNING);
		}

		try
		{
			$settings = $this->form->read($this->settings_store->load()->key);
		}
		catch (invalid_setting $e)
		{
			$this->stop('ACP_ALTCHA_INVALID_' . strtoupper($e->setting->value), $u_action, E_USER_WARNING);
		}

		$this->settings_store->save($settings);
		$this->log->add('admin', (int) $this->user->data['user_id'], $this->user->ip, 'LOG_CONFIG_VISUAL');
		$this->stop('CONFIG_UPDATED', $u_action, E_USER_NOTICE);
	}

	/** @param E_USER_NOTICE|E_USER_WARNING $level */
	private function stop(string $message, string $u_action, int $level): never
	{
		// phpBB's error handler prints the message and ends the page.
		trigger_error($this->language->lang($message) . adm_back_link($u_action), $level);
		exit;
	}

	private function show(protection_settings $settings, string $u_action): void
	{
		foreach (complexity::cases() as $complexity)
		{
			$this->template->assign_block_vars('altcha_complexity', [
				'VALUE' => $complexity->value,
				'LABEL' => $this->language->lang('ACP_ALTCHA_COMPLEXITY_' . strtoupper($complexity->value)),
				'S_SELECTED' => $complexity === $settings->complexity,
			]);
		}

		$this->template->assign_vars([
			'ALTCHA_LIFETIME' => $settings->lifetime->seconds,
			'ALTCHA_MINIMUM_DELAY' => $settings->minimum_delay->seconds,
			'ALTCHA_BURST' => $settings->quota->burst,
			'ALTCHA_REFILL' => $settings->quota->per_minute,
			'S_ALTCHA_BLOCK_DISPOSABLE' => $settings->block_disposable_emails,
			'S_ALTCHA_INSECURE' => !$this->request->is_secure(),
			'U_ACTION' => $u_action,
		]);
	}
}
