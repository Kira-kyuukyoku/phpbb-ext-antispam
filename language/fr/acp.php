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
	'ACP_ALTCHA_EXPLAIN' => 'Le navigateur du visiteur résout un petit calcul en arrière-plan. Pas d’énigme, pas de cookie, et aucune donnée envoyée à un tiers.',
	'ACP_ALTCHA_INSECURE' => 'Cette page n’a pas été chargée en HTTPS. Les navigateurs n’autorisent le calcul qu’en HTTPS (ou sur localhost) : les visiteurs en simple HTTP ne pourront pas s’inscrire.',
	'ACP_ALTCHA_PROXY' => 'Votre forum semble être derrière un proxy : PHP voit l’adresse %1$s, alors que le proxy annonce %2$s. Tous les visiteurs partagent alors la même limite, et un seul robot peut bloquer l’inscription pour tout le monde. Demandez à votre hébergeur de transmettre l’adresse du visiteur à PHP.',
	'ACP_ALTCHA_ACTIVITY' => 'Activité',
	'ACP_ALTCHA_ACTIVITY_EXPLAIN' => 'Comptée par jour et par formulaire, sans adresse IP, ni nom, ni adresse e-mail, et effacée après 90 jours. Une même tentative peut apparaître sur plusieurs lignes.',
	'ACP_ALTCHA_ACTIVITY_UNAVAILABLE' => 'L’activité n’est pas encore comptée : les fichiers de l’extension ont été mis à jour, mais pas ses tables. Désactivez l’extension, puis réactivez-la.',
	'ACP_ALTCHA_CLEAR_ACTIVITY' => 'Remettre les compteurs à zéro',
	'ACP_ALTCHA_CLEAR_ACTIVITY_CONFIRM' => 'Effacer toute l’activité, pour tous les formulaires et tous les jours ? Les réglages sont gardés.',
	'ACP_ALTCHA_ACTIVITY_CLEARED' => 'Les compteurs ont été remis à zéro.',
	'ACP_ALTCHA_ACTIVITY_TODAY' => 'Aujourd’hui',
	'ACP_ALTCHA_ACTIVITY_WEEK' => '7 jours',
	'ACP_ALTCHA_ACTIVITY_MONTH' => '30 jours',
	'ACP_ALTCHA_ACTIVITY_FORM_SHOWN' => 'Formulaire affiché',
	'ACP_ALTCHA_ACTIVITY_CHALLENGE_ISSUED' => 'Calcul demandé : le visiteur commence à remplir le formulaire',
	'ACP_ALTCHA_ACTIVITY_ACCEPTED' => 'Contrôle réussi',
	'ACP_ALTCHA_ACTIVITY_ACCOUNT_CREATED' => 'Compte créé',
	'ACP_ALTCHA_ACTIVITY_PROOF_MISSING' => 'Refusé : aucun calcul envoyé',
	'ACP_ALTCHA_ACTIVITY_PROOF_REFUSED' => 'Refusé : calcul faux, expiré ou déjà utilisé',
	'ACP_ALTCHA_ACTIVITY_FORM_INVALID' => 'Refusé : formulaire falsifié ou ouvert trop longtemps',
	'ACP_ALTCHA_ACTIVITY_HONEYPOT_FILLED' => 'Refusé : champ piège rempli',
	'ACP_ALTCHA_ACTIVITY_TOO_FAST' => 'Refusé : rempli trop vite',
	'ACP_ALTCHA_ACTIVITY_DISPOSABLE_EMAIL' => 'Refusé : adresse e-mail jetable',
	'ACP_ALTCHA_ACTIVITY_THROTTLED' => 'Refusé : trop de tentatives',
	'ACP_ALTCHA_FORM_REGISTRATION' => 'Inscription',
	'ACP_ALTCHA_FORM_LOGIN' => 'Connexion',
	'ACP_ALTCHA_FORM_POST' => 'Messages d’invités',
	'ACP_ALTCHA_FORM_REPORT' => 'Signalements',
	'ACP_ALTCHA_CHALLENGE' => 'Calcul',
	'ACP_ALTCHA_COMPLEXITY' => 'Difficulté',
	'ACP_ALTCHA_COMPLEXITY_EXPLAIN' => 'Plus elle est élevée, plus chaque tentative coûte cher à un spammeur, et plus les visiteurs attendent, surtout sur téléphone.',
	'ACP_ALTCHA_COMPLEXITY_LOW' => 'Faible',
	'ACP_ALTCHA_COMPLEXITY_MEDIUM' => 'Moyenne',
	'ACP_ALTCHA_COMPLEXITY_HIGH' => 'Élevée',
	'ACP_ALTCHA_LIFETIME' => 'Validité d’un calcul',
	'ACP_ALTCHA_LIFETIME_EXPLAIN' => 'De 60 à 3600 secondes. Chaque calcul ne sert qu’une fois.',
	'ACP_ALTCHA_FORMS' => 'Formulaires',
	'ACP_ALTCHA_MINIMUM_DELAY' => 'Temps minimum pour remplir un formulaire',
	'ACP_ALTCHA_MINIMUM_DELAY_EXPLAIN' => 'De 0 à 60 secondes ; 0 désactive cette protection. Elle ne s’applique qu’à l’inscription.',
	'ACP_ALTCHA_BLOCK_DISPOSABLE' => 'Refuser les adresses e-mail jetables',
	'ACP_ALTCHA_BLOCK_DISPOSABLE_EXPLAIN' => 'S’applique à l’inscription et au changement d’adresse dans le profil. La liste des domaines est livrée avec l’extension.',
	'ACP_ALTCHA_LIMIT' => 'Limite par adresse IP',
	'ACP_ALTCHA_BURST' => 'Tentatives d’affilée',
	'ACP_ALTCHA_BURST_EXPLAIN' => 'De 1 à 100. Les adresses sont conservées sous forme d’empreinte, jamais en clair.',
	'ACP_ALTCHA_REFILL' => 'Tentatives regagnées par minute',
	'ACP_ALTCHA_REFILL_EXPLAIN' => 'De 1 à 100.',
	'ACP_ALTCHA_INVALID_COMPLEXITY' => 'Choisissez l’une des difficultés proposées.',
	'ACP_ALTCHA_INVALID_LIFETIME' => 'La validité d’un calcul doit être comprise entre 60 et 3600 secondes.',
	'ACP_ALTCHA_INVALID_MINIMUM_DELAY' => 'Le temps minimum pour remplir un formulaire doit être compris entre 0 et 60 secondes.',
	'ACP_ALTCHA_INVALID_BURST' => 'Le nombre de tentatives d’affilée doit être compris entre 1 et 100.',
	'ACP_ALTCHA_INVALID_REFILL' => 'Le nombre de tentatives regagnées par minute doit être compris entre 1 et 100.',
]);
