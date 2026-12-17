<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CatalogModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/UserModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/OrderModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/OrderStatusModel.php';

class OrderController extends Controller
{
	function index()
	{
		if (!empty($_SESSION['cart'])) {
			$this->view->generate('public/order/order_view.php');
		} else {
			Route::redirect('cart');
		}
	}

	function finalize()
	{
		$user = new UserModel;

		if (Auth::check()) {
			$userData = $user->getByID($_SESSION['userid']);
		} else {
			if ($user->getByEMail($_POST['clientEmail'])) {
				$_SESSION['alreadyRegistered'] = 'true';
				Route::redirect('user/login');
			} else {
				$userData['name'] = strip_tags($_POST['clientName']);
				$userData['surname'] = strip_tags($_POST['clientSurname']);
				$userData['email'] = strip_tags($_POST['clientEmail']);
				$userData['number'] = strip_tags($_POST['clientPhone']);
				$userData['userlevel'] = 3;
				$userData['password'] = md5(strip_tags($userData['name']));
				$userData['status'] = 1;
				$userData['id'] = $user->insertRecord($userData);
			}
		}

		$timestamp1 = strtotime($_POST['dateStart']);
		$timestamp2 = strtotime($_POST['dateEnd']);
		$difference = abs($timestamp2 - $timestamp1);
		$daysDifference = max(1, (int)floor($difference / (60 * 60 * 24)));

		$catalog = new CatalogModel;

		$totalsum = 0;
		$costumesInCart = array();
		foreach ($_SESSION['cart'] as $cartitem) {
			$cartitem['datestart'] = strip_tags($_POST['dateStart']);
			$cartitem['dateend'] = strip_tags($_POST['dateEnd']);

			$costumeInfo = $catalog->getById($cartitem['id']);

			array_push($costumesInCart, [
				'cartInfo' => $cartitem,
				'costumeInfo' => $costumeInfo
			]);

			$totalsum += $costumeInfo['tariff'] * $daysDifference;
		}

		$order = new OrderModel;
		$orderId = $order->insertRecord(
			[
				'id_client' => $userData['id'],
				'date' => date('Y-m-d H:i:s'),
				'totalcost' => $totalsum,
				'status' => 1
			]
		);

		foreach ($costumesInCart as $costumeItem) {
			$order->insertOrderDetail([
				'id_order' => $orderId,
				'id_costume' => $costumeItem['cartInfo']['id'],
				'id_size' => !empty($costumeItem['cartInfo']['size']) ? (int)$costumeItem['cartInfo']['size'] : null,
				'datestart' => $costumeItem['cartInfo']['datestart'],
				'dateend' => $costumeItem['cartInfo']['dateend'],
				'cost' => $costumeItem['costumeInfo']['tariff'] * $daysDifference
			]);
		}

		if (!Auth::check()) {
			Auth::authorize($userData);
			$_SESSION['change_your_pass_notification'] = 'true';
		}

		Route::redirect('cart/clearfromserver');
	}

	function admin_index()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$order = new OrderModel;
		$user = new UserModel;
		$orderstatus = new OrderStatusModel;
		$data['orderstatus'] = $orderstatus->getAll();
		$allOrders = $order->getAllNewest();

		$q = trim(strip_tags($_GET['q'] ?? ''));
		$statusFilter = (int)($_GET['status'] ?? 0);
		$filteredOrders = [];

		foreach ($allOrders as $orderItem) {
			$userData = $user->getByID($orderItem['id_client']);
			if (!is_null($userData)) {
				$orderItem['fullusername'] = $userData['name'] . ' ' . $userData['surname'];
			} else {
				$orderItem['fullusername'] = 'Не найден';
			}

			$orderItem['statusName'] = 'Не задан';
			$orderItem['badgeClass'] = '';

			foreach ($data['orderstatus'] as $statusItem) {
				if ($statusItem['id'] == $orderItem['status']) {
					$orderItem['statusName'] = $statusItem['displayname'];
					$orderItem['badgeClass'] = $statusItem['badgeclass'];
				}
			}

			if ($statusFilter > 0 && (int)$orderItem['status'] !== $statusFilter) {
				continue;
			}
			if ($q !== '') {
				$qLower = mb_strtolower($q);
				$matchId = (string)$orderItem['id'] === $q;
				$matchName = mb_strpos(mb_strtolower($orderItem['fullusername']), $qLower) !== false;
				if (!$matchId && !$matchName) {
					continue;
				}
			}

			$filteredOrders[] = $orderItem;
		}

		$data['orders'] = $filteredOrders;
		$data['filter'] = ['q' => $q, 'status' => $statusFilter];

		$this->view->generate('admin/order/admin_order_view.php', $data);
	}

	function admin_detail()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		if (isset($_GET['id'])) {
			$order = new OrderModel;
			$catalog = new CatalogModel;
			$data['order'] = $order->getByID($_GET['id']);
			if (is_null($data['order'])) {
				Route::redirect('admin/order');
			}
			$dateTime = new DateTime($data['order']['date']);
			$data['order']['date'] = $dateTime->format('d.m.Y');
			$detail = $order->getDetailsByOrderID($_GET['id']);
			$data['detail'] = [];
			foreach ($detail as $detailItem) {

				$dateStartString = $detailItem['datestart'];
				$dateTime = new DateTime($dateStartString);
				$detailItem['datestart'] = $dateTime->format('d.m.Y');

				$dateEndString = $detailItem['dateend'];
				$dateTime = new DateTime($dateEndString);
				$detailItem['dateend'] = $dateTime->format('d.m.Y');

				$data['detail'][] = [
					'orderinfo' => $detailItem,
					'costumeinfo' => $catalog->getByID($detailItem['idcostume'])
				];
			}
			$this->view->generate('admin/order/admin_order_detail_view.php', $data);
		} else {
			Route::redirect('admin/order');
		}
	}

	function admin_edit()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		if (isset($_POST['edit'])) {
			$order = new OrderModel;
			$order->updateStatus($_POST['id'], $_POST['status']);
			Route::redirect('admin/order');
		} else if (isset($_GET['id'])) {
			$orderstatus = new OrderStatusModel;
			$data['status'] = $orderstatus->getAll();
			$this->view->generate('admin/order/admin_order_edit_view.php', $data);
		} else {
			Route::redirect('admin/order');
		}
	}

	function admin_delete()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		if (isset($_POST['delete'])) {
			$order = new OrderModel;
			$order->deleteByID($_POST['id']);
			Route::redirect('admin/order');
		} else if (isset($_GET['id'])) {
			$this->view->generate('admin/order/admin_order_delete_view.php');
		} else {
			Route::redirect('admin/order');
		}
	}
}
