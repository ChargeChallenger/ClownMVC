<?php

class CatalogController extends Controller
{
	function index()
	{
		$this->view->generate('catalog_view.php');
	}

	function admin_index()
	{
		$this->view->generate('admin_catalog_view.php');
	}
}
