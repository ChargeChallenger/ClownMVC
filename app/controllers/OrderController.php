<?php

class OrderController extends Controller
{
	function index()
	{
		$this->view->generate('catalog_view.php');
	}

	function admin_index()
	{
		$this->view->generate('admin_order_view.php');
	}
}
