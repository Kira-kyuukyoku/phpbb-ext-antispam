<?php

namespace kirakyuukyoku\altcha\tests\integration\event;

use kirakyuukyoku\altcha\application\screen_registration_email;
use kirakyuukyoku\altcha\domain\email\disposable_email_policy;
use kirakyuukyoku\altcha\event\registration_listener;
use kirakyuukyoku\altcha\infrastructure\config\config_settings_store;
use kirakyuukyoku\altcha\infrastructure\file\bundled_domain_list;
use kirakyuukyoku\altcha\tests\integration\english;

class registration_listener_test extends \phpbb_test_case
{
	public function test_it_listens_to_the_registration_form()
	{
		$this->assertArrayHasKey('core.ucp_register_data_after', registration_listener::getSubscribedEvents());
	}

	public function test_a_disposable_address_adds_an_error_to_the_others()
	{
		$errors = $this->errors_for('someone@mailinator.com', true);

		$this->assertCount(2, $errors);
		$this->assertSame('previous error', $errors[0]);
		$this->assertStringContainsString('disposable', $errors[1]);
	}

	public function test_a_lasting_address_adds_no_error()
	{
		$this->assertSame(['previous error'], $this->errors_for('someone@gmail.com', true));
	}

	public function test_a_form_that_is_only_displayed_is_not_judged()
	{
		$this->assertSame(['previous error'], $this->errors_for('someone@mailinator.com', false));
	}

	private function errors_for(string $email, bool $submit): array
	{
		$settings_store = new config_settings_store(new \phpbb\config\config([
			'kk_altcha_key' => str_repeat('ab', 32),
			'kk_altcha_complexity' => 'low',
			'kk_altcha_lifetime' => 300,
			'kk_altcha_minimum_delay' => 3,
			'kk_altcha_burst' => 10,
			'kk_altcha_refill' => 5,
			'kk_altcha_block_disposable' => 1,
		]));
		$policy = new disposable_email_policy(new bundled_domain_list());
		$listener = new registration_listener(new screen_registration_email($policy, $settings_store), english::language());
		$event = new \phpbb\event\data(['submit' => $submit, 'data' => ['email' => $email], 'cp_data' => [], 'error' => ['previous error']]);

		$listener->screen_email($event);

		return $event['error'];
	}
}
