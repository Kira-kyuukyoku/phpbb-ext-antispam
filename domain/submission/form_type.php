<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\submission;

/** The values are stored. */
enum form_type: string
{
	case Registration = 'registration';
	case Login = 'login';
	case Post = 'post';
	case Report = 'report';
}
