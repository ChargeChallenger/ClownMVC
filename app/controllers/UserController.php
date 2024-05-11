<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/UserModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/UserLevelModel.php";

class UserController extends Controller
{
	function index()
	{
		//$this->view->generate('home_view.php');
		Route::redirect('user/login');
	}

	function login()
	{
		$this->view->generate('user_login_view.php');
	}

	function registration()
	{
		$this->view->generate('user_registration_view.php');
	}

	function admin_index()
	{
		$users = new UserModel;
		$userlevel = new UserLevelModel;
		$data['users'] = $users->getAll();
		$data['userlevel'] = $userlevel->getAll();
		$this->view->generate("admin_user_view.php", $data);
	}

	function admin_login()
	{
		$this->view->generate("home_view.php");
	}
}
