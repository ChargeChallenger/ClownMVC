<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CategoryModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CatalogModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/core/auth.php";

class CategoryController extends Controller
{
	function index()
	{
		$this->view->generate('catalog_view.php');
	}

	function admin_index()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$categories = new CategoryModel;
		$data['categories'] = $categories->getAll();
		$this->view->generate('admin_category_view.php', $data);
	}

	function admin_add()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		if (!empty($_POST['name'])) {
			$data['name'] = $_POST['name'];
			if (!empty($_POST['status'])) {
				$data['status'] = 1;
			} else {
				$data['status'] = 0;
			}
			$newcategory = new CategoryModel;
			$newcategory->insertRecord($data);
			Route::redirect('admin/category');
		} else {
			$this->view->generate('admin_category_add_view.php');
		}
	}

	function admin_edit()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		if (!empty($_POST['edit'])) {
			$data['name'] = $_POST['name'];
			if (!empty($_POST['status'])) {
				$data['status'] = 1;
			} else {
				$data['status'] = 0;
			}
			$editcat = new CategoryModel;
			$editcat->updateByID($_POST['id'], $data);
			Route::redirect('admin/category');
		} else if (!empty($_GET['id'])) {
			$cat = new CategoryModel;
			$data = $cat->getByID($_GET['id']);
			$this->view->generate('admin_category_edit_view.php', $data);
		}
	}

	function admin_delete()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(1)) {
			Route::redirect('user');
		}

		if (!empty($_POST['delete'])) {
			$cat = new CategoryModel;
			$cat->deleteByID($_POST['id']);
			Route::redirect('admin/category');
		} else if (!empty($_GET['id'])) {
			$cat = new CategoryModel;
			$catalog = new CatalogModel;
			$data['cat'] = $cat->getByID($_GET['id']);
			$data['check'] = $catalog->checkByParentThemeID($_GET['id']);
			$this->view->generate('admin_theme_delete_view.php', $data);
		}
	}
}
