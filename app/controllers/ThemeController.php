<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/ThemeModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/CatalogModel.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';

class ThemeController extends Controller
{
	function index()
	{
		Route::redirect('catalog');
		$theme = new ThemeModel;
		$data['theme'] = $theme->getAllActive();
		$this->view->generate('public/theme/theme_view.php', $data);
	}

	function admin_index()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$themes = new ThemeModel;
		$data['themes'] = $themes->getAll();
		$this->view->generate('admin/theme/admin_theme_view.php', $data);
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
			$newtheme = new ThemeModel;
			$newtheme->insertRecord($data);
			Route::redirect('admin/theme');
		} else {
			$this->view->generate('admin/theme/admin_theme_add_view.php');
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
			$edittheme = new ThemeModel;
			$edittheme->updateByID($_POST['id'], $data);
			Route::redirect('admin/theme');
		} else if (!empty($_GET['id'])) {
			$theme = new ThemeModel;
			$data = $theme->getByID($_GET['id']);
			$this->view->generate('admin/theme/admin_theme_edit_view.php', $data);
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
			$theme = new ThemeModel;
			$theme->deleteByID($_POST['id']);
			Route::redirect('admin/theme');
		} else if (!empty($_GET['id'])) {
			$theme = new ThemeModel;
			$catalog = new CatalogModel;
			$data['theme'] = $theme->getByID($_GET['id']);
			$data['check'] = $catalog->checkByParentThemeID($_GET['id']);
			$this->view->generate('admin/theme/admin_theme_delete_view.php', $data);
		}
	}
}
