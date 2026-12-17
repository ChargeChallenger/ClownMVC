<?php

class ReportModel extends Model
{
	public function __construct()
	{
		parent::__construct("order_list");
	}

	/**
	 * Запрос 1 (Простой): активные костюмы, отсортированные по популярности и тарифу.
	 */
	public function getSimpleActiveCostumes()
	{
		$sql = "SELECT id, name, tariff, views
				FROM costumeitems
				WHERE status = 1
				ORDER BY views DESC, tariff ASC";
		return $this->DB()->query($sql)->fetch_all(MYSQLI_ASSOC);
	}

	/**
	 * Запрос 2 (С параметрами): подбор костюмов по диапазону тарифа и тематике.
	 */
	public function getParamCostumes($minTariff = 0, $maxTariff = 100000, $themeId = 0)
	{
		$minTariff = (float)$minTariff;
		$maxTariff = (float)$maxTariff;
		$themeId = (int)$themeId;

		$where = "c.tariff >= {$minTariff} AND c.tariff <= {$maxTariff}";
		if ($themeId > 0) {
			$where .= " AND c.themeid = {$themeId}";
		}

		$sql = "SELECT c.id, c.name, t.name AS theme_name, c.tariff, c.views
				FROM costumeitems c
				INNER JOIN themes t ON c.themeid = t.id
				WHERE {$where}
				ORDER BY c.tariff ASC";
		return $this->DB()->query($sql)->fetch_all(MYSQLI_ASSOC);
	}

	/**
	 * Запрос 3 (Многотабличный JOIN): сводный отчёт по заказам (5 таблиц).
	 */
	public function getJoinedOrdersReport()
	{
		$sql = "SELECT o.id AS order_id,
					   DATE_FORMAT(o.date, '%d.%m.%Y %H:%i') AS order_date,
					   CONCAT(u.name, ' ', u.surname) AS client_name,
					   u.email AS client_email,
					   os.displayname AS status_name,
					   COALESCE(GROUP_CONCAT(ci.name SEPARATOR ', '), '—') AS costumes_list,
					   COUNT(oc.id) AS items_count,
					   o.totalcost
				FROM order_list o
				INNER JOIN user u ON o.id_client = u.id
				INNER JOIN order_status os ON o.status = os.id
				LEFT JOIN ordercostumes oc ON oc.idorder = o.id
				LEFT JOIN costumeitems ci ON oc.idcostume = ci.id
				GROUP BY o.id, o.date, u.name, u.surname, u.email, os.displayname, o.totalcost
				ORDER BY o.date DESC";
		return $this->DB()->query($sql)->fetch_all(MYSQLI_ASSOC);
	}
}
