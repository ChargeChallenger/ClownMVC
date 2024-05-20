<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/UserModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CatalogModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';

class HomeController extends Controller
{
	function index()
	{
		$catalog = new CatalogModel;
		$data['catalogrecent'] = $catalog->getRecent(4);
		$data['catalogpopular'] = $catalog->getPopular(4);
		$this->view->generate('public/home/home_view.php', $data);
	}

	function admin_index()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$this->view->generate('admin/home/admin_home_view.php');
	}
}
