<?php

namespace kirakyuukyoku\antispam\tests\integration\captcha;

use kirakyuukyoku\antispam\application\issue_challenge;
use kirakyuukyoku\antispam\captcha\challenge_response;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\domain\throttle\throttle;
use kirakyuukyoku\antispam\infrastructure\altcha\pbkdf2_proof_of_work;
use kirakyuukyoku\antispam\infrastructure\config\config_settings_store;
use kirakyuukyoku\antispam\infrastructure\database\bucket_table;
use kirakyuukyoku\antispam\tests\integration\extension_database_test_case;
use kirakyuukyoku\antispam\tests\integration\recorded_activity;

class challenge_response_test extends extension_database_test_case
{
	public function test_the_challenge_is_fresh_json()
	{
		$response = $this->response()->create(form_type::Registration);

		$this->assertSame(200, $response->getStatusCode());
		$this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
		$challenge = json_decode($response->getContent(), true);
		$this->assertSame('PBKDF2/SHA-256', $challenge['parameters']['algorithm']);
		$this->assertNotEmpty($challenge['signature']);
	}

	public function test_a_client_asking_too_often_gets_a_429()
	{
		for ($i = 0; $i < 10; $i++)
		{
			$this->assertSame(200, $this->response()->create(form_type::Registration)->getStatusCode());
		}

		$this->assertSame(429, $this->response()->create(form_type::Registration)->getStatusCode());
	}

	private function response(): challenge_response
	{
		$user = $this->createMock('\phpbb\user');
		$user->ip = '8.8.8.8';
		$settings_store = new config_settings_store(new \phpbb\config\config([
			'kk_antispam_key' => str_repeat('ab', 32),
			'kk_antispam_complexity' => 'low',
			'kk_antispam_lifetime' => 300,
			'kk_antispam_minimum_delay' => 3,
			'kk_antispam_burst' => 10,
			'kk_antispam_refill' => 5,
			'kk_antispam_block_disposable' => 1,
		]));
		$throttle = new throttle(new bucket_table($this->db, 'phpbb_kk_antispam_bucket'));

		return new challenge_response(new issue_challenge(new pbkdf2_proof_of_work(), $throttle, $settings_store, (new recorded_activity())->recorder()), $user);
	}
}
