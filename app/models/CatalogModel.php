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
}
