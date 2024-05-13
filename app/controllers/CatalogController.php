<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/app/core/auth.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/CatalogModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/CategoryModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/ThemeModel.php";
class CatalogController extends Controller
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

		$catalog = new CatalogModel;
		$category = new CategoryModel;
		$theme = new ThemeModel;
		$data['catalog'] = $catalog->getAll();
		$data['category'] = $category->getAll();
		$data['theme'] = $theme->getAll();

		$this->view->generate('admin/catalog/admin_catalog_view.php', $data);
	}
}
