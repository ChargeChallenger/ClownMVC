<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<input type="hidden" name="goodid" id="goodid" value="<?= $_GET['id'] ?>">
		<h1 class="mb-3"><?= $data['catalog']['name'] ?></h1>
		<div class="row">
			<div class="col-5">
				<img src="../..<? if ($data['catalog']['imgpath'] == "default") echo '/images/stock-item.png';
												else echo $data['catalog']['imgpath'] ?>" class="img-fluid rounded" alt="...">
			</div>
			<div class="col-7">
				<div class="card py-3 px-4">
					<h3>Категория: <?= $data['category']['categoryname'] ?></h3>
					<h3>Тематика: <?= $data['theme']['name'] ?></h3>
					<p><?= $data['catalog']['description'] ?></p>
					<h4 class="mb-3">Стоимость: <?= $data['catalog']['tariff'] ?> руб\сут</h4>
					<? if (!$data['isincart']) : ?>
						<button class="btn btn-success" onclick="addToCart()">Добавить к аренде</button>
					<? else : ?>
						<a class="btn btn-primary" href="/cart">Уже в корзине. Перейти в корзину.</a>
					<? endif; ?>
				</div>
			</div>
		</div>

	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>