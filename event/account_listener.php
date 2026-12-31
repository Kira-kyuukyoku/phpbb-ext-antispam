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
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\form_type;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/** phpBB can still refuse a visitor who passed the check: a name already taken, a password too short. */
class account_listener implements EventSubscriberInterface
{
	public function __construct(private readonly record_activity $record_activity)
	{
	}

	/** @return array<string, string> */
	public static function getSubscribedEvents(): array
	{
		return ['core.ucp_register_register_after' => 'after_account_creation'];
	}

	public function after_account_creation(): void
	{
		$this->record_activity->execute(form_type::Registration, activity::AccountCreated);
	}
}
