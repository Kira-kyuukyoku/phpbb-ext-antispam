<?php

namespace kirakyuukyoku\antispam\tests\integration\event;

use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\event\account_listener;
use kirakyuukyoku\antispam\tests\integration\recorded_activity;

class account_listener_test extends \phpbb_test_case
{
	public function test_an_account_created_by_the_registration_form_is_counted()
	{
		$activity = new recorded_activity();
		$listener = new account_listener($activity->recorder());
		$this->assertSame(['core.ucp_register_register_after' => 'after_account_creation'], account_listener::getSubscribedEvents());

		$listener->after_account_creation();

		$this->assertSame([[form_type::Registration, activity::AccountCreated]], $activity->recorded);
	}
}
