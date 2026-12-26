<?php

/**
 * ALTCHA extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ALTCHA_NEEDS_PHP' => 'ALTCHA needs PHP 8.4 or later. This server runs PHP %s.',
	'ALTCHA_NEEDS_PHPBB' => 'ALTCHA needs phpBB 3.3. This board runs phpBB %s.',
	'ALTCHA_NEEDS_VENDOR' => 'The “vendor” directory is missing. Install ALTCHA from a release archive, or run “composer install --no-dev” in its directory.',
]);
