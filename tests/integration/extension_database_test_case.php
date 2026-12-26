<?php

namespace kirakyuukyoku\altcha\tests\integration;

abstract class extension_database_test_case extends \phpbb_database_test_case
{
	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	public static function setUpBeforeClass(): void
	{
		parent::setUpBeforeClass();
		require_once __DIR__ . '/../../vendor/autoload.php';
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
