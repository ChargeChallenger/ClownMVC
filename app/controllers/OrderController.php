<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CatalogModel.php';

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
