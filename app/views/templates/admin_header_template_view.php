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
				<ul class="navbar-nav me-auto">
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle fw-semibold" href="#" id="fileMenuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							Файл
						</a>
						<ul class="dropdown-menu" aria-labelledby="fileMenuDropdown">
							<li><h6 class="dropdown-header">Добавление записей</h6></li>
							<li><a class="dropdown-item" href="/admin/catalog/add">Добавить костюм</a></li>
							<li><a class="dropdown-item" href="/admin/category/add">Добавить категорию</a></li>
							<li><a class="dropdown-item" href="/admin/theme/add">Добавить тематику</a></li>
							<li><a class="dropdown-item" href="/admin/size/add">Добавить размер</a></li>
							<li><a class="dropdown-item" href="/admin/user/add">Добавить пользователя</a></li>
							<li><a class="dropdown-item" href="/admin/orderstatus/add">Добавить статус заказа</a></li>
							<li><a class="dropdown-item" href="/admin/userlevel/add">Добавить уровень доступа</a></li>
							<li><hr class="dropdown-divider"></li>
							<li><h6 class="dropdown-header">Отчётность</h6></li>
							<li><a class="dropdown-item" href="/admin/report">Запросы и отчёты</a></li>
							<li><a class="dropdown-item" href="/admin/report/export?type=orders">Экспорт отчёта в MS Excel (.xlsx)</a></li>
							<li><hr class="dropdown-divider"></li>
							<li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#helpModal">Справка</a></li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/order">Заказы</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/catalog">Костюмы</a>
					</li>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="dictsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							Справочники
						</a>
						<ul class="dropdown-menu" aria-labelledby="dictsDropdown">
							<li><a class="dropdown-item" href="/admin/category">Категории</a></li>
							<li><a class="dropdown-item" href="/admin/theme">Тематики</a></li>
							<li><a class="dropdown-item" href="/admin/size">Размеры</a></li>
							<li><a class="dropdown-item" href="/admin/orderstatus">Статусы заказов</a></li>
							<li><a class="dropdown-item" href="/admin/userlevel">Уровни доступа</a></li>
						</ul>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/user">Пользователи</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/admin/report">Отчёты</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/home">На сайт</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="/user/logout">Выйти</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>

	<!-- Модальное окно «Справка» -->
	<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="helpModalLabel">Справка о программном обеспечении</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
				</div>
				<div class="modal-body">
					<p><strong>Наименование ПО:</strong> ClownMVC — Информационная система учёта для магазина по аренде карнавальных костюмов</p>
					<p><strong>Тема курсовой работы:</strong> Разработка информационной системы учёта для магазина по аренде карнавальных костюмов</p>
					<p><strong>Дисциплина:</strong> Программная инженерия</p>
					<p><strong>Учебное заведение:</strong> ФГБОУ ВО «Сибирский государственный индустриальный университет» (СибГИУ), кафедра прикладных информационных технологий и программирования</p>
					<p><strong>Автор:</strong> Горбатых Никита Андреевич, гр. ИВТ-222</p>
					<p><strong>Руководитель:</strong> к.т.н., доцент Н.Б. Бабичева</p>
					<hr>
					<h6>Функциональность программного обеспечения:</h6>
					<ul>
						<li>Управление всеми таблицами базы данных (добавление, редактирование, удаление записей с контролем корректности ввода): заказы, состав заказов, костюмы, категории, тематики, размеры, статусы заказов, пользователи и уровни доступа.</li>
						<li>Многопользовательский режим с аутентификацией и разграничением прав доступа (Администратор, Менеджер, Клиент).</li>
						<li>Поиск и фильтрация данных по реквизитам в таблицах каталога, заказов и пользователей.</li>
						<li>Выполнение аналитических запросов к БД (простой, параметризованный, многотабличный JOIN) и формирование отчётов с выгрузкой в MS Excel (<code>.xlsx</code>).</li>
					</ul>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
				</div>
			</div>
		</div>
	</div>