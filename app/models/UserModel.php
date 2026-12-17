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

	public function searchAdmin($q = '', $userlevel = 0)
	{
		$where = [];
		$q = trim((string)$q);
		if ($q !== '') {
			$escaped = $this->escape($q);
			$where[] = "(name LIKE '%{$escaped}%' OR surname LIKE '%{$escaped}%' OR email LIKE '%{$escaped}%' OR number LIKE '%{$escaped}%')";
		}
		if ((int)$userlevel > 0) {
			$where[] = "userlevel = " . (int)$userlevel;
		}
		$sql = "SELECT * FROM user";
		if (!empty($where)) {
			$sql .= " WHERE " . implode(" AND ", $where);
		}
		$sql .= " ORDER BY id ASC";
		return $this->DB()->query($sql)->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM user WHERE id = " . $id)->fetch_assoc();
	}

	public function getByEMail($email)
	{
		$email = $this->escape((string)$email);
		return $this->DB()->query("SELECT * FROM user WHERE email = '" . $email . "'")->fetch_assoc();
	}

	public function getByPhone($phone)
	{
		$phone = $this->escape((string)$phone);
		return $this->DB()->query("SELECT * FROM user WHERE number = '" . $phone . "'")->fetch_assoc();
	}

	public function insertRecord($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$query = "INSERT INTO user (name, surname, email, number, userlevel, password, status) VALUES ('" . $data['name'] . "', '" . $data['surname'] . "', '" . $data['email'] . "', '" . $data['number'] . "', '" . (int)$data['userlevel'] . "', '" . $data['password'] . "', '" . (int)$data['status'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}

	public function updateByID($id, $data)
	{
		$id = (int)$id;
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$query = "UPDATE user SET name = '" . $data['name'] . "', surname = '" . $data['surname'] . "', email = '" . $data['email'] . "', number = '" . $data['number'] . "', userlevel = '" . (int)$data['userlevel'] . "', password = '" . $data['password'] . "', status = '" . (int)$data['status'] . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function updatePasswordByID($id, $password)
	{
		$id = (int)$id;
		$password = $this->escape((string)$password);
		$query = "UPDATE user SET password = '" . $password . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$id = (int)$id;
		$query = "DELETE FROM user WHERE id = " . $id;
		$this->DB()->query($query);
	}
}
