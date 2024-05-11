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

	public function getByID($id)
	{
		return $this->DB()->query("SELECT * FROM user WHERE id = " . $id)->fetch_assoc();
	}

	public function getByEMail($email)
	{
		return $this->DB()->query("SELECT * FROM user WHERE email = '" . $email . "'")->fetch_assoc();
	}

	public function create($data)
	{
		return 0;
	}
}
