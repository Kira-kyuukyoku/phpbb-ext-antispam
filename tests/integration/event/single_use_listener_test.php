<?php

namespace kirakyuukyoku\antispam\tests\integration\event;

use kirakyuukyoku\antispam\application\solved_captcha_store;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\event\single_use_listener;
use kirakyuukyoku\antispam\ext;
use kirakyuukyoku\antispam\tests\integration\english;
use kirakyuukyoku\antispam\tests\integration\recorded_activity;

class single_use_listener_test extends \phpbb_test_case
{
	/** @var recorded_activity */
	private $activity;

	protected function setUp(): void
	{
		parent::setUp();
		$this->activity = new recorded_activity();
	}

	public function test_a_captcha_claimed_elsewhere_stops_the_registration()
	{
		$this->setExpectedTriggerError(E_USER_WARNING, 'already been sent');

		$this->listener($this->store(form_type::Registration, false))->before_account_creation();
	}

	public function test_a_captcha_claimed_elsewhere_is_counted()
	{
		$this->setExpectedTriggerError(E_USER_WARNING, 'already been sent');

		try
		{
			$this->listener($this->store(form_type::Post, false))->before_post(new \phpbb\event\data(['mode' => 'post']));
		}
		finally
		{
			$this->assertSame([[form_type::Post, activity::ProofRefused]], $this->activity->recorded);
		}
	}

	/** @dataProvider guest_modes */
	public function test_a_guest_post_claims_its_captcha(string $mode)
	{
		$this->listener($this->store(form_type::Post, true))->before_post(new \phpbb\event\data(['mode' => $mode]));
	}

	public static function guest_modes(): array
	{
		return [['post'], ['reply'], ['quote']];
	}

	/** @dataProvider forms_without_altcha */
	public function test_forms_without_altcha_are_left_alone(array $config, bool $is_registered, string $mode)
	{
		$store = $this->createMock(solved_captcha_store::class);
		$store->expects($this->never())->method('claim');
		$listener = $this->listener($store, $config, $is_registered);

		$listener->before_post(new \phpbb\event\data(['mode' => $mode]));
		if (isset($config['captcha_plugin']) || isset($config['enable_confirm']))
		{
			$listener->before_account_creation();
		}
	}

	public static function forms_without_altcha(): array
	{
		return [
			'another captcha' => [['captcha_plugin' => 'core.captcha.plugins.gd'], false, 'post'],
			'captchas turned off' => [['enable_confirm' => 0, 'enable_post_confirm' => 0], false, 'post'],
			'registered author' => [[], true, 'post'],
			'edition' => [[], false, 'edit'],
		];
	}

	private function store(form_type $form, bool $claimed): solved_captcha_store
	{
		$store = $this->createMock(solved_captcha_store::class);
		$store->expects($this->once())->method('claim')->with('captcha', 'session', $form)->willReturn($claimed);

		return $store;
	}

	private function listener(solved_captcha_store $store, array $config = [], bool $is_registered = false): single_use_listener
	{
		$user = $this->createMock('\phpbb\user');
		$user->session_id = 'session';
		$user->data = ['is_registered' => $is_registered];
		$config = new \phpbb\config\config($config + ['captcha_plugin' => ext::CAPTCHA, 'enable_confirm' => 1, 'enable_post_confirm' => 1]);

		return new single_use_listener($store, $config, new \phpbb_mock_request([], ['confirm_id' => 'captcha']), $user, english::language(), $this->activity->recorder());
	}
}
