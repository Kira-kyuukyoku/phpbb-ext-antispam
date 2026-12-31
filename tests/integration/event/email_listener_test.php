<?php

namespace kirakyuukyoku\antispam\tests\integration\event;

use kirakyuukyoku\antispam\application\screen_email;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\email\disposable_email_policy;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\event\email_listener;
use kirakyuukyoku\antispam\infrastructure\config\config_settings_store;
use kirakyuukyoku\antispam\infrastructure\file\bundled_domain_list;
use kirakyuukyoku\antispam\tests\integration\english;
use kirakyuukyoku\antispam\tests\integration\recorded_activity;

class email_listener_test extends \phpbb_test_case
{
	/** @var recorded_activity */
	private $activity;

	protected function setUp(): void
	{
		parent::setUp();
		$this->activity = new recorded_activity();
	}

	public function test_it_listens_to_the_registration_and_profile_forms()
	{
		$this->assertSame([
			'core.ucp_register_data_after' => 'screen_registration',
			'core.ucp_profile_reg_details_validate' => 'screen_profile',
		], email_listener::getSubscribedEvents());
	}

	public function test_a_member_cannot_switch_to_a_disposable_address()
	{
		$errors = $this->profile_errors_for('someone@mailinator.com', 'someone@gmail.com');

		$this->assertCount(2, $errors);
		$this->assertStringContainsString('disposable', $errors[1]);
		$this->assertSame([], $this->activity->recorded, 'The profile is not one of the protected forms.');
	}

	public function test_a_member_can_switch_to_a_lasting_address()
	{
		$this->assertSame(['previous error'], $this->profile_errors_for('someone@example.org', 'someone@gmail.com'));
	}

	public function test_a_member_who_already_had_a_disposable_address_can_still_change_the_password()
	{
		$this->assertSame(['previous error'], $this->profile_errors_for('someone@mailinator.com', 'Someone@Mailinator.com'));
	}

	public function test_a_disposable_address_adds_an_error_to_the_others()
	{
		$errors = $this->errors_for('someone@mailinator.com', true);

		$this->assertCount(2, $errors);
		$this->assertSame('previous error', $errors[0]);
		$this->assertStringContainsString('disposable', $errors[1]);
		$this->assertSame([[form_type::Registration, activity::DisposableEmail]], $this->activity->recorded);
	}

	public function test_a_lasting_address_adds_no_error()
	{
		$this->assertSame(['previous error'], $this->errors_for('someone@gmail.com', true));
		$this->assertSame([], $this->activity->recorded);
	}

	public function test_a_form_that_is_only_displayed_is_not_judged()
	{
		$this->assertSame(['previous error'], $this->errors_for('someone@mailinator.com', false));
	}

	private function errors_for(string $email, bool $submit): array
	{
		$event = new \phpbb\event\data(['submit' => $submit, 'data' => ['email' => $email], 'cp_data' => [], 'error' => ['previous error']]);
		$this->listener('')->screen_registration($event);

		return $event['error'];
	}

	private function profile_errors_for(string $new_email, string $current_email): array
	{
		$event = new \phpbb\event\data(['submit' => true, 'data' => ['email' => $new_email], 'error' => ['previous error']]);
		$this->listener($current_email)->screen_profile($event);

		return $event['error'];
	}

	private function listener(string $current_email): email_listener
	{
		$user = $this->createMock('\phpbb\user');
		$user->data = ['user_email' => $current_email];
		$settings_store = new config_settings_store(new \phpbb\config\config([
			'kk_antispam_key' => str_repeat('ab', 32),
			'kk_antispam_complexity' => 'low',
			'kk_antispam_lifetime' => 300,
			'kk_antispam_minimum_delay' => 3,
			'kk_antispam_burst' => 10,
			'kk_antispam_refill' => 5,
			'kk_antispam_block_disposable' => 1,
		]));
		$policy = new disposable_email_policy(new bundled_domain_list());

		return new email_listener(new screen_email($policy, $settings_store), $user, english::language(), $this->activity->recorder());
	}
}
