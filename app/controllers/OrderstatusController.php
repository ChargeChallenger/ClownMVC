<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/core/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/app/models/OrderStatusModel.php';

class OrderstatusController extends Controller
{
	private function requireAdmin($level = 2)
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
		$model = new OrderStatusModel;
		$data['statuses'] = $model->getAll();
		$this->view->generate('admin/orderstatus/admin_orderstatus_view.php', $data);
	}

	function admin_add()
	{
		$this->requireAdmin(2);
		$data = ['error' => ''];
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$name = trim(strip_tags($_POST['name'] ?? ''));
			$displayname = trim(strip_tags($_POST['displayname'] ?? ''));
			$badgeclass = trim(strip_tags($_POST['badgeclass'] ?? 'badge-light-blue'));
			$color = trim(strip_tags($_POST['color'] ?? '#add8e6'));
			$status = !empty($_POST['status']) ? 1 : 0;

			if ($name === '' || $displayname === '') {
				$data['error'] = 'Заполните системное и отображаемое название статуса.';
			} else {
				$model = new OrderStatusModel;
				$model->insertRecord([
					'name' => $name,
					'displayname' => $displayname,
					'badgeclass' => $badgeclass,
					'color' => $color,
					'status' => $status
				]);
				Route::redirect('admin/orderstatus');
			}
		}
		$this->view->generate('admin/orderstatus/admin_orderstatus_add_view.php', $data);
	}

	function admin_edit()
	{
		$this->requireAdmin(2);
		$model = new OrderStatusModel;
		if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
			$name = trim(strip_tags($_POST['name'] ?? ''));
			$displayname = trim(strip_tags($_POST['displayname'] ?? ''));
			$badgeclass = trim(strip_tags($_POST['badgeclass'] ?? 'badge-light-blue'));
			$color = trim(strip_tags($_POST['color'] ?? '#add8e6'));
			$status = !empty($_POST['status']) ? 1 : 0;

			if ($name === '' || $displayname === '') {
				$data['statusItem'] = $model->getByID($_POST['id']);
				$data['error'] = 'Заполните системное и отображаемое название статуса.';
				$this->view->generate('admin/orderstatus/admin_orderstatus_edit_view.php', $data);
				return;
			}

			$model->updateByID($_POST['id'], [
				'name' => $name,
				'displayname' => $displayname,
				'badgeclass' => $badgeclass,
				'color' => $color,
				'status' => $status
			]);
			Route::redirect('admin/orderstatus');
		} else if (!empty($_GET['id'])) {
			$data['statusItem'] = $model->getByID($_GET['id']);
			if (is_null($data['statusItem'])) {
				Route::redirect('admin/orderstatus');
			}
			$this->view->generate('admin/orderstatus/admin_orderstatus_edit_view.php', $data);
		} else {
			Route::redirect('admin/orderstatus');
		}
	}

	function admin_delete()
	{
		$this->requireAdmin(1);
		$model = new OrderStatusModel;
		if (!empty($_POST['delete']) && !empty($_POST['id'])) {
			if (!$model->isUsed($_POST['id'])) {
				$model->deleteByID($_POST['id']);
			}
			Route::redirect('admin/orderstatus');
		} else if (!empty($_GET['id'])) {
			$data['statusItem'] = $model->getByID($_GET['id']);
			if (is_null($data['statusItem'])) {
				Route::redirect('admin/orderstatus');
			}
			$data['check'] = $model->isUsed($_GET['id']);
			$this->view->generate('admin/orderstatus/admin_orderstatus_delete_view.php', $data);
		} else {
			Route::redirect('admin/orderstatus');
		}
	}
}
