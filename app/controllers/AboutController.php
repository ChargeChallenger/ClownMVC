<?php

class AboutController extends Controller
{
	function index()
	{
		$this->view->generate('about_view.php');
	}
}
