<?php

class Route
{
	static function start()
	{
		$controller_name = "Home";
		$action = "index";

		$routes = explode('/', $_SERVER['REQUEST_URI']);

		$isAdmin = 0;

		if (!empty($routes[1])) {
			if (explode('?', $routes[1])[0] == "admin") {
				$isAdmin += 1;
				$action = "admin_" . $action;
			}
			if (!empty($routes[$isAdmin + 1]))
				$controller_name = $routes[$isAdmin + 1];
		}

		if (!empty($routes[$isAdmin + 2])) {
			if ($isAdmin != 0) {
				$action = "admin_" . $routes[$isAdmin + 2];
			} else {
				$action = $routes[2];
			}
		}

		$controller_name = explode('?', $controller_name);

		$controller_name = ucfirst($controller_name[0]);

		$controller_name = $controller_name . 'Controller';

		$controller_file = $controller_name . '.php';
		$controller_path = "app/controllers/" . $controller_file;
		if (file_exists($controller_path)) {
			include "app/controllers/" . $controller_file;
		} else {
			Route::ErrorPage404();
		}

		$controller = new $controller_name;

		if (method_exists($controller, $action)) {
			$controller->$action();
		} else {
			Route::ErrorPage404();
		}
	}

	static function ErrorPage404()
	{
		$host = 'http://' . $_SERVER['HTTP_HOST'] . '/';
		header('HTTP/1.1 404 Not Found');
		header("Status: 404 Not Found");
		header('Location:' . $host . '404');
	}

	static function redirect($path)
	{
		$host = 'http://' . $_SERVER['HTTP_HOST'] . '/';
		$location = $host . $path;
		header('Location: ' . $location);
		exit;
	}
}
