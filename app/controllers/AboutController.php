<?php

class AboutController extends Controller
{
	function index()
	{
		$this->view->generate('public/about/about_view.php');
	}
}
