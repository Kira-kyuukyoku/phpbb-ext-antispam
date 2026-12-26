<?php

namespace kirakyuukyoku\antispam\tests\integration;

/** The real language files, so that a missing key fails the tests. */
final class english
{
	public static function language(): \phpbb\language\language
	{
		global $phpbb_root_path, $phpEx;

		$loader = new \phpbb\language\language_file_loader($phpbb_root_path, $phpEx);
		$loader->set_extension_manager(new \phpbb_mock_extension_manager($phpbb_root_path, [
			'kirakyuukyoku/antispam' => ['ext_name' => 'kirakyuukyoku/antispam', 'ext_active' => '1', 'ext_path' => 'ext/kirakyuukyoku/antispam/'],
		]));

		return new \phpbb\language\language($loader);
	}
}
