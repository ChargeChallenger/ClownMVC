<?php

class View
{
	//public $template_view;

	function generate($content_view, $data = null, $error_view = "404_view.php")
	{
		if (is_array($data)) {
			extract($data);
		}

		if (file_exists('app/views/' . $content_view)) {
			include 'app/views/' . $content_view;
		} else {
			include 'app/views/' . $error_view;
		}
	}
}
