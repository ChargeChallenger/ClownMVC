<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<h1 class="mb-3">Оформление заказа</h1>
		<form action="/order/finalize" method="post">
			<div class="row">
				<? if (!Auth::check()) : ?>
					<div class="col-6">
						<div class="card mb-2 py-3 px-4">
							<h2>
								Данные о клиенте
							</h2>
							<div class="mb-3">
								<label for="exampleInputPassword1" class="form-label">Фамилия</label>
								<input type="text" name="clientSurname" class="form-control" id="exampleInputPassword1">
							</div>
							<div class="mb-3">
								<label for="exampleInputPassword1" class="form-label">Имя</label>
								<input type="text" name="clientName" class="form-control" id="exampleInputPassword1">
							</div>
							<div class="mb-3">
								<label for="exampleInputPassword1" class="form-label">Номер телефона</label>
								<input type="text" name="clientPhone" class="form-control" id="exampleInputPassword1">
							</div>
							<div class="mb-3">
								<label for="exampleInputPassword1" class="form-label">Почта</label>
								<input type="text" name="clientEmail" class="form-control" id="exampleInputPassword1">
							</div>
						</div>
					</div>
				<? endif; ?>
				<div class="col-6">
					<div class="card mb-2 py-3 px-4">
						<h2 class="mb-4">
							Информация о заказе
						</h2>
						<ol class="list-group list-group-numbered">
							<? $sum = 0; ?>
							<? $i = 1; ?>
							<? foreach ($_SESSION['cart'] as $cartitem) : ?>
								<? $catalog = new CatalogModel; ?>
								<? $catalogdata = $catalog->getByID($cartitem['id']) ?>
								<? $sum += $catalogdata['tariff'] ?>
								<li class="list-group-item d-flex justify-content-between align-items-start">
									<div class="ms-2 me-auto">
										<div class="fw-bold"><?= $catalogdata['name'] ?></div>
									</div>
									<input type="hidden" class="tariff" value=<?= $catalogdata['tariff'] ?>>
									<span class="badge bg-success rounded-pill"><?= $catalogdata['tariff'] ?> ₽</span>
								</li>
							<? endforeach; ?>
						</ol>
					</div>
				</div>
				<div class="col-6">
					<div class="card mb-2 py-3 px-4">
						<h2>
							Место выдачи и время аренды
						</h2>
						<div class="mb-3">
							<label for="exampleInputPassword1" class="form-label">Адрес</label>
							<input type="text" name="destinationAddress" class="form-control" id="exampleInputPassword1">
						</div>
						<div class="mb-3">
							<label for="exampleInputPassword1" class="form-label">Дата начала аренды</label>
							<input type="date" id="dateStart" name="dateStart" class="form-control" id="exampleInputPassword1" onchange="updateResultSum()">
						</div>
						<div class="mb-3">
							<label for="exampleInputPassword1" class="form-label">Дата окончания аренды</label>
							<input type="date" id="dateEnd" name="dateEnd" class="form-control" id="exampleInputPassword1" onchange="updateResultSum()">
						</div>
					</div>
				</div>
				<div class="col-6">
					<div class="card mb-2 py-3 px-4">
						<h2>
							Итог
						</h2>
						<h4>Количество дней аренды: <span class="badge bg-primary rounded-pill" id="resultDays">Выберите даты</span></h4>
						<h4>Итоговая сумма: <span class="badge bg-success rounded-pill" id="resultSum">Выберите даты</span></h4>
					</div>
				</div>
			</div>
			<button type="submit" class="btn btn-success">Продолжить</button>
		</form>


	</div>
</div>
<script>

</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>