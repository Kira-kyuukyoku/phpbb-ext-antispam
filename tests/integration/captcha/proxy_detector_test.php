<?php

namespace kirakyuukyoku\antispam\tests\integration\captcha;

use kirakyuukyoku\antispam\captcha\proxy_detector;

class proxy_detector_test extends \phpbb_test_case
{
	/** @dataProvider requests */
	public function test_it_names_the_visitor_hidden_by_a_proxy(string $seen_by_php, array $headers, string $hidden_visitor)
	{
		$user = $this->createMock('\phpbb\user');
		$user->ip = $seen_by_php;

		$detector = new proxy_detector(new \phpbb_mock_request([], [], [], $headers), $user);

		$this->assertSame($hidden_visitor, $detector->hidden_visitor());
	}

	public static function requests(): array
	{
		return [
			'no proxy' => ['8.8.8.8', [], ''],
			'proxy not declared to PHP' => ['172.70.1.1', ['HTTP_X_FORWARDED_FOR' => '8.8.8.8'], '8.8.8.8'],
			'several proxies' => ['172.70.1.1', ['HTTP_X_FORWARDED_FOR' => '8.8.8.8, 10.0.0.1'], '8.8.8.8'],
			'Cloudflare' => ['172.70.1.1', ['HTTP_CF_CONNECTING_IP' => '8.8.8.8'], '8.8.8.8'],
			'nginx' => ['127.0.0.1', ['HTTP_X_REAL_IP' => '8.8.8.8'], '8.8.8.8'],
			'visitor address restored' => ['8.8.8.8', ['HTTP_X_FORWARDED_FOR' => '8.8.8.8, 10.0.0.1'], ''],
			'same IPv6 address written differently' => ['2001:4860::1', ['HTTP_X_REAL_IP' => '2001:4860:0:0:0:0:0:1'], ''],
			'not an address' => ['8.8.8.8', ['HTTP_X_FORWARDED_FOR' => '<script>'], ''],
		];
	}
}
