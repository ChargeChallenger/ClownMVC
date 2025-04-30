<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>
<div class="headpadding">
	<div class="row justify-content-center">
		<div class="col-md-4 col-sm-8">
			<div class="card py-3 px-4">
				<form action="/user/login" method="post">
					<input type="hidden" name="login" value="true">
					<h1>Вход в профиль</h1>
					<? if (isset($_SESSION['wronguser']) or isset($_SESSION['wrongpass'])) { ?>
						<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75"><? if (isset($_SESSION['wronguser'])) echo 'Такого пользователя не существует';
																																																												else echo 'Неверный пароль'; ?></div>
					<? unset($_SESSION['wronguser']);
						unset($_SESSION['wrongpass']);
					} ?>
					<? if (isset($_SESSION['alreadyRegistered'])) { ?>
						<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75">Пользователь с этим EMail уже зарегистрирован. Войдите в профиль</div>
					<? unset($_SESSION['alreadyRegistered']);
					} ?>
					<div class="mb-3">
						<label for="exampleInputEmail1" class="form-label">Электронная почта</label>
						<input type="email" class="form-control" name="email">
					</div>
					<div class="mb-3">
						<label for="exampleInputPassword1" class="form-label">Пароль</label>
						<input type="password" class="form-control" name="password">
					</div>
					<button type="submit" class="btn btn-success">Войти</button>
				</form>
				<p class="mt-4">Если у Вас нет аккаунта, то вы можете <a href="/user/registration">зарегистрироваться</a></p>
			</div>
		</div>
	</div>


</div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>