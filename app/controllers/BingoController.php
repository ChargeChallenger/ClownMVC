<?php

class BingoController extends Controller
{
	function index()
	{
		$this->view->generate('public/bingo/bingo_view.php');
	}
}
