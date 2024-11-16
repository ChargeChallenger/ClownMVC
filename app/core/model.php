<?php

class Model
{

	static $db = null;

	private $_table;

	public function __construct($table_name)
	{
		if (static::$db === null) {
			$db = mysqli_connect(Database::DB_HOST, Database::DB_USER, Database::DB_PASSWORD, Database::DB_NAME);
			mysqli_set_charset($db, "utf8mb4");
			static::$db = $db;
		}

		$this->_table = $table_name;
	}

	public function DB()
	{
		return static::$db;
	}

	public function escape($data)
	{
		return mysqli_real_escape_string(static::$db, $data);
	}
}
