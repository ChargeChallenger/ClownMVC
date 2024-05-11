<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/UserModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/UserLevelModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/core/auth.php";

class UserController extends Controller
{
	function index()
	{
		//$this->view->generate('home_view.php');
		if (Auth::check()) {
			$this->view->generate('user_view.php');
		} else {
			Route::redirect('user/login');
		}
	}

	function login()
	{
		if (!empty($_POST['login']) and !(Auth::check())) {
			$user = new UserModel;
			$data = $user->getByEMail(strip_tags($_POST['email']));
			if (!is_null($data)) {
				if ($data['password'] == strip_tags($_POST['password'])) {
					Auth::authorize($data);
					Route::redirect("home");
				} else {
					$_SESSION['wrongpass'] = "true";
					Route::redirect("user/login");
				}
			} else {
				$_SESSION['wronguser'] = "true";
				Route::redirect("user/login");
			}
		} else if (Auth::check()) {
			Route::redirect('user');
		} else {
			$this->view->generate('user_login_view.php');
		}
	}

	function registration()
	{
		if (!empty($_POST['registration']) and !(Auth::check())) {
			$user = new UserModel;
		} else {
			$this->view->generate('user_registration_view.php');
		}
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
