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
}
