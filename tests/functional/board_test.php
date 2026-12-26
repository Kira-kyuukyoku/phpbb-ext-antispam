<?php

namespace kirakyuukyoku\altcha\tests\functional;

/** @group functional */
class board_test extends \phpbb_functional_test_case
{
	private const CAPTCHA = 'kirakyuukyoku.altcha.captcha';

	protected static function setup_extensions()
	{
		return ['kirakyuukyoku/altcha'];
	}

	protected function setUp(): void
	{
		parent::setUp();
		$this->add_lang_ext('kirakyuukyoku/altcha', ['common', 'acp']);
		$this->add_lang(['common', 'acp/common', 'acp/board']);
	}

	public function test_the_administrator_can_select_altcha()
	{
		$form = $this->captcha_page()->selectButton('main_submit')->form();
		$form['select_captcha']->select(self::CAPTCHA);

		self::submit($form);

		$this->assertSame(self::CAPTCHA, $this->config('captcha_plugin'));
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_settings_are_saved_and_shown_again()
	{
		$crawler = self::submit($this->settings_form(), ['altcha_lifetime' => 240, 'altcha_complexity' => 'medium']);
		$this->assertStringContainsString($this->lang('CONFIG_UPDATED'), $crawler->filter('.successbox')->text());

		$form = $this->settings_form();
		$this->assertSame('240', $form['altcha_lifetime']->getValue());
		$this->assertSame('medium', $form['altcha_complexity']->getValue());
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_a_value_outside_its_limits_is_refused_with_its_reason()
	{
		$crawler = self::submit($this->settings_form(), ['altcha_burst' => 0]);

		$this->assertStringContainsString($this->lang('ACP_ALTCHA_INVALID_BURST'), $crawler->filter('.errorbox')->text());
		$this->assertSame('10', $this->config('kk_altcha_burst'));
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_a_forged_settings_form_is_refused()
	{
		$crawler = self::submit($this->settings_form(), ['altcha_burst' => 50, 'form_token' => 'forged']);

		$this->assertStringContainsString($this->lang('FORM_INVALID'), $crawler->filter('.errorbox')->text());
		$this->assertSame('10', $this->config('kk_altcha_burst'));
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_the_registration_form_offers_a_challenge()
	{
		$widget = $this->registration_page()->filter('altcha-widget');

		$this->assertSame('en-gb', $widget->attr('language'));
		$this->assertSame('I’m not a robot', json_decode($widget->attr('data-strings'), true)['label']);
		self::request('GET', ltrim($widget->attr('challenge'), '/'), [], false);
		$this->assertSame('PBKDF2/SHA-256', json_decode(self::get_content(), true)['parameters']['algorithm']);
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_a_registration_without_proof_is_refused()
	{
		$crawler = self::submit($this->registration_page()->selectButton('submit')->form(), [
			'username' => 'spammer',
			'email' => 'spammer@example.com',
			'new_password' => 'spammerspammer',
			'password_confirm' => 'spammerspammer',
		]);

		$this->assertStringContainsString($this->lang('ALTCHA_TOO_FAST'), $crawler->filter('.error')->text());
		$this->assertEmpty($this->user_exists('spammer'));
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_registration_survives_the_extension_being_disabled_then_deleted()
	{
		$this->disable_ext('kirakyuukyoku/altcha');

		$this->assertStringStartsWith('core.captcha.plugins.', $this->config('captcha_plugin'));
		$crawler = $this->registration_page();
		$this->assertCount(1, $crawler->filter('#username'));
		$this->assertCount(0, $crawler->filter('altcha-widget'));

		$this->delete_ext_data('kirakyuukyoku/altcha');

		$this->assertNull($this->config('kk_altcha_key'));
		$tools = (new \phpbb\db\tools\factory())->get($this->get_db());
		$this->assertFalse($tools->sql_table_exists('phpbb_kk_altcha_used'));
		$this->assertFalse($tools->sql_table_exists('phpbb_kk_altcha_bucket'));
	}

	private function captcha_page()
	{
		$this->login();
		$this->admin_login();

		return self::request('GET', 'adm/index.php?i=acp_captcha&mode=visual&sid=' . $this->sid);
	}

	private function settings_form()
	{
		return self::submit($this->captcha_page()->selectButton('configure')->form())->selectButton('submit')->form();
	}

	private function registration_page()
	{
		$this->logout_if_needed();
		$terms = self::request('GET', 'ucp.php?mode=register')->selectButton('agreed')->form();
		// phpBB refuses a form sent back within the second.
		sleep(1);

		return self::submit($terms);
	}

	private function logout_if_needed(): void
	{
		if (!empty($this->sid))
		{
			self::request('GET', 'ucp.php?mode=logout&sid=' . $this->sid, [], false);
			$this->sid = '';
		}
	}

	private function config(string $name): ?string
	{
		$db = $this->get_db();
		$result = $db->sql_query("SELECT config_value FROM phpbb_config WHERE config_name = '" . $db->sql_escape($name) . "'");
		$value = $db->sql_fetchfield('config_value');
		$db->sql_freeresult($result);

		return $value === false ? null : $value;
	}
}
