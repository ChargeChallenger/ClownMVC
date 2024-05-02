<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/UserModel.php';

class HomeController extends Controller
{
	function index()
	{
		$this->view->generate('home_view.php');
	}

	function admin_index()
	{
		$this->view->generate('admin_home_view.php');
	}
}
