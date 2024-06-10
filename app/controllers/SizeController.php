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
		$this->view->generate('admin/size/admin_size_view.php', $data);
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
			$data['sizename'] = strip_tags($_POST['name']);
			$data['sizenumberlow'] = strip_tags($_POST['low']);
			$data['sizenumberhigh'] = strip_tags($_POST['high']);
			$size = new SizeModel;
			$size->insertRecord($data);
			Route::redirect('admin/size');
		} else
			$this->view->generate('admin/size/admin_size_add_view.php');
	}

	function admin_edit()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$size = new SizeModel;

		if (!empty($_POST['edit'])) {
			$data['sizename'] = strip_tags($_POST['name']);
			$data['sizenumberlow'] = strip_tags($_POST['low']);
			$data['sizenumberhigh'] = strip_tags($_POST['high']);
			$size->updateByID($_POST['id'], $data);
			Route::redirect('admin/size');
		} else {
			$data = $size->getByID($_GET['id']);
			$this->view->generate('admin/size/admin_size_edit_view.php', $data);
		}
	}

	function admin_delete()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		if (!empty($_POST['delete'])) {
			$size = new SizeModel;
			$size->deleteByID(strip_tags($_POST['id']));
			Route::redirect('admin/size');
		} else
			$this->view->generate('admin/size/admin_size_delete_view.php');
	}
}
