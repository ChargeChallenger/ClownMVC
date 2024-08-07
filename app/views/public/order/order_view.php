<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<h1 class="mb-3">Оформление заказа</h1>
		<form action="">
			<div class="row">
				<? if (!Auth::check()) : ?>
					<div class="col-6">
						<div class="card mb-2 py-3 px-4">
							<h2>
								Данные о клиенте
							</h2>

						</div>
					</div>
				<? endif; ?>
				<div class="col-6">
					<div class="card mb-2 py-3 px-4">
						<h2>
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
							<input type="text" class="form-control" id="exampleInputPassword1">
						</div>
						<div class="mb-3">
							<label for="exampleInputPassword1" class="form-label">Дата</label>
							<input type="text" class="form-control" id="exampleInputPassword1">
						</div>
					</div>
				</div>
				<div class="col-6">
					<div class="card mb-2 py-3 px-4">
						<h2>
							Итог
						</h2>

					</div>
				</div>
			</div>
			<button type="submit" class="btn btn-success">Продолжить</button>
		</form>


	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>