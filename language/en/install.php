<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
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
	'ALTCHA_NEEDS_PHP' => 'Anti-Spam Guard needs PHP 8.4 or later. This server runs PHP %s.',
	'ALTCHA_NEEDS_PHPBB' => 'Anti-Spam Guard needs phpBB 3.3. This board runs phpBB %s.',
	'ALTCHA_NEEDS_VENDOR' => 'The “vendor” directory is missing. Install Anti-Spam Guard from a release archive, or run “composer install --no-dev” in its directory.',
]);
