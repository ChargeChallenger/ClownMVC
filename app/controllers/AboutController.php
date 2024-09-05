<?php

class AboutController extends Controller
{
	function index()
	{
		Route::redirect('home');
		$this->view->generate('public/about/about_view.php');
	}
}
