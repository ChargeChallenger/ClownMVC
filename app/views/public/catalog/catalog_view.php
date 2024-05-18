<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<h1 class="mb-3">Каталог</h1>
		<div class="row-md-2 row">
			<div class="col-2">
				<div class="card">
					<p>параметры</p>
				</div>

			</div>
			<div class="col-10">
				<div class="row">
					<? foreach ($data['catalog'] as $catalog) {
						require  $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/good_card.php' ?>
					<? } ?>
				</div>
			</div>
		</div>

	</div>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>