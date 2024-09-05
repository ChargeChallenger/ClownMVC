<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<h1 class="mb-3">Корзина</h1>
		<? if (!empty($_SESSION['cart'])) : ?>
			<div class="row">
				<div class="col-8 ">
					<? $sum = 0; ?>
					<? $i = 1; ?>
					<? foreach ($_SESSION['cart'] as $cartitem) : ?>
						<? $catalog = new CatalogModel; ?>
						<? $catalogdata = $catalog->getByID($cartitem['id']) ?>
						<? $sum += $catalogdata['tariff'] ?>
						<div class="card py-3 px-4 mb-1 hstack align-items-center" id="cart<?= $cartitem['id'] ?>">
							<div class="col-auto">
								<?= $i ?>.
							</div>
							<div class="col-auto mx-2">
								<?= $catalogdata['name'] ?>
							</div>
							<div class="col-auto mx-3">
								Стоимость: <?= $catalogdata['tariff'] ?> ₽
							</div>
							<div class="col-auto">
								<button type="button" class="btn btn-danger" onclick="removeFromCart(<?= $cartitem['id'] ?>)">Удалить</button>
							</div>
						</div>
						<? $i += 1; ?>
					<? endforeach; ?>
				</div>
				<div class="col-4">
					<div class="card py-3 px-4">
						<h3>
							Суммарная стоимость: <?= $sum ?> ₽
						</h3>
						<a href="/order/" class="btn btn-success">Перейти к оформлению</a>
					</div>
				</div>
			</div>
		<? else : ?>
			<h5>Здесь пока пусто</h5>
		<? endif; ?>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>