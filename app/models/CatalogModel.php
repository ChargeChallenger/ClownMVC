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

	public function searchAdmin($q = '', $categoryid = 0, $themeid = 0)
	{
		$where = [];
		$q = trim((string)$q);
		if ($q !== '') {
			$escaped = $this->escape($q);
			$where[] = "(name LIKE '%{$escaped}%' OR description LIKE '%{$escaped}%')";
		}
		if ((int)$categoryid > 0) {
			$where[] = "categoryid = " . (int)$categoryid;
		}
		if ((int)$themeid > 0) {
			$where[] = "themeid = " . (int)$themeid;
		}
		$sql = "SELECT * FROM costumeitems";
		if (!empty($where)) {
			$sql .= " WHERE " . implode(" AND ", $where);
		}
		$sql .= " ORDER BY id ASC";
		return $this->DB()->query($sql)->fetch_all(MYSQLI_ASSOC);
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
		$amount = (int)$amount;
		return $this->DB()->query("SELECT * FROM costumeitems ORDER BY id DESC LIMIT " . $amount)->fetch_all(MYSQLI_ASSOC);
	}

	public function getPopular($amount)
	{
		$amount = (int)$amount;
		return $this->DB()->query("SELECT * FROM costumeitems ORDER BY views DESC LIMIT " . $amount)->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM costumeitems WHERE id = " . $id)->fetch_assoc();
	}

	public function isActive($id)
	{
		$id = (int)$id;
		$data = $this->DB()->query("SELECT status FROM costumeitems WHERE id = " . $id)->fetch_assoc();
		if (!is_null($data) and $data['status'] == 1) {
			return true;
		} else
			return false;
	}

	public function checkByParentCategoryID($id)
	{
		$id = (int)$id;
		$result = $this->DB()->query("SELECT exists(select * from costumeitems where categoryid = " . $id . ") as res")->fetch_assoc();
		return $result['res'];
	}

	public function checkByParentThemeID($id)
	{
		$id = (int)$id;
		$result = $this->DB()->query("SELECT exists(select * from costumeitems where themeid = " . $id . ") as res")->fetch_assoc();
		return $result['res'];
	}

	public function updateByID($id, $data)
	{
		$id = (int)$id;
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$desc = $data['description'] ?? $data['desc'] ?? '';
		$query = "UPDATE costumeitems SET name = '" . $data['name'] . "', description = '" . $desc . "', imgpath = '" . $data['imgpath'] . "', status = '" . (int)$data['status'] . "', tariff = '" . (float)$data['tariff'] . "', categoryid = '" . (int)$data['categoryid'] . "', themeid = '" . (int)$data['themeid'] . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function updateViewsByID($id)
	{
		$id = (int)$id;
		$query = "UPDATE costumeitems SET views = views + 1 WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$id = (int)$id;
		$query = "DELETE FROM costumeitems WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function insertRecord($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$desc = $data['description'] ?? $data['desc'] ?? '';
		$query = "INSERT INTO costumeitems (name, description, imgpath, status, tariff, categoryid, themeid) VALUES ('" . $data['name'] . "', '" . $desc . "', '" . $data['imgpath'] . "', '" . (int)$data['status'] . "', '" . (float)$data['tariff'] . "' ,'" . (int)$data['categoryid'] . "', '" . (int)$data['themeid'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}
}
