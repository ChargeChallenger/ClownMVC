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
			<div class="card py-3 px-4">
				<h2>Информация о заказах</h2>
				<ol class="list-group">
					<? echo '<pre>' ?>
					<? var_dump($data['orderData']) ?>
					<? echo '</pre>' ?>
					<? foreach ($data['orderData'] as $orderItem): ?>
						<li class="list-group-item d-flex justify-content-between align-items-start">
							<div class="ms-2 me-auto">
								<div class="fw-bold"><?= $orderItem['data']['id'] ?></div>
								<?= $orderItem['data']['date'] ?>
							</div>
							<span class="badge bg-primary rounded-pill"><?= $orderItem['data']['status'] ?></span>
							<span class="badge bg-green rounded-pill"><?= $orderItem['data']['totalcost'] ?></span>
						</li>
						<? foreach ($orderItem['detail'] as $detailItem): ?>
							<li class="list-group-item d-flex justify-content-between align-items-start">
								<div class="ms-2 me-auto">
									<div class="fw-bold">Subheading</div>
									Cras justo odio
								</div>
								<span class="badge bg-primary rounded-pill">14</span>
							</li>
						<? endforeach; ?>
					<? endforeach; ?>
				</ol>
			</div>
		</div>
	</div>


</div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>