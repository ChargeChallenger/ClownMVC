<?php

class CatalogModel extends Model
{
	public function __construct()
	{
		parent::__construct("costumeitems");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM costumeitems")->fetch_all(MYSQLI_ASSOC);
	}

	public function getAllActive()
	{
		return $this->DB()->query("SELECT * FROM costumeitems where status = 1")->fetch_all(MYSQLI_ASSOC);
	}

	public function getAllByParameters($parameters)
	{
		return $this->DB()->query("SELECT * FROM costumeitems WHERE " . $parameters)->fetch_all(MYSQLI_ASSOC);
	}

	public function getAllActiveByParameters($parameters)
	{
		return $this->DB()->query("SELECT * FROM costumeitems WHERE status = 1 AND " . $parameters)->fetch_all(MYSQLI_ASSOC);
	}

	public function getRecent($amount)
	{
		return $this->DB()->query("SELECT * FROM costumeitems ORDER BY id DESC LIMIT " . $amount)->fetch_all(MYSQLI_ASSOC);
	}

	public function getPopular($amount)
	{
		return $this->DB()->query("SELECT * FROM costumeitems ORDER BY views DESC LIMIT " . $amount)->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		return $this->DB()->query("SELECT * FROM costumeitems WHERE id = " . $id)->fetch_assoc();
	}

	public function isActive($id)
	{
		$data = $this->DB()->query("SELECT status FROM costumeitems WHERE id = " . $id)->fetch_assoc();
		if (!is_null($data) and $data['status'] == 1) {
			return true;
		} else
			return false;
	}

	public function checkByParentCategoryID($id)
	{
		$result = $this->DB()->query("SELECT exists(select * from costumeitems where categoryid =" . $id . ") as res")->fetch_assoc();
		return $result['res'];
	}

	public function checkByParentThemeID($id)
	{
		$result = $this->DB()->query("SELECT exists(select * from costumeitems where themeid =" . $id . ") as res")->fetch_assoc();
		return $result['res'];
	}

	public function updateByID($id, $data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "UPDATE costumeitems SET name = '" . $data['name'] . "', description = '" . $data['description'] . "', imgpath = '" . $data['imgpath'] . "', status = '" . $data['status'] . "', tariff = '" . $data['tariff'] . "', categoryid = '" . $data['categoryid'] . "', themeid = '" . $data['themeid'] . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function updateViewsByID($id)
	{
		$query = "UPDATE costumeitems SET views = views + 1 WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$query = "DELETE FROM costumeitems WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function insertRecord($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "INSERT INTO costumeitems (name, description, imgpath, status, tariff, categoryid, themeid) VALUES ('" . $data['name'] . "', '" . $data['desc'] . "', '" . $data['imgpath'] . "', '" . $data['status'] . "', '" . $data['tariff'] . "' ,'" . $data['categoryid'] . "', '" . $data['themeid'] . "')";
		$this->DB()->query($query);
	}
}
