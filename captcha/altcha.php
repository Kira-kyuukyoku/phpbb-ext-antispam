<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\captcha;

use kirakyuukyoku\antispam\application\guard_submission;
use kirakyuukyoku\antispam\application\record_activity;
use kirakyuukyoku\antispam\application\settings_store;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\form_token;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\domain\submission\honeypot_check;
use kirakyuukyoku\antispam\domain\submission\submission;
use kirakyuukyoku\antispam\domain\submission\verdict;
use kirakyuukyoku\antispam\domain\throttle\client_address;
use phpbb\captcha\plugins\captcha_abstract;
use phpbb\language\language;
use phpbb\request\request_interface;
use phpbb\template\template;
use phpbb\user;

class altcha extends captcha_abstract
{
	private const string EXTENSION = 'kirakyuukyoku/antispam';
	private const string PAYLOAD_FIELD = 'altcha_payload';
	private const string TOKEN_FIELD = 'altcha_token';

	/** Widget text => language key. */
	private const array WIDGET_STRINGS = [
		'ariaLinkLabel' => 'ALTCHA_LINK_LABEL',
		'error' => 'ALTCHA_WIDGET_ERROR',
		'expired' => 'ALTCHA_WIDGET_EXPIRED',
		'label' => 'ALTCHA_LABEL',
		'loading' => 'ALTCHA_LOADING',
		'verificationRequired' => 'ALTCHA_REQUIRED',
		'verified' => 'ALTCHA_VERIFIED',
		'verifying' => 'ALTCHA_VERIFYING',
		'waitAlert' => 'ALTCHA_WAIT',
	];

	public function __construct(
		private readonly guard_submission $guard_submission,
		private readonly settings_store $settings_store,
		private readonly request_interface $request,
		private readonly user $user,
		private readonly template $template,
		private readonly language $language,
		private readonly challenge_response $challenge_response,
		private readonly settings_page $settings_page,
		private readonly record_activity $record_activity,
		private readonly string $root_path,
		private readonly string $php_ext,
	)
	{
	}

	public function is_available(): bool
	{
		// The administration lists the captchas by name, before calling init().
		$this->language->add_lang('common', self::EXTENSION);

		return true;
	}

	public function get_name(): string
	{
		return 'CAPTCHA_ALTCHA';
	}

	public function has_config(): bool
	{
		return true;
	}

	/**
	 * @param int $type
	 * @return void
	 */
	public function init($type)
	{
		$this->language->add_lang('common', self::EXTENSION);
		parent::init($type);
	}

	/** @return string|false the reason for the refusal, or false when the visitor may go on: phpBB's convention */
	public function validate()
	{
		if (!parent::validate())
		{
			return false;
		}

		$verdict = $this->guard_submission->execute($this->submission());
		if (!$verdict->is_accepted())
		{
			return $this->language->lang(self::explanation($verdict));
		}

		// Carried by the hidden fields, so that a form returned for another error is not challenged again.
		$this->solved = 1;
		$this->confirm_code = $this->code;

		return false;
	}

	/** @return string|false */
	public function get_template()
	{
		if ($this->is_solved())
		{
			return false;
		}

		$this->record_activity->execute($this->form(), activity::FormShown);
		$key = $this->settings_store->load()->key;
		$this->template->assign_vars([
			'ALTCHA_HONEYPOT' => honeypot_check::field_name($key),
			'ALTCHA_LANGUAGE' => strtolower($this->language->lang('USER_LANG')),
			'ALTCHA_STRINGS' => $this->widget_strings(),
			'ALTCHA_TOKEN' => form_token::issue($key, $this->user->session_id, time()),
			'CONFIRM_ID' => $this->confirm_id,
			'S_CONFIRM_CODE' => true,
			'S_TYPE' => $this->type,
			'U_ALTCHA_CHALLENGE' => $this->challenge_url(),
		]);

		return '@kirakyuukyoku_antispam/captcha_altcha.html';
	}

	/** @param string $id */
	public function get_demo_template($id): string
	{
		return '@kirakyuukyoku_antispam/captcha_altcha_demo.html';
	}

	/**
	 * @param string $id
	 * @param \acp_captcha $module
	 */
	public function acp_page($id, $module): void
	{
		$this->settings_page->display($module);
	}

	/** There is no image to generate. */
	public function get_generator_class()
	{
		throw new \LogicException('ALTCHA does not generate images.');
	}

	/**
	 * Called by ucp.php?mode=confirm, where phpBB's captchas send their image: ALTCHA sends its challenge.
	 *
	 * @return void
	 */
	public function execute()
	{
		$this->challenge_response->create($this->form())->send();
	}

	/**
	 * There is no image to generate.
	 *
	 * @return void
	 */
	public function execute_demo()
	{
	}

	/** Not a route: app.php is closed while the board is disabled, and administrators must still log in. */
	private function challenge_url(): string
	{
		$parameters = 'mode=confirm&amp;confirm_id=' . $this->confirm_id . '&amp;type=' . $this->type;

		return append_sid($this->root_path . 'ucp.' . $this->php_ext, $parameters);
	}

	private function submission(): submission
	{
		return new submission(
			$this->form(),
			client_address::from_string($this->user->ip),
			$this->posted(honeypot_check::field_name($this->settings_store->load()->key)),
			$this->posted(self::TOKEN_FIELD),
			$this->user->session_id,
			$this->posted(self::PAYLOAD_FIELD),
			time(),
		);
	}

	private function form(): form_type
	{
		return match ($this->type)
		{
			CONFIRM_LOGIN => form_type::Login,
			CONFIRM_POST => form_type::Post,
			CONFIRM_REPORT => form_type::Report,
			default => form_type::Registration,
		};
	}

	private function posted(string $field): string
	{
		return $this->request->variable($field, '', true, request_interface::POST);
	}

	private function widget_strings(): string
	{
		$strings = array_map($this->language->lang(...), self::WIDGET_STRINGS);
		$link = sprintf('<a href="https://altcha.org/" target="_blank" rel="noopener" aria-label="%s">ALTCHA</a>', $strings['ariaLinkLabel']);
		$strings['footer'] = $this->language->lang('ALTCHA_FOOTER', $link);

		return json_encode($strings, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
	}

	/** The trap is not named: the message must not help whoever fell into it. */
	private static function explanation(verdict $verdict): string
	{
		return match ($verdict)
		{
			verdict::TokenExpired => 'ALTCHA_FORM_EXPIRED',
			verdict::TooFast => 'ALTCHA_TOO_FAST',
			verdict::Throttled => 'ALTCHA_THROTTLED',
			verdict::ProofMissing, verdict::ProofRefused => 'ALTCHA_PROOF_REFUSED',
			default => 'ALTCHA_FORM_INVALID',
		};
	}
}
