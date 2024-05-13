<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';

class OrderController extends Controller
{
	function index()
	{
		$this->view->generate('public/catalog/catalog_view.php');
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
