<?php

class CategoryModel extends Model
{
	public function __construct()
	{
		parent::__construct("categories");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM categories")->fetch_all(MYSQLI_ASSOC);
	}

	public function getAllActive()
	{
		return $this->DB()->query("SELECT * FROM categories where status = 1")->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		return $this->DB()->query("SELECT * FROM categories WHERE id = " . $id)->fetch_assoc();
	}

	public function updateByID($id, $data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "UPDATE categories SET categoryname = '" . $data['name'] . "', status = '" . $data['status'] . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$query = "DELETE FROM categories WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function insertRecord($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "INSERT INTO categories (categoryname, status) VALUES ('" . $data['name'] . "', '" . $data['status'] . "')";
		$this->DB()->query($query);
	}
}
