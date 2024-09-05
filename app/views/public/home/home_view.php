<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div id="headwrap">
	<div class="container">
		<div class="row centered">
			<div class="col-md-6 offset-md-3">
				<h1>ClownMVC</h1>
				<h2>Карнавальные костюмы</h2>
			</div>
		</div>
	</div>
</div>
<div class="container mt-3">
	<div class="row">
		<div class="col-10">
			<h1>Новые поступления</h1>
		</div>
		<div class="col-2">
			<a class="btn btn-light " style="width: 100%;" href="/catalog">Посмотреть еще</a>
		</div>
	</div>

	<div class="row row-cols-5 row-cols-md-4 row-cols-sm-9 g-4">
		<? foreach ($data['catalogrecent'] as $catalog) {
			include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/good_card.php'; ?>
		<? } ?>
	</div>
</div>
<div class="container mt-3">
	<div class="row">
		<div class="col-10">
			<h1>Популярное</h1>
		</div>
		<div class="col-2">
			<a class="btn btn-light " style="width: 100%;" href="/catalog">Посмотреть еще</a>
		</div>
	</div>

	<div class="row row-cols-5 row-cols-md-4 row-cols-sm-8 g-4">
		<? foreach ($data['catalogpopular'] as $catalog) {
			include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/good_card.php'; ?>
		<? } ?>

	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>