<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/UserModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/UserLevelModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/OrderModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/OrderStatusModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/CatalogModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/core/auth.php";

class UserController extends Controller
{
	function index()
	{
		if (Auth::check()) {
			$user = new UserModel;
			$order = new OrderModel;
			$orderstatus = new OrderStatusModel;
			$catalog = new CatalogModel;

			$orderData = $order->getAllByUserID($_SESSION['userid']);

			$formatedOrderData = [];
			foreach ($orderData as $orderItem) {
				$dateTime = new DateTime($orderItem['date']);
				$orderItem['date'] = $dateTime->format('H:i d.m.Y');
				$formatedOrderData[] = $orderItem;
			}
			$mergedOrderData = array();
			foreach ($formatedOrderData as $orderItem) {
				$orderDetails = $order->getDetailsByOrderID($orderItem['id']);
				$mergedDetails = array();
				foreach ($orderDetails as $detailItem) {

					$dateStartString = $detailItem['datestart'];
					$dateTime = new DateTime($dateStartString);
					$detailItem['datestart'] = $dateTime->format('d.m.Y');

					$dateEndString = $detailItem['dateend'];
					$dateTime = new DateTime($dateEndString);
					$detailItem['dateend'] = $dateTime->format('d.m.Y');

					array_push($mergedDetails, [
						'linkedInfo' => $detailItem,
						'costumeInfo' => $catalog->getByID($detailItem['idcostume'])
					]);
				}

				array_push($mergedOrderData, [
					'data' => $orderItem,
					'detail' => $mergedDetails
				]);
			}

			$data = array();
			$data['orderData'] = $mergedOrderData;
			$data['orderStatus'] = $orderstatus->getAll();
			$data['userData'] = $user->getByID($_SESSION['userid']);

			$this->view->generate('public/user/user_view.php', $data);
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
				if (md5(strip_tags($_POST['password'])) == $data['password']) {
					Auth::authorize($data);
					Route::redirect("user");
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
			$this->view->generate('public/user/user_login_view.php');
		}
	}

	function registration()
	{
		if (!empty($_POST['registration']) and !(Auth::check())) {
			if (empty(strip_tags($_POST['name']))) {
				$_SESSION['emptyname'] = true;
				Route::redirect('user/registration');
			}

			if (empty(strip_tags($_POST['surname']))) {
				$_SESSION['emptysurname'] = true;
				Route::redirect('user/registration');
			}

			$user = new UserModel;
			$data = $user->getByEMail(strip_tags($_POST['email']));
			if (!is_null($data)) {
				$_SESSION['emailistaken'] = true;
				Route::redirect('user/registration');
			}

			$data = $user->getByPhone(strip_tags($_POST['phone']));
			if (!is_null($data)) {
				$_SESSION['phoneistaken'] = true;
				Route::redirect('user/registration');
			}

			if (strip_tags($_POST['password']) != strip_tags($_POST['passwordrepeat'])) {
				$_SESSION['differentpasswords'] = true;
				Route::redirect('user/registration');
			}

			$data['name'] = strip_tags($_POST['name']);
			$data['surname'] = strip_tags($_POST['surname']);
			$data['email'] = strip_tags($_POST['email']);
			$data['number'] = strip_tags($_POST['phone']);
			$data['userlevel'] = 3;
			$data['password'] = md5(strip_tags($_POST['password']));
			$data['status'] = 1;

			$data['id'] = $user->insertRecord($data);

			Auth::authorize($data);
			Route::redirect('user/registration');
		} else if (Auth::check()) {
			Route::redirect('user');
		} else {
			$this->view->generate('public/user/user_registration_view.php');
		}
	}

	function logout()
	{
		Auth::deauthorize();
		Route::redirect('home');
	}

	function user_info_update()
	{
		if (Auth::check()) {
			$user = new UserModel;
			$userData = $user->getByID($_SESSION['userid']);
			$userNewData = [];

			if (!empty($_POST['username'])) {
				$userNewData['name'] = $_POST['username'];
			} else {
				$userNewData['name'] = $userData['name'];
			}

			if (!empty($_POST['surname'])) {
				$userNewData['surname'] = $_POST['surname'];
			} else {
				$userNewData['surname'] = $userData['surname'];
			}

			if (!empty($_POST['email'])) {
				$userNewData['email'] = $_POST['email'];
			} else {
				$userNewData['email'] = $userData['email'];
			}

			if (!empty($_POST['phone'])) {
				$userNewData['number'] = $_POST['phone'];
			} else {
				$userNewData['number'] = $userData['number'];
			}

			$userNewData['userlevel'] = $userData['userlevel'];
			$userNewData['password'] = $userData['password'];
			$userNewData['status'] = $userData['status'];

			$user->updateByID($userData['id'], $userNewData);

			$_SESSION['infoupdated'] = true;

			Route::redirect('user');
		} else {
			Route::redirect('user/login');
		}
	}

	function user_password_update()
	{
		if (Auth::check()) {
			$user = new UserModel;

			if (strip_tags($_POST['password']) != strip_tags($_POST['passwordrepeat'])) {
				$_SESSION['differentpasswords'] = true;
				Route::redirect('user');
			}

			$password = md5(strip_tags($_POST['password']));

			$user->updatePasswordByID($_SESSION['userid'], $password);

			$_SESSION['newpassword'] = true;
			Route::redirect('user');
		} else {
			Route::redirect('user/login');
		}
	}

	function admin_index()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		$users = new UserModel;
		$userlevel = new UserLevelModel;
		$q = trim(strip_tags($_GET['q'] ?? ''));
		$levelFilter = (int)($_GET['userlevel'] ?? 0);
		$data['users'] = $users->searchAdmin($q, $levelFilter);
		$data['userlevel'] = $userlevel->getAll();
		$data['filter'] = ['q' => $q, 'userlevel' => $levelFilter];
		$this->view->generate("admin/user/admin_user_view.php", $data);
	}

	function admin_add()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		if (!empty($_POST['email'])) {
			$data['name'] = $_POST['name'];
			$data['surname'] = $_POST['surname'];
			$data['email'] = $_POST['email'];
			$data['number'] = $_POST['phone'];
			$data['userlevel'] = $_POST['userlevel'];
			$data['password'] = md5(strip_tags($_POST['password']));
			if (!empty($_POST['status'])) {
				$data['status'] = 1;
			} else {
				$data['status'] = 0;
			}
			$user = new UserModel;
			$user->insertRecord($data);
			Route::redirect('admin/user');
		} else {
			$userlevel = new UserLevelModel;
			$data['userlevel'] = $userlevel->getAll();
			$this->view->generate("admin/user/admin_user_add_view.php", $data);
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

		$user = new UserModel;
		$userlevel = new UserLevelModel;

		if (!empty($_POST['edit'])) {
			$oldData = $user->getByID($_POST['id']);
			$data['name'] = $_POST['name'];
			$data['surname'] = $_POST['surname'];
			$data['email'] = $_POST['email'];
			$data['number'] = $_POST['phone'];
			$data['userlevel'] = $_POST['userlevel'];
			if (!empty($_POST['password'])) {
				$data['password'] = md5(strip_tags($_POST['password']));
			} else {
				$data['password'] = $oldData['password'];
			}
			if (!empty($_POST['status'])) {
				$data['status'] = 1;
			} else {
				$data['status'] = 0;
			}
			$user->updateByID($_POST['id'], $data);
			Route::redirect('admin/user');
		} else if (!empty($_GET['id'])) {
			$id = (int)$_GET['id'];
			$data['userlevel'] = $userlevel->getAll();
			$data['user'] = $user->getByID($id);
			$this->view->generate("admin/user/admin_user_edit_view.php", $data);
		} else {
			Route::redirect('admin/user');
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
			$user = new UserModel;
			$user->deleteByID($_POST['id']);
			Route::redirect('admin/user');
		} else if (!empty($_GET['id'])) {
			$user = new UserModel;
			$order = new OrderModel;
			$data['theme'] = $user->getByID($_GET['id']);
			$data['check'] = $order->checkByParentUserID($_GET['id']);
			$this->view->generate('admin/user/admin_user_delete_view.php', $data);
		} else {
			Route::redirect('admin/user');
		}
	}
}
