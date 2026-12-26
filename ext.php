<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

namespace kirakyuukyoku\antispam;

/**
 * Written for old PHP versions on purpose: this file is what refuses them.
 */
class ext extends \phpbb\extension\base
{
	const CAPTCHA = 'kirakyuukyoku.antispam.captcha';

	/**
	 * @return bool|array<int, string> true, or the reasons why the extension cannot be enabled
	 */
	public function is_enableable()
	{
		/** @var \phpbb\language\language $language */
		$language = $this->container->get('language');
		$language->add_lang('install', 'kirakyuukyoku/antispam');

		$errors = [];
		if (PHP_VERSION_ID < 80400)
		{
			$errors[] = $language->lang('ALTCHA_NEEDS_PHP', PHP_VERSION);
		}
		if (phpbb_version_compare(PHPBB_VERSION, '3.3.0', '<') || phpbb_version_compare(PHPBB_VERSION, '4.0.0-dev', '>='))
		{
			$errors[] = $language->lang('ALTCHA_NEEDS_PHPBB', PHPBB_VERSION);
		}
		if (!file_exists(__DIR__ . '/vendor/autoload.php'))
		{
			$errors[] = $language->lang('ALTCHA_NEEDS_VENDOR');
		}

		return $errors ?: true;
	}

	/**
	 * phpBB cannot display the registration form while the selected captcha is missing.
	 *
	 * @param mixed $old_state
	 * @return mixed
	 */
	public function disable_step($old_state)
	{
		/** @var \phpbb\config\config $config */
		$config = $this->container->get('config');
		if ($config['captcha_plugin'] === self::CAPTCHA)
		{
			$config->set('captcha_plugin', extension_loaded('gd') ? 'core.captcha.plugins.gd' : 'core.captcha.plugins.nogd');
		}

		return parent::disable_step($old_state);
	}
}
