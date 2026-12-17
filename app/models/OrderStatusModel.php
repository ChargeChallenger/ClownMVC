<?php

class OrderStatusModel extends Model
{
	public function __construct()
	{
		parent::__construct("order_status");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM order_status ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM order_status WHERE id = " . $id)->fetch_assoc();
	}

	public function isUsed($id)
	{
		$id = (int)$id;
		$result = $this->DB()->query("SELECT EXISTS(SELECT 1 FROM order_list WHERE status = " . $id . ") AS res")->fetch_assoc();
		return (int)$result['res'];
	}

	public function insertRecord($data)
	{
		$name = $this->escape((string)$data['name']);
		$displayname = $this->escape((string)$data['displayname']);
		$badgeclass = $this->escape((string)$data['badgeclass']);
		$color = $this->escape((string)$data['color']);
		$status = (int)$data['status'];
		$query = "INSERT INTO order_status (name, displayname, badgeclass, color, status) VALUES ('{$name}', '{$displayname}', '{$badgeclass}', '{$color}', {$status})";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}

	public function updateByID($id, $data)
	{
		$id = (int)$id;
		$name = $this->escape((string)$data['name']);
		$displayname = $this->escape((string)$data['displayname']);
		$badgeclass = $this->escape((string)$data['badgeclass']);
		$color = $this->escape((string)$data['color']);
		$status = (int)$data['status'];
		$query = "UPDATE order_status SET name = '{$name}', displayname = '{$displayname}', badgeclass = '{$badgeclass}', color = '{$color}', status = {$status} WHERE id = {$id}";
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$id = (int)$id;
		$this->DB()->query("DELETE FROM order_status WHERE id = " . $id);
	}
}
