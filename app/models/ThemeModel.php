<?php

class ThemeModel extends Model
{
	public function __construct()
	{
		parent::__construct("themes");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM themes")->fetch_all(MYSQLI_ASSOC);
	}

	public function getAllActive()
	{
		return $this->DB()->query("SELECT * FROM themes where status = 1")->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM themes WHERE id = " . $id)->fetch_assoc();
	}

	public function updateByID($id, $data)
	{
		$id = (int)$id;
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$query = "UPDATE themes SET name = '" . $data['name'] . "', status = '" . (int)$data['status'] . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$id = (int)$id;
		$query = "DELETE FROM themes WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function insertRecord($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "INSERT INTO themes (name, status) VALUES ('" . $data['name'] . "', '" . $data['status'] . "')";
		$this->DB()->query($query);
	}
}
