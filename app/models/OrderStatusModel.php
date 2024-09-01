<?
class OrderStatusModel extends Model
{
	public function __construct()
	{
		parent::__construct("order_status");
	}

	public function getAll()
	{
		return $this->DB()->query("SELECT * FROM order_status")->fetch_all(MYSQLI_ASSOC);
	}
}
