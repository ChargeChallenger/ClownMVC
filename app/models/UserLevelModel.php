<?php

class UserLevelModel extends Model
{
	public function __construct()
	{
		parent::__construct("userlevel");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM userlevel")->fetch_all(MYSQLI_ASSOC);
	}
}
