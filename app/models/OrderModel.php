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

	public function getAllNewest()
	{
		return $this->DB()->query("SELECT * FROM order_list ORDER BY date DESC")->fetch_all(MYSQLI_ASSOC);
	}

	public function getAllByUserID($id)
	{
		return $this->DB()->query("SELECT * FROM order_list WHERE id_client = " . $id)->fetch_all(MYSQLI_ASSOC);
	}

	public function getDetailsByOrderID($id)
	{
		return $this->DB()->query("SELECT * FROM ordercostumes WHERE idorder = " . $id)->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		return $this->DB()->query("SELECT * FROM order_list WHERE id = " . $id)->fetch_assoc();
	}

	public function insertRecord($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "INSERT INTO order_list (id_client, date, totalcost, status) VALUES ('" . $data['id_client'] . "', '" . $data['date'] . "', '" . $data['totalcost'] . "', '" . $data['status'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}

	public function insertOrderDetail($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "INSERT INTO ordercostumes (idorder, idcostume, datestart, dateend, cost) VALUES ('" . $data['id_order'] . "', '" . $data['id_costume'] . "', '" . $data['datestart'] . "', '" . $data['dateend'] . "', '" . $data['cost'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}

	public function checkByParentUserID($id)
	{
		$result = $this->DB()->query("SELECT exists(select * from order_list where id_client =" . $id . ") as res")->fetch_assoc();
		return $result['res'];
	}

	public function updateStatus($id_order, $id_status)
	{
		$query = "UPDATE order_list SET status = '" . $id_status . "' WHERE id = " . $id_order;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$query = "DELETE FROM order_list WHERE id = " . $id;
		$this->DB()->query($query);
	}
}
