<?php

class UserLevelModel extends Model
{
	public function __construct()
	{
		parent::__construct("userlevel");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM userlevel ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM userlevel WHERE id = " . $id)->fetch_assoc();
	}

	public function isUsed($id)
	{
		$id = (int)$id;
		$result = $this->DB()->query("SELECT EXISTS(SELECT 1 FROM user WHERE userlevel = " . $id . ") AS res")->fetch_assoc();
		return (int)$result['res'];
	}

	public function insertRecord($data)
	{
		$levelname = $this->escape((string)$data['levelname']);
		$this->DB()->query("INSERT INTO userlevel (levelname) VALUES ('{$levelname}')");
		return $this->DB()->insert_id;
	}

	public function updateByID($id, $data)
	{
		$id = (int)$id;
		$levelname = $this->escape((string)$data['levelname']);
		$this->DB()->query("UPDATE userlevel SET levelname = '{$levelname}' WHERE id = {$id}");
	}

	public function deleteByID($id)
	{
		$id = (int)$id;
		$this->DB()->query("DELETE FROM userlevel WHERE id = " . $id);
	}
}
