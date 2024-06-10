<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CatalogModel.php';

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
			'goodid' => $_GET['id']
		];

		header('Content-type: application/json');

		if (!isset($_GET['id'])) {
			$result['description'] = 'GET parameter "id" is not set';
			echo json_encode($result);
			die();
		}

		if (isset($_SESSION['cart'])) {
			$array = $_SESSION['cart'];
		} else {
			$array = [];
		}

		$itemdetail['id'] = $_GET['id'];
		$itemdetail['amount'] = 1;
		$itemdetail['datestart'] = date('YYYY-MM-DD');
		$itemdetail['dateend'] = date('YYYY-MM-DD', strtotime("+1 day"));
		$itemdetail['size'] = 1;

		array_push($array, $itemdetail);

		$_SESSION['cart'] = $array;

		$result['type'] = 'success';
		$result['description'] = 'Good appended to cart succeessfully';

		echo json_encode($result);
	}

	function clear()
	{
		if (isset($_SESSION['cart'])) {
			unset($_SESSION['cart']);
		}
	}
}
