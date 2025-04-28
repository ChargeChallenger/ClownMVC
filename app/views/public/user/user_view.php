<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>
<div class="headpadding">
	<div class="row justify-content-center">
		<div class="col-md-10 col-sm-12">
			<div class="card py-3 px-4 mb-2">
				<div class="row justify-content-between">
					<div class="col-6">
						<h1>Привет, <?= $_SESSION['username'] ?>!</h1>
					</div>
					<div class="col-<? if ($_SESSION['userlevel'] < 3) echo 3;
													else echo 2; ?> align-self-center">
						<div class="row">
							<? if ($_SESSION['userlevel'] < 3) : ?>
								<div class="col">
									<a href="/admin" class="btn btn-primary" style="width: 100%;">Админ-панель</a>
								</div>
							<? endif; ?>
							<div class="col">
								<a href="/user/logout" class="btn btn-danger" style="width: 100%;">Выйти из профиля</a>
							</div>
						</div>

					</div>

				</div>

			</div>
			<? if (isset($_SESSION['change_your_pass_notification'])): ?>
				<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75">Вместе с Вашим заказом также создан профиль на этом сайте. Рекомендуется поменять пароль в настройках профиля, чтобы в следующий раз вы смогли зайти на сайт и отследить ваши заказы.</div>
			<? unset($_SESSION['change_your_pass_notification']);
			endif; ?>
			<? if (isset($_SESSION['differentpasswords'])): ?>
				<div class="my-3 p-1 border border-3 rounded centered border-danger bg-danger p-2 text-white bg-opacity-75">Пароль не был изменен, так как второй пароль не соответствовал первому.</div>
			<? unset($_SESSION['differentpasswords']);
			endif; ?>
			<? if (isset($_SESSION['infoupdated'])): ?>
				<div class="my-3 p-1 border border-3 rounded centered border-success bg-success p-2 text-white bg-opacity-75">Данные успешно изменены</div>
			<? unset($_SESSION['infoupdated']);
			endif; ?>
			<? if (isset($_SESSION['newpassword'])): ?>
				<div class="my-3 p-1 border border-3 rounded centered border-success bg-success p-2 text-white bg-opacity-75">Пароль успешно обновлен</div>
			<? unset($_SESSION['newpassword']);
			endif; ?>
			<div class="card py-3 px-4 mb-2">
				<h2 class="mb-3">Информация о заказах</h2>
				<ol class="list-group">
					<? echo '<pre>' ?>
					<? var_dump($data['orderData']) ?>
					<? echo '</pre>' ?>
					<? foreach ($data['orderData'] as $orderItem): ?>
						<li class="list-group-item d-flex justify-content-between align-items-start">
							<div class="ms-2 me-auto">
								<div class="fw-bold">Заказ №<?= $orderItem['data']['id'] ?> от <?= $orderItem['data']['date'] ?></div>
							</div>
							<? foreach ($data['orderStatus'] as $status) : ?>
								<? if ($status['id'] == $orderItem['data']['status']): ?>
									<span class="badge <?= $status['badgeclass'] ?> rounded-pill mx-1"><?= $status['displayname'] ?></span>
									<? break; ?>
								<? endif; ?>
							<? endforeach; ?>
							<span class="badge bg-success rounded-pill"><?= $orderItem['data']['totalcost'] ?> ₽</span>
						</li>
						<? $i = 1;
						foreach ($orderItem['detail'] as $detailItem): ?>
							<li class="list-group-item d-flex justify-content-between align-items-start">
								<div class="ms-2 me-auto">
									<? if (!empty($detailItem['costumeInfo'])): ?>
										<div class="fw-bold"><?= $i ?>. <a href="/catalog/detail/?id=<?= $detailItem['costumeInfo']['id'] ?>"><?= $detailItem['costumeInfo']['name'] ?></a></div>
									<? else: ?>
										<div class="fw-bold">Данных о костюме больше нет в базе</div>
									<? endif; ?>
									Аренда с <?= $detailItem['linkedInfo']['datestart'] ?> по <?= $detailItem['linkedInfo']['dateend'] ?>
								</div>
								<span class="badge bg-primary rounded-pill mx-1">Тариф: <?= $detailItem['costumeInfo']['tariff'] ?> ₽</span>
								<span class="badge bg-success rounded-pill">Итог: <?= $detailItem['linkedInfo']['cost'] ?> ₽</span>
							</li>
						<? $i++;
						endforeach; ?>
					<? endforeach; ?>
				</ol>
			</div>
			<div class="card py-3 px-4">
				<h2>Информация о пользователе </h2>
				<div class="row">
					<div class="col">
						<h4>Изменить личную информацию</h4>
						<form action="/user/user_info_update/" method="post">
							<div class="mb-3">
								<label for="exampleInputEmail1" class="form-label">Имя</label>
								<input type="text" name="username" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?= $data['userData']['name'] ?>">
							</div>
							<div class="mb-3">
								<label for="exampleInputEmail1" class="form-label">Фамилия</label>
								<input type="text" name="surname" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?= $data['userData']['surname'] ?>">
							</div>
							<div class="mb-3">
								<label for="exampleInputEmail1" class="form-label">Почта</label>
								<input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?= $data['userData']['email'] ?>">
							</div>
							<div class="mb-3">
								<label for="exampleInputEmail1" class="form-label">Номер телефона</label>
								<input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?= $data['userData']['number'] ?>">
							</div>
							<button type="submit" name="phone" class="btn btn-success">Сохранить</button>
						</form>
					</div>
					<div class="col">
						<h4>Изменить пароль</h4>
						<form action="/user/user_password_update/" method="post">
							<div class="mb-3">
								<label for="exampleInputEmail1" class="form-label">Пароль</label>
								<input type="password" name="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
							</div>
							<div class="mb-3">
								<label for="exampleInputPassword1" class="form-label">Повторите пароль</label>
								<input type="password" name="passwordrepeat" class="form-control" id="exampleInputPassword1">
							</div>
							<button type="submit" class="btn btn-success">Сохранить</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>


</div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>