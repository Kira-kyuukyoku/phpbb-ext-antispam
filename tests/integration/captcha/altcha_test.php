<?php

namespace kirakyuukyoku\antispam\tests\integration\captcha;

use kirakyuukyoku\antispam\application\guard_submission;
use kirakyuukyoku\antispam\captcha\altcha;
use kirakyuukyoku\antispam\captcha\challenge_response;
use kirakyuukyoku\antispam\captcha\settings_page;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\setting\protection_settings;
use kirakyuukyoku\antispam\domain\submission\form_token;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\domain\submission\honeypot_check;
use kirakyuukyoku\antispam\domain\submission\submission;
use kirakyuukyoku\antispam\domain\submission\submission_check;
use kirakyuukyoku\antispam\domain\submission\verdict;
use kirakyuukyoku\antispam\infrastructure\config\config_settings_store;
use kirakyuukyoku\antispam\tests\integration\english;
use kirakyuukyoku\antispam\tests\integration\extension_database_test_case;
use kirakyuukyoku\antispam\tests\integration\recorded_activity;

class altcha_test extends extension_database_test_case
{
	private const SESSION = 'a1b2c3d4e5f6a1b2c3d4e5f6a1b2c3d4';
	private const KEY = '0123456789abcdef0123456789abcdef0123456789abcdef0123456789abcdef';

	/** @var array<string, mixed> */
	private $assigned = [];

	/** @var submission[] */
	private $submissions = [];

	/** @var recorded_activity */
	private $activity;

	protected function setUp(): void
	{
		parent::setUp();
		$this->activity = new recorded_activity();
	}

	public function test_an_accepted_submission_solves_the_captcha()
	{
		$captcha = $this->captcha(verdict::Accepted);

		$this->assertFalse($captcha->validate());
		$this->assertTrue($captcha->is_solved());
		$this->assertFalse($captcha->get_template());
	}

	public function test_a_solved_captcha_is_not_asked_again_when_the_form_comes_back()
	{
		$first = $this->captcha(verdict::Accepted);
		$first->validate();

		$second = $this->captcha(verdict::ProofRefused, $first->get_hidden_fields());

		$this->assertFalse($second->validate());
		$this->assertTrue($second->is_solved());
		$this->assertCount(1, $this->submissions);
	}

	/** @dataProvider refusals */
	public function test_a_refused_submission_explains_why(verdict $verdict, string $message)
	{
		$captcha = $this->captcha($verdict);

		$this->assertStringContainsString($message, $captcha->validate());
		$this->assertFalse($captcha->is_solved());
		$this->assertSame('@kirakyuukyoku_antispam/captcha_altcha.html', $captcha->get_template());
	}

	public static function refusals(): array
	{
		return [
			[verdict::HoneypotFilled, 'could not be checked'],
			[verdict::TokenInvalid, 'could not be checked'],
			[verdict::TokenExpired, 'open for too long'],
			[verdict::TooFast, 'too quickly'],
			[verdict::Throttled, 'Too many attempts'],
			[verdict::ProofRefused, 'anti-spam check'],
			[verdict::ProofMissing, 'anti-spam check'],
		];
	}

	public function test_the_whole_submission_reaches_the_checks()
	{
		$honeypot = honeypot_check::field_name(secret_key::from_string(self::KEY));

		$this->captcha(verdict::Accepted, ['altcha_payload' => 'proof', 'altcha_token' => 'token', $honeypot => 'spam'], CONFIRM_LOGIN)->validate();

		$submission = $this->submissions[0];
		$this->assertSame(form_type::Login, $submission->form);
		$this->assertSame(['spam', 'token', self::SESSION, 'proof'], [$submission->honeypot, $submission->token, $submission->session_id, $submission->payload]);
		$this->assertEqualsWithDelta(time(), $submission->received_at, 5);
	}

	public function test_the_form_carries_a_token_bound_to_the_session()
	{
		$this->captcha(verdict::Accepted)->get_template();

		$issued_at = form_token::issued_at($this->assigned['ALTCHA_TOKEN'], secret_key::from_string(self::KEY), self::SESSION);
		$this->assertEqualsWithDelta(time(), $issued_at, 5);
		$this->assertStringContainsString('ucp.php?mode=confirm&amp;confirm_id=' . $this->assigned['CONFIRM_ID'] . '&amp;type=1', $this->assigned['U_ALTCHA_CHALLENGE']);
		$this->assertTrue($this->assigned['S_CONFIRM_CODE']);
	}

	public function test_a_form_is_counted_when_it_is_shown_with_a_challenge()
	{
		$this->captcha(verdict::Accepted, [], CONFIRM_POST)->get_template();
		$this->assertSame([[form_type::Post, activity::FormShown]], $this->activity->recorded);

		$solved = $this->captcha(verdict::Accepted, [], CONFIRM_POST);
		$solved->validate();
		$solved->get_template();
		$this->assertCount(2, $this->activity->recorded);
		$this->assertSame([form_type::Post, activity::Accepted], $this->activity->recorded[1]);
	}

	private function captcha(verdict $verdict, array $post = [], int $type = CONFIRM_REG): altcha
	{
		global $config, $db, $phpbb_dispatcher, $phpbb_root_path, $phpEx, $request, $user;

		$check = new class($verdict, $this->submissions) implements submission_check
		{
			private $verdict;
			private $submissions;

			public function __construct(verdict $verdict, array &$submissions)
			{
				$this->verdict = $verdict;
				$this->submissions = &$submissions;
			}

			public function check(submission $submission, protection_settings $settings): verdict
			{
				$this->submissions[] = $submission;

				return $this->verdict;
			}
		};

		$db = $this->db;
		$phpbb_dispatcher = new \phpbb_mock_event_dispatcher();
		$request = new \phpbb_mock_request([], $post);
		$config = new \phpbb\config\config([
			'kk_antispam_key' => self::KEY,
			'kk_antispam_complexity' => 'low',
			'kk_antispam_lifetime' => 300,
			'kk_antispam_minimum_delay' => 3,
			'kk_antispam_burst' => 10,
			'kk_antispam_refill' => 5,
			'kk_antispam_block_disposable' => 1,
			'confirm_refresh' => 0,
			'contact_admin_form_enable' => 0,
			'board_contact' => 'admin@example.com',
			'email_enable' => 0,
		]);
		$user = $this->createMock('\phpbb\user');
		$user->method('is_setup')->willReturn(true);
		$user->ip = '8.8.8.8';
		$user->session_id = self::SESSION;
		$user->lang = ['CONFIRM_CODE_WRONG' => 'wrong'];
		$template = $this->createMock('\phpbb\template\template');
		$template->method('assign_vars')->willReturnCallback(function (array $variables) {
			$this->assigned = $variables + $this->assigned;
		});
		$settings_store = new config_settings_store($config);

		$captcha = new altcha(new guard_submission([$check], $settings_store, $this->activity->recorder()), $settings_store, $request, $user, $template, english::language(), $this->createMock(challenge_response::class), $this->createMock(settings_page::class), $this->activity->recorder(), $phpbb_root_path, $phpEx);
		$captcha->init($type);

		return $captcha;
	}
}
