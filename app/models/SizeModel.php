<?php

class SizeModel extends Model
{
	public function __construct()
	{
		parent::__construct("sizes");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM sizes")->fetch_all(MYSQLI_ASSOC);
	}

	public function getByID($id)
	{
		$id = (int)$id;
		return $this->DB()->query("SELECT * FROM sizes WHERE id = " . $id)->fetch_assoc();
	}

	public function updateByID($id, $data)
	{
		$id = (int)$id;
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$query = "UPDATE sizes SET sizename = '" . $data['sizename'] . "', sizenumberlow = '" . (int)$data['sizenumberlow'] . "', sizenumberhigh = '" . (int)$data['sizenumberhigh'] . "' WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function deleteByID($id)
	{
		$id = (int)$id;
		$query = "DELETE FROM sizes WHERE id = " . $id;
		$this->DB()->query($query);
	}

	public function insertRecord($data)
	{
		$escapedData = [];
		foreach ($data as $name => $val) {
			$escapedData[$name] = $this->escape($val);
		}
		$data = $escapedData;
		$query = "INSERT INTO sizes (sizename, sizenumberlow, sizenumberhigh) VALUES ('" . $data['sizename'] . "', '" . $data['sizenumberlow'] . "', '" . $data['sizenumberhigh'] . "')";
		$this->DB()->query($query);
	}
}
