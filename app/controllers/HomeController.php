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
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$this->view->generate('admin_home_view.php');
	}
}
