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
	'ALTCHA_LABEL' => 'Je ne suis pas un robot',
	'ALTCHA_HONEYPOT_LABEL' => 'Laissez ce champ vide',
	'ALTCHA_NOSCRIPT' => 'Activez JavaScript dans votre navigateur pour passer la vérification anti-spam.',
	'ALTCHA_FOOTER' => 'Protégé par %s',
	'ALTCHA_LINK_LABEL' => 'ALTCHA (site officiel, s’ouvre dans un nouvel onglet)',
	'ALTCHA_LOADING' => 'Chargement…',
	'ALTCHA_REQUIRED' => 'Veuillez passer la vérification anti-spam.',
	'ALTCHA_VERIFYING' => 'Vérification en cours…',
	'ALTCHA_VERIFIED' => 'Vérifié',
	'ALTCHA_WAIT' => 'Vérification en cours… veuillez patienter.',
	'ALTCHA_WIDGET_ERROR' => 'La vérification a échoué. Réessayez dans une minute.',
	'ALTCHA_WIDGET_EXPIRED' => 'La vérification a expiré. Veuillez réessayer.',
	'ALTCHA_FORM_INVALID' => 'Le formulaire n’a pas pu être vérifié. Veuillez l’envoyer à nouveau.',
	'ALTCHA_FORM_EXPIRED' => 'Le formulaire est resté ouvert trop longtemps. Veuillez l’envoyer à nouveau.',
	'ALTCHA_TOO_FAST' => 'Le formulaire a été envoyé trop vite. Patientez quelques secondes, puis envoyez-le à nouveau.',
	'ALTCHA_THROTTLED' => 'Trop de tentatives depuis votre connexion. Patientez une minute, puis réessayez.',
	'ALTCHA_PROOF_REFUSED' => 'La vérification anti-spam a échoué ou a expiré. Veuillez envoyer le formulaire à nouveau.',
	'ALTCHA_ALREADY_USED' => 'Ce formulaire a déjà été envoyé. Ouvrez-le à nouveau pour en envoyer un autre.',
	'ALTCHA_DISPOSABLE_EMAIL' => 'Les adresses de services d’e-mail jetable ne sont pas acceptées. Utilisez une adresse durable.',
]);
