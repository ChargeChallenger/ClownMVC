<?php

class OrderModel extends Model
{
	public function __construct()
	{
		parent::__construct('order_list');
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM order_list")->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		return $this->DB()->query("SELECT * FROM order_list WHERE id = " . $id)->fetch_assoc();
	}

	public function insertRecord($data)
	{
		$query = "INSERT INTO order_list (id_client, date, totalcost, status) VALUES ('" . $data['id_client'] . "', '" . $data['date'] . "', '" . $data['totalcost'] . "', '" . $data['status'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}
}
