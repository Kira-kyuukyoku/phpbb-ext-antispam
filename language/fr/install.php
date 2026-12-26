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
	'ALTCHA_NEEDS_PHP' => 'ALTCHA a besoin de PHP 8.4 ou plus récent. Ce serveur utilise PHP %s.',
	'ALTCHA_NEEDS_PHPBB' => 'ALTCHA a besoin de phpBB 3.3. Ce forum utilise phpBB %s.',
	'ALTCHA_NEEDS_VENDOR' => 'Le répertoire « vendor » est absent. Installez ALTCHA depuis une archive publiée, ou lancez « composer install --no-dev » dans son répertoire.',
]);
