<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/app/core/auth.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/CatalogModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/CategoryModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/ThemeModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/models/SizeModel.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/controllers/CartController.php";
class CatalogController extends Controller
{
	function index()
	{
		$catalog = new CatalogModel;
		$category = new CategoryModel;
		$theme = new ThemeModel;

		$parameters = "";

		if (!empty($_GET['category'])) {
			$parameters .= "categoryid = " . (int)$_GET['category'];
		}

		if (!empty($_GET['theme'])) {
			if (strlen($parameters) > 0) {
				$parameters .= " AND ";
			}

			$parameters .= "themeid = " . (int)$_GET['theme'];
		}

		if (!empty($_GET['tariffmin']) && is_numeric($_GET['tariffmin'])) {
			if (strlen($parameters) > 0) {
				$parameters .= " AND ";
			}

			$parameters .= "tariff >= " . (float)$_GET['tariffmin'];
		}

		if (!empty($_GET['tariffmax']) && is_numeric($_GET['tariffmax'])) {
			if (strlen($parameters) > 0) {
				$parameters .= " AND ";
			}

			$parameters .= "tariff <= " . (float)$_GET['tariffmax'];
		}

		if (strlen($parameters) > 0) {
			$data['catalog'] = $catalog->getAllActiveByParameters($parameters);
		} else {
			$data['catalog'] = $catalog->getAllActive();
		}

		$data['category'] = $category->getAllActive();
		$data['theme'] = $theme->getAllActive();
		$this->view->generate('public/catalog/catalog_view.php', $data);
	}

	function detail()
	{
		if (!empty($_GET['id'])) {
			$id = (int)$_GET['id'];
			$catalog = new CatalogModel;
			$category = new CategoryModel;
			$theme = new ThemeModel;
			$cart = new CartController;
			$data['catalog'] = $catalog->getByID($id);
			if (is_null($data['catalog'])) {
				Route::ErrorPage404();
			}
			$catalog->updateViewsByID($id);
			$sizeModel = new SizeModel;
			$data['category'] = $category->getByID($data['catalog']['categoryid']);
			$data['theme'] = $theme->getByID($data['catalog']['themeid']);
			$data['sizes'] = $sizeModel->getByCostumeID($id);
			$data['isincart'] = $cart->checkInCart($id);
			$this->view->generate('public/catalog/catalog_detail_view.php', $data);
		} else
			Route::redirect('home');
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
		$sizeModel = new SizeModel;
		$q = trim(strip_tags($_GET['q'] ?? ''));
		$categoryid = (int)($_GET['categoryid'] ?? 0);
		$themeid = (int)($_GET['themeid'] ?? 0);

		$data['catalog'] = $catalog->searchAdmin($q, $categoryid, $themeid);
		$data['category'] = $category->getAll();
		$data['theme'] = $theme->getAll();
		$data['costumeSizes'] = $sizeModel->getAllCostumeSizesMap();
		$data['filter'] = ['q' => $q, 'categoryid' => $categoryid, 'themeid' => $themeid];

		$this->view->generate('admin/catalog/admin_catalog_view.php', $data);
	}

	function admin_add()
	{
		if (!Auth::check()) {
			Route::redirect('user/login');
		}

		if (!Auth::checkLevel(2)) {
			Route::redirect('user');
		}

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$name = trim(strip_tags($_POST['name'] ?? ''));
			$desc = trim(strip_tags($_POST['desc'] ?? ''));
			$tariffRaw = str_replace(',', '.', trim((string)($_POST['tariff'] ?? '')));
			$categoryid = (int)($_POST['categoryid'] ?? 0);
			$themeid = (int)($_POST['themeid'] ?? 0);

			$error = '';
			if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 200) {
				$error = 'Название костюма должно содержать от 2 до 200 символов.';
			} elseif (!is_numeric($tariffRaw) || (float)$tariffRaw <= 0 || (float)$tariffRaw > 1000000) {
				$error = 'Тариф должен быть положительным числом (от 1 до 1 000 000 ₽).';
			} elseif ($categoryid <= 0 || $themeid <= 0) {
				$error = 'Выберите корректную категорию и тематику.';
			}

			if ($error !== '') {
				$category = new CategoryModel;
				$theme = new ThemeModel;
				$size = new SizeModel;
				$data['category'] = $category->getAll();
				$data['theme'] = $theme->getAll();
				$data['size'] = $size->getAll();
				$data['error'] = $error;
				$this->view->generate('admin/catalog/admin_catalog_add_view.php', $data);
				return;
			}

			$data['name'] = $name;
			$data['description'] = $desc;

			if (!empty($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
				$temp = explode(".", $_FILES["image"]["name"]);
				$newfilename = microtime(true) . '.' . end($temp);
				$data['imgpath'] = '/images/costumes/' . $newfilename;
				$path = $_SERVER['DOCUMENT_ROOT'] . $data['imgpath'];
				move_uploaded_file($_FILES['image']["tmp_name"], $path);
			} else
				$data['imgpath'] = 'default';

			if (!empty($_POST['status'])) {
				$data['status'] = 1;
			} else {
				$data['status'] = 0;
			}

			$data['tariff'] = (float)$tariffRaw;
			$data['categoryid'] = $categoryid;
			$data['themeid'] = $themeid;

			$catalog = new CatalogModel;
			$newCostumeId = $catalog->insertRecord($data);

			$sizeModel = new SizeModel;
			$sizeQuantities = [];
			if (!empty($_POST['size_enabled']) && is_array($_POST['size_enabled'])) {
				foreach ($_POST['size_enabled'] as $sId => $checked) {
					$qty = isset($_POST['size_qty'][$sId]) ? (int)$_POST['size_qty'][$sId] : 1;
					$sizeQuantities[(int)$sId] = max(0, $qty);
				}
			}
			$sizeModel->syncCostumeSizes($newCostumeId, $sizeQuantities);

			Route::redirect('admin/catalog');
		} else {
			$category = new CategoryModel;
			$theme = new ThemeModel;
			$size = new SizeModel;
			$data['category'] = $category->getAll();
			$data['theme'] = $theme->getAll();
			$data['size'] = $size->getAll();
			$this->view->generate('admin/catalog/admin_catalog_add_view.php', $data);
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

		$catalog = new CatalogModel;

		if (!empty($_POST['edit'])) {
			$data = $catalog->getByID($_POST['id']);

			$data['name'] = strip_tags($_POST['name']);
			$data['description'] = strip_tags($_POST['desc']);

			if ($_FILES and $_FILES['image']['error'] == UPLOAD_ERR_OK) {
				$temp = explode(".", $_FILES["image"]["name"]);
				$newfilename = round(microtime(true)) . '.' . end($temp);
				$data['imgpath'] = '/images/costumes/' . $newfilename;
				$path = $_SERVER['DOCUMENT_ROOT'] . $data['imgpath'];
				move_uploaded_file($_FILES['image']["tmp_name"], $path);
			}

			if (!empty($_POST['status'])) {
				$data['status'] = 1;
			} else {
				$data['status'] = 0;
			}

			$data['tariff'] = strip_tags($_POST['tariff']);
			$data['categoryid'] = $_POST['categoryid'];
			$data['themeid'] = $_POST['themeid'];

			$catalog->updateByID($_POST['id'], $data);

			$sizeModel = new SizeModel;
			$sizeQuantities = [];
			if (!empty($_POST['size_enabled']) && is_array($_POST['size_enabled'])) {
				foreach ($_POST['size_enabled'] as $sId => $checked) {
					$qty = isset($_POST['size_qty'][$sId]) ? (int)$_POST['size_qty'][$sId] : 1;
					$sizeQuantities[(int)$sId] = max(0, $qty);
				}
			}
			$sizeModel->syncCostumeSizes($_POST['id'], $sizeQuantities);

			Route::redirect('admin/catalog');
		} else if (!empty($_GET['id'])) {

			$category = new CategoryModel();
			$theme = new ThemeModel();
			$sizeModel = new SizeModel();
			$data['catalog'] = $catalog->getByID($_GET['id']);
			$data['category'] = $category->getAll();
			$data['theme'] = $theme->getAll();
			$data['size'] = $sizeModel->getAll();
			$linkedSizes = $sizeModel->getByCostumeID($_GET['id']);
			$data['linkedSizes'] = [];
			foreach ($linkedSizes as $ls) {
				$data['linkedSizes'][(int)$ls['idsize']] = (int)$ls['quantity'];
			}
			$this->view->generate('admin/catalog/admin_catalog_edit_view.php', $data);
		} else {
			Route::redirect('admin/catalog');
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

		$catalog = new CatalogModel();

		if (!empty($_POST['delete'])) {
			$catalog->deleteByID($_POST['id']);
			Route::redirect('admin/catalog');
		} else if (!empty($_GET['id'])) {
			$data['catalog'] = $catalog->getByID($_GET['id']);
			$this->view->generate('admin/catalog/admin_catalog_delete_view.php', $data);
		} else {
			Route::redirect('admin/catalog');
		}
	}
}
