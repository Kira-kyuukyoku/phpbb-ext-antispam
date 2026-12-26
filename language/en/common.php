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
	'CAPTCHA_ALTCHA' => 'Anti-Spam Guard (with ALTCHA)',
	'ALTCHA_LABEL' => 'I’m not a robot',
	'ALTCHA_HONEYPOT_LABEL' => 'Leave this field empty',
	'ALTCHA_NOSCRIPT' => 'Please enable JavaScript in your browser to complete the anti-spam check.',
	'ALTCHA_FOOTER' => 'Protected by %s',
	'ALTCHA_LINK_LABEL' => 'ALTCHA (official website, opens in a new tab)',
	'ALTCHA_LOADING' => 'Loading…',
	'ALTCHA_REQUIRED' => 'Please complete the anti-spam check.',
	'ALTCHA_VERIFYING' => 'Checking…',
	'ALTCHA_VERIFIED' => 'Checked',
	'ALTCHA_WAIT' => 'Checking… please wait.',
	'ALTCHA_WIDGET_ERROR' => 'The check failed. Please try again in a minute.',
	'ALTCHA_WIDGET_EXPIRED' => 'The check has expired. Please try again.',
	'ALTCHA_FORM_INVALID' => 'The form could not be checked. Please submit it again.',
	'ALTCHA_FORM_EXPIRED' => 'The form was left open for too long. Please submit it again.',
	'ALTCHA_TOO_FAST' => 'The form was submitted too quickly. Please wait a few seconds and submit it again.',
	'ALTCHA_THROTTLED' => 'Too many attempts from your connection. Please wait a minute and try again.',
	'ALTCHA_PROOF_REFUSED' => 'The anti-spam check failed or has expired. Please submit the form again.',
	'ALTCHA_ALREADY_USED' => 'This form has already been sent. Please open it again to send another one.',
	'ALTCHA_DISPOSABLE_EMAIL' => 'Addresses from disposable e-mail services are not accepted. Please use a lasting address.',
]);
