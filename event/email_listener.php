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
use kirakyuukyoku\antispam\application\screen_email;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\form_type;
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
		private readonly record_activity $record_activity,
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
		if ($this->refuses($event))
		{
			$this->record_activity->execute(form_type::Registration, activity::DisposableEmail);
		}
	}

	/** An address already in use is left alone: its owner must still be able to change the password. */
	public function screen_profile(data $event): void
	{
		$this->refuses($event, strtolower($this->user->data['user_email']));
	}

	private function refuses(data $event, string $current_email = ''): bool
	{
		/** @var array{submit: bool, data: array{email: string}, error: list<string>} $form */
		$form = $event->get_data();
		$email = $form['data']['email'];
		if (!$form['submit'] || strtolower($email) === $current_email || $this->screen_email->allows($email))
		{
			return false;
		}

		$this->language->add_lang('common', 'kirakyuukyoku/antispam');
		$event['error'] = [...$form['error'], $this->language->lang('ALTCHA_DISPOSABLE_EMAIL')];

		return true;
	}
}
