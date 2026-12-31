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
	'ACP_ALTCHA_EXPLAIN' => 'The visitor’s browser solves a small calculation in the background. No puzzle, no cookie, and no data sent to a third party.',
	'ACP_ALTCHA_INSECURE' => 'This page was not loaded over HTTPS. Browsers only allow the calculation over HTTPS (or on localhost): visitors using plain HTTP will not be able to register.',
	'ACP_ALTCHA_PROXY' => 'Your board seems to be behind a proxy: PHP sees the address %1$s, while the proxy announces %2$s. All visitors then share the same limit, and a single bot can block registration for everyone. Ask your host to pass the visitor’s address to PHP.',
	'ACP_ALTCHA_ACTIVITY' => 'Activity',
	'ACP_ALTCHA_ACTIVITY_EXPLAIN' => 'Counted for each day and each form, without any IP address, name or e-mail address, and erased after 90 days. One attempt can appear on several lines.',
	'ACP_ALTCHA_ACTIVITY_UNAVAILABLE' => 'The activity is not counted yet: the files of the extension were updated, but not its tables. Disable the extension, then enable it again.',
	'ACP_ALTCHA_CLEAR_ACTIVITY' => 'Reset the counters',
	'ACP_ALTCHA_CLEAR_ACTIVITY_CONFIRM' => 'Erase the whole activity, for every form and every day? The settings are kept.',
	'ACP_ALTCHA_ACTIVITY_CLEARED' => 'The counters were reset.',
	'ACP_ALTCHA_ACTIVITY_TODAY' => 'Today',
	'ACP_ALTCHA_ACTIVITY_WEEK' => '7 days',
	'ACP_ALTCHA_ACTIVITY_MONTH' => '30 days',
	'ACP_ALTCHA_ACTIVITY_FORM_SHOWN' => 'Form displayed',
	'ACP_ALTCHA_ACTIVITY_CHALLENGE_ISSUED' => 'Calculation requested: the visitor starts filling in the form',
	'ACP_ALTCHA_ACTIVITY_ACCEPTED' => 'Check passed',
	'ACP_ALTCHA_ACTIVITY_ACCOUNT_CREATED' => 'Account created',
	'ACP_ALTCHA_ACTIVITY_PROOF_MISSING' => 'Refused: no calculation sent',
	'ACP_ALTCHA_ACTIVITY_PROOF_REFUSED' => 'Refused: calculation wrong, expired or already used',
	'ACP_ALTCHA_ACTIVITY_FORM_INVALID' => 'Refused: form forged or open for too long',
	'ACP_ALTCHA_ACTIVITY_HONEYPOT_FILLED' => 'Refused: trap field filled in',
	'ACP_ALTCHA_ACTIVITY_TOO_FAST' => 'Refused: filled in too quickly',
	'ACP_ALTCHA_ACTIVITY_DISPOSABLE_EMAIL' => 'Refused: disposable e-mail address',
	'ACP_ALTCHA_ACTIVITY_THROTTLED' => 'Refused: too many attempts',
	'ACP_ALTCHA_FORM_REGISTRATION' => 'Registration',
	'ACP_ALTCHA_FORM_LOGIN' => 'Login',
	'ACP_ALTCHA_FORM_POST' => 'Guest posts',
	'ACP_ALTCHA_FORM_REPORT' => 'Reports',
	'ACP_ALTCHA_CHALLENGE' => 'Calculation',
	'ACP_ALTCHA_COMPLEXITY' => 'Difficulty',
	'ACP_ALTCHA_COMPLEXITY_EXPLAIN' => 'The higher it is, the more each attempt costs a spammer, and the longer visitors wait, especially on a phone.',
	'ACP_ALTCHA_COMPLEXITY_LOW' => 'Low',
	'ACP_ALTCHA_COMPLEXITY_MEDIUM' => 'Medium',
	'ACP_ALTCHA_COMPLEXITY_HIGH' => 'High',
	'ACP_ALTCHA_LIFETIME' => 'Validity of a calculation',
	'ACP_ALTCHA_LIFETIME_EXPLAIN' => 'From 60 to 3600 seconds. Each calculation can be used only once.',
	'ACP_ALTCHA_FORMS' => 'Forms',
	'ACP_ALTCHA_MINIMUM_DELAY' => 'Minimum time to fill in a form',
	'ACP_ALTCHA_MINIMUM_DELAY_EXPLAIN' => 'From 0 to 60 seconds; 0 disables this protection. It applies to registration only.',
	'ACP_ALTCHA_BLOCK_DISPOSABLE' => 'Refuse disposable e-mail addresses',
	'ACP_ALTCHA_BLOCK_DISPOSABLE_EXPLAIN' => 'Applies to registration and to a change of address in the profile. The list of domains is shipped with the extension.',
	'ACP_ALTCHA_LIMIT' => 'Limit per IP address',
	'ACP_ALTCHA_BURST' => 'Attempts in a row',
	'ACP_ALTCHA_BURST_EXPLAIN' => 'From 1 to 100. Addresses are stored as a fingerprint, never in clear.',
	'ACP_ALTCHA_REFILL' => 'Attempts regained per minute',
	'ACP_ALTCHA_REFILL_EXPLAIN' => 'From 1 to 100.',
	'ACP_ALTCHA_INVALID_COMPLEXITY' => 'Choose one of the proposed difficulties.',
	'ACP_ALTCHA_INVALID_LIFETIME' => 'The validity of a calculation must be between 60 and 3600 seconds.',
	'ACP_ALTCHA_INVALID_MINIMUM_DELAY' => 'The minimum time to fill in a form must be between 0 and 60 seconds.',
	'ACP_ALTCHA_INVALID_BURST' => 'The number of attempts in a row must be between 1 and 100.',
	'ACP_ALTCHA_INVALID_REFILL' => 'The number of attempts regained per minute must be between 1 and 100.',
]);
