<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>
<div class="headpadding">
	<div class="row justify-content-center">
		<div class="col-md-4 col-sm-8">
			<div class="card py-3 px-4">
				<form action="/user/registration" method="post">
					<input type="hidden" name="registration" value="true">
					<h1>Регистрация</h1>
					<? if (isset($_SESSION['emptyname'])) { ?>
						<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75">Имя не задано</div>
					<?
						unset($_SESSION['emptyname']);
					} ?>
					<div class="mb-3">
						<label for="exampleInputEmail1" class="form-label">Имя</label>
						<input type="text" class="form-control" name="name">
					</div>
					<? if (isset($_SESSION['emptysurname'])) { ?>
						<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75">Фамилия не задана</div>
					<?
						unset($_SESSION['emptysurname']);
					} ?>
					<div class="mb-3">
						<label for="exampleInputEmail1" class="form-label">Фамилия</label>
						<input type="text" class="form-control" name="surname">
					</div>
					<? if (isset($_SESSION['phoneistaken'])) { ?>
						<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75">Номер телефона занят другим пользователем</div>
					<?
						unset($_SESSION['phoneistaken']);
					} ?>
					<div class="mb-3">
						<label for="exampleInputEmail1" class="form-label">Номер телефона</label>
						<input type="phone" class="form-control" name="phone">
					</div>
					<? if (isset($_SESSION['emailistaken'])) { ?>
						<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75">Электронная почта занята другим пользователем</div>
					<?
						unset($_SESSION['emailistaken']);
					} ?>
					<div class="mb-3">
						<label for="exampleInputEmail1" class="form-label">Электронная почта</label>
						<input type="email" class="form-control" name="email">
					</div>
					<? if (isset($_SESSION['differentpasswords'])) { ?>
						<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75">Пароли не совпадают</div>
					<?
						unset($_SESSION['differentpasswords']);
					} ?>
					<div class="mb-3">
						<label for="exampleInputPassword1" class="form-label">Пароль</label>
						<input type="password" class="form-control" name="password">
					</div>
					<div class="mb-3">
						<label for="exampleInputPassword1" class="form-label">Повторите пароль</label>
						<input type="password" class="form-control" name="passwordrepeat">
					</div>
					<button type="submit" class="btn btn-success">Создать профиль</button>
				</form>
				<p class="mt-4">Если у Вас есть аккаунт, то вы можете <a href="/user/login">войти</a></p>
			</div>
		</div>
	</div>


</div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>