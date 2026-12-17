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
					<?php
						$sizes = $data['sizes'] ?? [];
						$hasAvailableSize = false;
						foreach ($sizes as $s) {
							if ((int)$s['quantity'] > 0) {
								$hasAvailableSize = true;
								break;
							}
						}
					?>
					<?php if (!empty($sizes)) : ?>
						<div class="mb-3">
							<label for="sizeid" class="form-label fw-semibold">Выберите размер:</label>
							<select class="form-select" id="sizeid" name="sizeid">
								<?php foreach ($sizes as $s) : ?>
									<?php $avail = (int)$s['quantity'] > 0; ?>
									<option value="<?= (int)$s['idsize'] ?>" <?= !$avail ? 'disabled' : '' ?>>
										<?= htmlspecialchars($s['sizename']) ?> (<?= (int)$s['sizenumberlow'] ?>–<?= (int)$s['sizenumberhigh'] ?>) — <?= $avail ? ('в наличии: ' . (int)$s['quantity'] . ' шт.') : 'нет в наличии' ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					<?php endif; ?>
					<? if (!$data['isincart']) : ?>
						<?php if (!empty($sizes) && !$hasAvailableSize) : ?>
							<button class="btn btn-secondary" disabled>Нет доступных размеров в наличии</button>
						<?php else : ?>
							<button class="btn btn-success" onclick="addToCart()">Добавить к аренде</button>
						<?php endif; ?>
					<? else : ?>
						<a class="btn btn-primary" href="/cart">Уже в корзине. Перейти в корзину.</a>
					<? endif; ?>
				</div>
			</div>
		</div>

	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>