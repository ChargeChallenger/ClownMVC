<?php

class CartController extends Controller
{
	function index()
	{
		$this->view->generate('public/cart/cart_view.php');
	}

	function add()
	{
		if (!isset($_GET['id'])) {
			die();
		}

		if (isset($_SESSION['cart'])) {
			$array = $_SESSION['cart'];
		} else {
			$array = [];
		}

		$itemdetail['id'] = $_GET['id'];
		$itemdetail['amount'] = 1;
		$itemdetail['datestart'] = 1;
		$itemdetail['dateend'] = 1;
		$itemdetail['size'] = 1;

		array_push($array, $itemdetail);

		$_SESSION['cart'] = $array;
	}

	function clear()
	{
		if (isset($_SESSION['cart'])) {
			unset($_SESSION['cart']);
		}
	}
}
