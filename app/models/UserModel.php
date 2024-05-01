<?php

class UserModel extends Model
{
	public function __construct()
	{
		parent::__construct("user");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM user")->fetch_all(MYSQLI_ASSOC);
	}

	public function checkAccessLevel($requiredLevel)
	{
		//need to make session
	}
}
