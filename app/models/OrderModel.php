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
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM order_list WHERE id_client = " . $id)->fetch_all(MYSQLI_ASSOC);
	}

	public function getDetailsByOrderID($id)
	{
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM ordercostumes WHERE idorder = " . $id)->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM order_list WHERE id = " . $id)->fetch_assoc();
	}

	public function insertRecord($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$query = "INSERT INTO order_list (id_client, date, totalcost, status) VALUES ('" . (int)$data['id_client'] . "', '" . $data['date'] . "', '" . (float)$data['totalcost'] . "', '" . (int)$data['status'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}

	public function insertOrderDetail($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$idSizeSql = !empty($data['id_size']) ? (int)$data['id_size'] : 'NULL';
		$query = "INSERT INTO ordercostumes (idorder, idcostume, idsize, datestart, dateend, cost) VALUES ('" . (int)$data['id_order'] . "', '" . (int)$data['id_costume'] . "', {$idSizeSql}, '" . $data['datestart'] . "', '" . $data['dateend'] . "', '" . (float)$data['cost'] . "')";
		$this->DB()->query($query);
		return $this->DB()->insert_id;
	}

	public function checkByParentUserID($id)
	{
		$id = (int)$id;
		$result = $this->DB()->query("SELECT exists(select * from order_list where id_client = " . $id . ") as res")->fetch_assoc();
		return $result['res'];
	}

	public function updateStatus($id_order, $id_status)
	{
		$id_order = (int)$id_order;
		$id_status = (int)$id_status;
		$query = "UPDATE order_list SET status = " . $id_status . " WHERE id = " . $id_order;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$id = (int)$id;
		$query = "DELETE FROM order_list WHERE id = " . $id;
		$this->DB()->query($query);
	}
}
