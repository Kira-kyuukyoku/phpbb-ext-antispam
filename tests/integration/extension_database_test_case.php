<?php

namespace kirakyuukyoku\altcha\tests\integration;

abstract class extension_database_test_case extends \phpbb_database_test_case
{
	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	public static function setUpBeforeClass(): void
	{
		parent::setUpBeforeClass();
		// Not vendor/autoload.php: the development vendor directory has another PHPUnit, which would replace phpBB's.
		spl_autoload_register(static function (string $class) {
			$file = __DIR__ . '/../../vendor/altcha-org/altcha/src/' . str_replace('\\', '/', substr($class, strlen('AltchaOrg\\Altcha\\'))) . '.php';
			if (strpos($class, 'AltchaOrg\\Altcha\\') === 0 && is_file($file))
			{
				require $file;
			}
		});
	}

	protected static function setup_extensions()
	{
		return ['kirakyuukyoku/altcha'];
	}

	public function getDataSet()
	{
		return $this->createXMLDataSet(__DIR__ . '/fixtures/empty.xml');
	}

	protected function setUp(): void
	{
		parent::setUp();
		$this->db = $this->new_dbal();
		$this->db->sql_query('DELETE FROM phpbb_kk_altcha_used');
		$this->db->sql_query('DELETE FROM phpbb_kk_altcha_bucket');
	}
}
