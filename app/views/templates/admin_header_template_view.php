<!DOCTYPE html>
<html lang="ru">

<head>
	<meta charset="utf-8">
	<title>Админ-панель</title>
	<link rel="stylesheet" type="text/css" href="/css/adminmain.css">
	<link rel="stylesheet" type="text/css" href="/css/bootstrap.css">
	<style>
		.badge-light-blue {
			background-color: #add8e6;
			color: #000;
		}

		.badge-orange {
			background-color: #ffa500;
			color: #fff;
		}

		.badge-teal {
			background-color: #008080;
			color: #fff;
		}

		.badge-yellow {
			background-color: #ffff00;
			color: #000;
		}

		.badge-blue {
			background-color: #0000ff;
			color: #fff;
		}

		.badge-purple {
			background-color: #800080;
			color: #fff;
		}

		.badge-gray {
			background-color: #808080;
			color: #fff;
		}

		.badge-turquoise {
			background-color: #40e0d0;
			color: #000;
		}

		.badge-green {
			background-color: #008000;
			color: #fff;
		}

		.badge-red {
			background-color: #ff0000;
			color: #fff;
		}

		.badge-brown {
			background-color: #a52a2a;
			color: #fff;
		}

		.badge-crimson {
			background-color: #dc143c;
			color: #fff;
		}
	</style>
</head>

<body>
	<nav class="navbar navbar-expand-lg bg-body-tertiary">
		<div class="container-fluid">
			<a class="navbar-brand" href="/admin">ClownMVC</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav">
					<li class="nav-item">
						<a class="nav-link" href="/admin/order">Заказы</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/catalog">Костюмы</a>
					</li>
					<!-- <li class="nav-item">
						<a class="nav-link" href="/admin/size">Размеры</a>
					</li> -->
					<li class="nav-item">
						<a class="nav-link" href="/admin/category">Категории</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/theme">Тематики</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/user">Пользователи</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/home">Перейти в клиентскую версию</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/user/logout">Выйти</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>