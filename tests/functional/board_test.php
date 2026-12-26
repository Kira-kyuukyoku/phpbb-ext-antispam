<?php

namespace kirakyuukyoku\antispam\tests\functional;

use AltchaOrg\Altcha\Algorithm\Pbkdf2;
use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\Challenge;
use AltchaOrg\Altcha\ChallengeParameters;
use AltchaOrg\Altcha\Payload;
use AltchaOrg\Altcha\SolveChallengeOptions;

/** @group functional */
class board_test extends \phpbb_functional_test_case
{
	private const CAPTCHA = 'kirakyuukyoku.antispam.captcha';

	protected static function setup_extensions()
	{
		return ['kirakyuukyoku/antispam'];
	}

	public static function setUpBeforeClass(): void
	{
		parent::setUpBeforeClass();
		require_once __DIR__ . '/../../vendor/autoload.php';
	}

	protected function setUp(): void
	{
		parent::setUp();
		$this->add_lang_ext('kirakyuukyoku/antispam', ['common', 'acp']);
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
		$this->assertSame('10', $this->config('kk_antispam_burst'));
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_a_forged_settings_form_is_refused()
	{
		$crawler = self::submit($this->settings_form(), ['altcha_burst' => 50, 'form_token' => 'forged']);

		$this->assertStringContainsString($this->lang('FORM_INVALID'), $crawler->filter('.errorbox')->text());
		$this->assertSame('10', $this->config('kk_antispam_burst'));
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_the_settings_page_warns_when_php_sees_a_proxy_instead_of_the_visitor()
	{
		$this->captcha_page();
		$page = 'adm/index.php?i=acp_captcha&mode=visual&configure=1&select_captcha=' . self::CAPTCHA . '&sid=' . $this->sid;
		$this->assertCount(0, self::request('GET', $page)->filter('#altcha_proxy'));

		self::$client->setHeader('X-Forwarded-For', '203.0.113.7');
		$warning = self::request('GET', $page)->filter('#altcha_proxy');
		self::$client->removeHeader('X-Forwarded-For');

		$this->assertStringContainsString('203.0.113.7', $warning->text());
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_a_member_cannot_switch_to_a_disposable_address_in_the_profile()
	{
		$this->login();
		$this->add_lang_ext('kirakyuukyoku/antispam', 'common');
		$page = self::request('GET', 'ucp.php?i=ucp_profile&mode=reg_details&sid=' . $this->sid);
		sleep(1);

		$answer = self::submit($page->selectButton('submit')->form([
			'email' => 'someone@mailinator.com',
			'cur_password' => 'adminadmin',
		]));

		$this->assertStringContainsString($this->lang('ALTCHA_DISPOSABLE_EMAIL'), $answer->text());
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_the_registration_form_offers_a_challenge()
	{
		$widget = $this->registration_page()->filter('altcha-widget');

		$this->assertSame('en-gb', $widget->attr('language'));
		$this->assertSame('I’m not a robot', json_decode($widget->attr('data-strings'), true)['label']);
		$this->assertSame('PBKDF2/SHA-256', $this->challenge_of($widget)['parameters']['algorithm']);
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_an_administrator_can_still_log_in_while_the_board_is_disabled()
	{
		$this->set_config('board_disable', '1');
		$this->set_config('ip_login_limit_max', '1');
		$this->logout_if_needed();
		$form = self::request('GET', 'ucp.php?mode=login')->selectButton('login')->form();
		sleep(1);
		$crawler = self::submit($form, ['username' => 'admin', 'password' => 'wrong']);
		$form = $crawler->selectButton('login')->form();
		sleep(1);
		$crawler = self::submit($form, ['username' => 'admin', 'password' => 'wrong']);

		$challenge = $this->challenge_of($crawler->filter('altcha-widget'));

		$this->set_config('board_disable', '0');
		$this->set_config('ip_login_limit_max', '50');
		$this->get_db()->sql_query('DELETE FROM phpbb_login_attempts');
		$this->assertArrayHasKey('signature', $challenge);
	}

	/** @depends test_the_administrator_can_select_altcha */
	public function test_one_proof_creates_one_account_even_with_simultaneous_requests()
	{
		$this->set_config('kk_antispam_complexity', 'low');
		$crawler = $this->registration_page();
		$payload = $this->solve($this->challenge_of($crawler->filter('altcha-widget')));
		sleep(4);
		$form = $crawler->selectButton('submit')->form();
		$fields = ['username' => 'racer0', 'email' => 'racer0@example.com', 'new_password' => 'racerracer', 'password_confirm' => 'different', 'altcha_payload' => $payload];
		$crawler = self::request('POST', substr($form->getUri(), strlen(self::$root_url)), $fields + $form->getPhpValues());
		$this->assertCount(0, $crawler->filter('altcha-widget'), 'The captcha should be solved.');
		sleep(1);

		$this->submit_together($crawler->selectButton('submit')->form(), 8);

		$result = $this->get_db()->sql_query("SELECT COUNT(*) AS total FROM phpbb_users WHERE username LIKE 'racer%'");
		$this->assertSame(1, (int) $this->get_db()->sql_fetchfield('total'));
		$this->get_db()->sql_freeresult($result);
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
		$this->disable_ext('kirakyuukyoku/antispam');

		$this->assertStringStartsWith('core.captcha.plugins.', $this->config('captcha_plugin'));
		$crawler = $this->registration_page();
		$this->assertCount(1, $crawler->filter('#username'));
		$this->assertCount(0, $crawler->filter('altcha-widget'));

		$this->delete_ext_data('kirakyuukyoku/antispam');

		$this->assertNull($this->config('kk_antispam_key'));
		$tools = (new \phpbb\db\tools\factory())->get($this->get_db());
		$this->assertFalse($tools->sql_table_exists('phpbb_kk_antispam_used'));
		$this->assertFalse($tools->sql_table_exists('phpbb_kk_antispam_bucket'));
	}

	private function challenge_of($widget): array
	{
		self::request('GET', ltrim($widget->attr('challenge'), './'), [], false);

		return json_decode(self::get_content(), true) ?? ['not JSON' => substr(strip_tags(self::get_content()), 0, 200)];
	}

	private function solve(array $challenge): string
	{
		$challenge = new Challenge(ChallengeParameters::fromArray($challenge['parameters']), $challenge['signature']);
		$solution = (new Altcha())->solveChallenge(new SolveChallengeOptions(algorithm: new Pbkdf2(), challenge: $challenge));

		return (new Payload($challenge, $solution))->toBase64();
	}

	private function submit_together($form, int $times): void
	{
		$cookies = [];
		foreach (self::$cookieJar->allRawValues(self::$root_url) as $name => $value)
		{
			$cookies[] = $name . '=' . $value;
		}

		$multi = curl_multi_init();
		$requests = [];
		for ($i = 1; $i <= $times; $i++)
		{
			$fields = ['username' => 'racer' . $i, 'email' => "racer$i@example.com", 'new_password' => 'racerracer', 'password_confirm' => 'racerracer', 'submit' => 'Submit'];
			$requests[$i] = curl_init($form->getUri());
			curl_setopt_array($requests[$i], [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_COOKIE => implode('; ', $cookies),
				CURLOPT_USERAGENT => self::$client->getServerParameter('HTTP_USER_AGENT', 'Symfony BrowserKit'),
				CURLOPT_POSTFIELDS => http_build_query($fields + $form->getPhpValues()),
			]);
			curl_multi_add_handle($multi, $requests[$i]);
		}
		do
		{
			curl_multi_exec($multi, $running);
			curl_multi_select($multi, 0.1);
		}
		while ($running);
	}

	private function set_config(string $name, string $value): void
	{
		$db = $this->get_db();
		$db->sql_query("UPDATE phpbb_config SET config_value = '" . $db->sql_escape($value) . "' WHERE config_name = '" . $db->sql_escape($name) . "'");
		$this->purge_cache();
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
