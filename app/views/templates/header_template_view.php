<!DOCTYPE html>
<html lang="ru">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Аренда карнавальных костюмов</title>
	<link rel="stylesheet" href="\css\bootstrap.css">
	<link rel="stylesheet" href="\css\main.css" />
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
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
		<div class="container">
			<a class="navbar-brand" href="/home">ClownMVC</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<ul class="navbar-nav me-auto mb-2 mb-lg-0">
					<li class="nav-item">
						<a class="nav-link" href="/catalog">Каталог</a>
					</li>
					<!-- <li class="nav-item">
						<a class="nav-link" href="/theme">Тематики</a>
					</li> -->
					<!-- <li class="nav-item">
						<a class="nav-link" href="/about">О сайте</a>
					</li> -->
				</ul>
				<form class="d-flex">
					<!-- <input class="form-control me-2" type="search" placeholder="Поиск по костюмам" aria-label="Search">
					<button class="btn btn-outline-success" type="submit">Поиск</button> -->
					<a href="/user" class="mx-2 btn btn-outline-secondary"><? if (isset($_SESSION['is_auth'])) echo $_SESSION['username'];
																																	else echo "Войти" ?></a>
					<a href="/cart" class="btn btn-outline-secondary" class="btn btn-outline-success">Корзина</a>
				</form>
			</div>
		</div>
	</nav>