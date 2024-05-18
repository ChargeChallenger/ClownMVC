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

					</div>
				<? endfor; ?>
			</div>
			<div class="col-4">
				<div class="card">
					<h3>
						Суммарная стоимость:
					</h3>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>