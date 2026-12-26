<?php

/**
 * ALTCHA extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\event;

use kirakyuukyoku\altcha\application\screen_registration_email;
use phpbb\event\data;
use phpbb\language\language;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class registration_listener implements EventSubscriberInterface
{
	public function __construct(private readonly screen_registration_email $screen_registration_email, private readonly language $language)
	{
	}

	/** @return array<string, string> */
	public static function getSubscribedEvents(): array
	{
		return ['core.ucp_register_data_after' => 'screen_email'];
	}

	public function screen_email(data $event): void
	{
		/** @var array{submit: bool, data: array{email: string}, error: list<string>} $form */
		$form = $event->get_data();
		if (!$form['submit'] || $this->screen_registration_email->allows($form['data']['email']))
		{
			return;
		}

		$this->language->add_lang('common', 'kirakyuukyoku/altcha');
		$event['error'] = [...$form['error'], $this->language->lang('ALTCHA_DISPOSABLE_EMAIL')];
	}
}
