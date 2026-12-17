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
			$escapedData[$name] = $this->escape((string)$val);
		}
		$data = $escapedData;
		$query = "INSERT INTO sizes (sizename, sizenumberlow, sizenumberhigh) VALUES ('" . $data['sizename'] . "', '" . (int)$data['sizenumberlow'] . "', '" . (int)$data['sizenumberhigh'] . "')";
		$this->DB()->query($query);
	}

	public function getByCostumeID($costumeId)
	{
		$costumeId = (int)$costumeId;
		$sql = "SELECT cs.idsize, cs.quantity, s.sizename, s.sizenumberlow, s.sizenumberhigh
				FROM costume_sizes cs
				INNER JOIN sizes s ON cs.idsize = s.id
				WHERE cs.idcostume = {$costumeId}
				ORDER BY s.sizenumberlow ASC";
		return $this->DB()->query($sql)->fetch_all(MYSQLI_ASSOC);
	}

	public function getAllCostumeSizesMap()
	{
		$sql = "SELECT cs.idcostume, cs.idsize, cs.quantity, s.sizename
				FROM costume_sizes cs
				INNER JOIN sizes s ON cs.idsize = s.id
				ORDER BY s.sizenumberlow ASC";
		$rows = $this->DB()->query($sql)->fetch_all(MYSQLI_ASSOC);
		$map = [];
		foreach ($rows as $row) {
			$map[(int)$row['idcostume']][] = $row;
		}
		return $map;
	}

	public function syncCostumeSizes($costumeId, array $sizeQuantities)
	{
		$costumeId = (int)$costumeId;
		$this->DB()->query("DELETE FROM costume_sizes WHERE idcostume = {$costumeId}");
		foreach ($sizeQuantities as $sizeId => $qty) {
			$sizeId = (int)$sizeId;
			$qty = max(0, (int)$qty);
			if ($sizeId > 0) {
				$this->DB()->query("INSERT INTO costume_sizes (idcostume, idsize, quantity) VALUES ({$costumeId}, {$sizeId}, {$qty})");
			}
		}
	}
}
