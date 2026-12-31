<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\event;

use kirakyuukyoku\antispam\application\record_activity;
use kirakyuukyoku\antispam\application\solved_captcha_store;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\ext;
use phpbb\config\config;
use phpbb\event\data;
use phpbb\language\language;
use phpbb\request\request_interface;
use phpbb\user;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/** Without it, requests sent together with one solved captcha would each create an account or a post. */
class single_use_listener implements EventSubscriberInterface
{
	private const array GUARDED_POSTING_MODES = ['post', 'reply', 'quote'];

	public function __construct(
		private readonly solved_captcha_store $solved_captchas,
		private readonly config $config,
		private readonly request_interface $request,
		private readonly user $user,
		private readonly language $language,
		private readonly record_activity $record_activity,
	)
	{
	}

	/** @return array<string, string> */
	public static function getSubscribedEvents(): array
	{
		return [
			'core.ucp_register_user_row_after' => 'before_account_creation',
			'core.posting_modify_submit_post_before' => 'before_post',
		];
	}

	public function before_account_creation(): void
	{
		if ($this->config['enable_confirm'])
		{
			$this->claim(form_type::Registration);
		}
	}

	public function before_post(data $event): void
	{
		if ($this->config['enable_post_confirm'] && !$this->user->data['is_registered'] && in_array($event['mode'], self::GUARDED_POSTING_MODES, true))
		{
			$this->claim(form_type::Post);
		}
	}

	private function claim(form_type $form): void
	{
		if ($this->config['captcha_plugin'] !== ext::CAPTCHA)
		{
			return;
		}

		$captcha_id = $this->request->variable('confirm_id', '');
		if (!$this->solved_captchas->claim($captcha_id, $this->user->session_id, $form))
		{
			$this->record_activity->execute($form, activity::ProofRefused);
			$this->language->add_lang('common', 'kirakyuukyoku/antispam');
			trigger_error($this->language->lang('ALTCHA_ALREADY_USED'), E_USER_WARNING);
		}
	}
}
