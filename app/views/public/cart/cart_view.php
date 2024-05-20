<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<h1 class="mb-3">Корзина</h1>
		<div class="row">
			<div class="col-8 ">
				<? for ($i = 0; $i < 10; $i++) : ?>
					<div class="card py-3 px-4 mb-1 hstack align-items-center">
						<div class="col-auto">
							<?= $i + 1 ?>.
						</div>
						<div class="col-auto">
							<h5>Элемент корзины</h5>
						</div>
						<div class="col-auto">
							<div class="input-group">
								<span class="input-group-text" id="basic-addon1">Количество</span>
								<input type="number" class="form-control" aria-label="Username" aria-describedby="basic-addon1">
							</div>
						</div>
						<div class="col-auto">
							<a href="#" class="btn btn-danger">Удалить</a>
						</div>
					</div>
				<? endfor; ?>
			</div>
			<div class="col-4">
				<div class="card py-3 px-4">
					<h3>
						Суммарная стоимость:
					</h3>
					<a href="/order/" class="btn btn-success">Перейти к оформлению</a>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>