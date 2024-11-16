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
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "INSERT INTO user (name, surname, email, number, userlevel, password, status) VALUES ('" . $data['name'] . "', '" . $data['surname'] . "', '" . $data['email'] . "', '" . $data['number'] . "', '" . $data['userlevel'] . "', '" . $data['password'] . "', '" . $data['status'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}

	public function updateByID($id, $data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "UPDATE user SET name = '" . $data['name'] . "', surname = '" . $data['surname'] . "', email = '" . $data['email'] . "', number = '" . $data['number'] . "', userlevel = '" . $data['userlevel'] . "', password = '" . $data['password'] . "', status = '" . $data['status'] . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function updatePasswordByID($id, $password)
	{
		$query = "UPDATE user SET password = '" . $password . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$query = "DELETE FROM user WHERE id = " . $id;
		$this->DB()->query($query);
	}
}
