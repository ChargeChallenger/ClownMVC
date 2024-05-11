<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>
<div class="headpadding">
	<div class="row justify-content-center">
		<div class="col-md-6 col-sm-10">
			<div class="card py-3 px-4">
				<form>
					<h1>Вход в профиль</h1>
					<div class="mb-3">
						<label for="exampleInputEmail1" class="form-label">Электронная почта</label>
						<input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
					</div>
					<div class="mb-3">
						<label for="exampleInputPassword1" class="form-label">Пароль</label>
						<input type="password" class="form-control" id="exampleInputPassword1">
					</div>
					<button type="submit" class="btn btn-success">Войти</button>
				</form>
				<p class="mt-4">Если у Вас не аккаунта, то вы можете <a href="/user/registration">зарегистрироваться</a></p>
			</div>
		</div>
	</div>


</div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>