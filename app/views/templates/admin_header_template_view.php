<!DOCTYPE html>
<html lang="ru">

<head>
	<meta charset="utf-8">
	<title>Админ-панель</title>
	<link rel="stylesheet" href="\css\bootstrap.css">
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