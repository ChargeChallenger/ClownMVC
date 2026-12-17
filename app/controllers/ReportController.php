<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/xlsx_exporter.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/ReportModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/ThemeModel.php';

class ReportController extends Controller
{
	private function requireAdmin()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}
		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}
	}

	function admin_index()
	{
		$this->requireAdmin();

		$report = new ReportModel;
		$themeModel = new ThemeModel;

		$minTariff = isset($_GET['min_tariff']) && is_numeric($_GET['min_tariff']) ? (float)$_GET['min_tariff'] : 0;
		$maxTariff = isset($_GET['max_tariff']) && is_numeric($_GET['max_tariff']) ? (float)$_GET['max_tariff'] : 5000;
		$themeId = isset($_GET['themeid']) ? (int)$_GET['themeid'] : 0;

		$data['themes'] = $themeModel->getAll();
		$data['params'] = [
			'min_tariff' => $minTariff,
			'max_tariff' => $maxTariff,
			'themeid' => $themeId
		];

		$data['simpleReport'] = $report->getSimpleActiveCostumes();
		$data['paramReport'] = $report->getParamCostumes($minTariff, $maxTariff, $themeId);
		$data['joinedReport'] = $report->getJoinedOrdersReport();

		$this->view->generate('admin/report/admin_report_view.php', $data);
	}

	function admin_export()
	{
		$this->requireAdmin();

		$report = new ReportModel;
		$type = $_GET['type'] ?? 'orders';

		if ($type === 'simple') {
			$rows = $report->getSimpleActiveCostumes();
			XlsxExporter::download(
				'report_active_costumes.xlsx',
				['ID', 'Название костюма', 'Тариф (₽/сутки)', 'Просмотры'],
				$rows,
				'Активные костюмы'
			);
		} elseif ($type === 'param') {
			$minTariff = isset($_GET['min_tariff']) && is_numeric($_GET['min_tariff']) ? (float)$_GET['min_tariff'] : 0;
			$maxTariff = isset($_GET['max_tariff']) && is_numeric($_GET['max_tariff']) ? (float)$_GET['max_tariff'] : 5000;
			$themeId = isset($_GET['themeid']) ? (int)$_GET['themeid'] : 0;
			$rows = $report->getParamCostumes($minTariff, $maxTariff, $themeId);
			XlsxExporter::download(
				'report_filtered_costumes.xlsx',
				['ID', 'Название костюма', 'Тематика', 'Тариф (₽/сутки)', 'Просмотры'],
				$rows,
				'Подбор костюмов'
			);
		} else {
			$rows = $report->getJoinedOrdersReport();
			XlsxExporter::download(
				'report_orders_summary.xlsx',
				['№ заказа', 'Дата оформления', 'Клиент', 'Email', 'Статус', 'Костюмы в заказе', 'Кол-во позиций', 'Итого (₽)'],
				$rows,
				'Сводный отчёт по заказам'
			);
		}
	}
}
