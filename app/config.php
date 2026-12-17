<?php

class Database
{
	public static function host()
	{
		return getenv('DB_HOST') ?: 'db';
	}

	public static function name()
	{
		return getenv('DB_NAME') ?: 'clownmvc';
	}

	public static function user()
	{
		return getenv('DB_USER') ?: 'clown_user';
	}

	public static function password()
	{
		return getenv('DB_PASSWORD') ?: 'clown_pass';
	}
}
