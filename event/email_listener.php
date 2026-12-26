<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\event;

use kirakyuukyoku\antispam\application\screen_email;
use phpbb\event\data;
use phpbb\language\language;
use phpbb\user;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class email_listener implements EventSubscriberInterface
{
	public function __construct(
		private readonly screen_email $screen_email,
		private readonly user $user,
		private readonly language $language,
	)
	{
	}

	/** @return array<string, string> */
	public static function getSubscribedEvents(): array
	{
		return [
			'core.ucp_register_data_after' => 'screen_registration',
			'core.ucp_profile_reg_details_validate' => 'screen_profile',
		];
	}

	public function screen_registration(data $event): void
	{
		$this->screen($event);
	}

	/** An address already in use is left alone: its owner must still be able to change the password. */
	public function screen_profile(data $event): void
	{
		$this->screen($event, strtolower($this->user->data['user_email']));
	}

	private function screen(data $event, string $current_email = ''): void
	{
		/** @var array{submit: bool, data: array{email: string}, error: list<string>} $form */
		$form = $event->get_data();
		$email = $form['data']['email'];
		if (!$form['submit'] || strtolower($email) === $current_email || $this->screen_email->allows($email))
		{
			return;
		}

		$this->language->add_lang('common', 'kirakyuukyoku/antispam');
		$event['error'] = [...$form['error'], $this->language->lang('ALTCHA_DISPOSABLE_EMAIL')];
	}
}
