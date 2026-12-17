<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/UserLevelModel.php';

class UserlevelController extends Controller
{
	private function requireAdmin($level = 1)
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}
		if (!Auth::checkLevel($level)) {
			Route::redirect('user');
		}
	}

	function admin_index()
	{
		$this->requireAdmin(2);
		$model = new UserLevelModel;
		$data['levels'] = $model->getAll();
		$this->view->generate('admin/userlevel/admin_userlevel_view.php', $data);
	}

	function admin_add()
	{
		$this->requireAdmin(1);
		$data = ['error' => ''];
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$levelname = trim(strip_tags($_POST['levelname'] ?? ''));
			if ($levelname === '') {
				$data['error'] = 'Название уровня доступа обязательно для заполнения.';
			} else {
				$model = new UserLevelModel;
				$model->insertRecord(['levelname' => $levelname]);
				Route::redirect('admin/userlevel');
			}
		}
		$this->view->generate('admin/userlevel/admin_userlevel_add_view.php', $data);
	}

	function admin_edit()
	{
		$this->requireAdmin(1);
		$model = new UserLevelModel;
		if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
			$levelname = trim(strip_tags($_POST['levelname'] ?? ''));
			if ($levelname === '') {
				$data['level'] = $model->getByID($_POST['id']);
				$data['error'] = 'Название уровня доступа обязательно для заполнения.';
				$this->view->generate('admin/userlevel/admin_userlevel_edit_view.php', $data);
				return;
			}
			$model->updateByID($_POST['id'], ['levelname' => $levelname]);
			Route::redirect('admin/userlevel');
		} else if (!empty($_GET['id'])) {
			$data['level'] = $model->getByID($_GET['id']);
			if (is_null($data['level'])) {
				Route::redirect('admin/userlevel');
			}
			$this->view->generate('admin/userlevel/admin_userlevel_edit_view.php', $data);
		} else {
			Route::redirect('admin/userlevel');
		}
	}

	function admin_delete()
	{
		$this->requireAdmin(1);
		$model = new UserLevelModel;
		if (!empty($_POST['delete']) && !empty($_POST['id'])) {
			if (!$model->isUsed($_POST['id'])) {
				$model->deleteByID($_POST['id']);
			}
			Route::redirect('admin/userlevel');
		} else if (!empty($_GET['id'])) {
			$data['level'] = $model->getByID($_GET['id']);
			if (is_null($data['level'])) {
				Route::redirect('admin/userlevel');
			}
			$data['check'] = $model->isUsed($_GET['id']);
			$this->view->generate('admin/userlevel/admin_userlevel_delete_view.php', $data);
		} else {
			Route::redirect('admin/userlevel');
		}
	}
}
