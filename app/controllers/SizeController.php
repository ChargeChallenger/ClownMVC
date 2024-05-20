<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/SizeModel.php';

class SizeController extends Controller
{
	function admin_index()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$size = new SizeModel;
		$data['size'] = $size->getAll();
		$this->view->generate('admin/size/admin_size_view.php');
	}

	function admin_add()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$this->view->generate('admin/size/admin_size_view.php');
	}

	function admin_edit()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$this->view->generate('admin/size/admin_size_view.php');
	}

	function admin_delete()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$this->view->generate('admin/size/admin_size_view.php');
	}
}
