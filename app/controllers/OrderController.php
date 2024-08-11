<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CatalogModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/UserModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/OrderModel.php';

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
		var_dump($_SESSION['cart']);
		var_dump($_POST);
		die();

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
		$daysDifference = floor($difference / (60 * 60 * 24));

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
	}

	function admin_index()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$this->view->generate('admin/order/admin_order_view.php');
	}
}
