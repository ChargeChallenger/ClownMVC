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

	public function getByPhone($phone)
	{
		return $this->DB()->query("SELECT * FROM user WHERE number = '" . $phone . "'")->fetch_assoc();
	}

	public function insertRecord($data)
	{
		$query = "INSERT INTO user (name, surname, email, number, userlevel, password, status) VALUES ('" . $data['name'] . "', '" . $data['surname'] . "', '" . $data['email'] . "', '" . $data['number'] . "', '" . $data['userlevel'] . "', '" . $data['password'] . "', '" . $data['status'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}
}
