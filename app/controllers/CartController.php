<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CatalogModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';

class CartController extends Controller
{
	function index()
	{
		$this->view->generate('public/cart/cart_view.php');
	}

	function add()
	{
		$result = [
			'type' => 'failed',
			'description' => 'none',
			'goodid' => $_GET['id'] ?? null
		];

		header('Content-type: application/json');

		if (!isset($_GET['id'])) {
			$result['description'] = 'GET parameter "id" is not set';
			echo json_encode($result);
			die();
		}

		$id = (int)$_GET['id'];
		$catalog = new CatalogModel;
		if (!$catalog->isActive($id)) {
			$result['description'] = "item is not active or even exist";
			echo json_encode($result);
			die();
		}

		if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
			$array = $_SESSION['cart'];
		} else {
			$array = [];
		}

		$itemdetail['id'] = $id;
		$itemdetail['amount'] = 1;
		$itemdetail['datestart'] = date('Y-m-d');
		$itemdetail['dateend'] = date('Y-m-d', strtotime("+1 day"));
		$itemdetail['size'] = isset($_GET['size']) ? (int)$_GET['size'] : 0;

		array_push($array, $itemdetail);

		$_SESSION['cart'] = $array;

		$result['type'] = 'success';
		$result['description'] = 'Good appended to cart successfully';

		echo json_encode($result);
	}

	function clear()
	{
		$result = [
			'type' => 'failed',
			'description' => 'cart is not created',
		];

		if (isset($_SESSION['cart'])) {
			unset($_SESSION['cart']);
			$result['type'] = 'success';
			$result['description'] = 'cart cleared';
		}

		echo json_encode($result);
	}

	function clearfromserver()
	{
		if (isset($_SESSION['cart'])) {
			unset($_SESSION['cart']);
		}

		Route::redirect('user');
	}

	function removebyid()
	{
		$result = [
			'type' => 'failed',
			'description' => 'item not found in cart',
			'goodid' => $_GET['id'] ?? null
		];

		if (!empty($_SESSION['cart']) && is_array($_SESSION['cart']) && isset($_GET['id'])) {
			foreach ($_SESSION['cart'] as $key => $cartitem) {
				if ($cartitem['id'] == $_GET['id']) {
					unset($_SESSION['cart'][$key]);
					$result['type'] = 'success';
					$result['description'] = 'item removed from cart';
				}
			}
		}

		echo json_encode($result);
	}

	public function checkInCart($id)
	{
		if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
			return false;
		}
		foreach ($_SESSION['cart'] as $cartitem) {
			if ($cartitem['id'] == $id) {
				return true;
			}
		}
		return false;
	}
}
