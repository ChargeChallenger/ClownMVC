<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<h1 class="mb-3">Оформление заказа</h1>
		<? if (!Auth::check()) : ?>
			<div class="card mb-2 py-3 px-4">
				<h2>
					Данные о клиенте
				</h2>

			</div>
		<? endif; ?>
		<div class="card mb-2 py-3 px-4">
			<h2>
				Информация о заказе
			</h2>

		</div>
		<div class="card mb-2 py-3 px-4">
			<h2>
				Место выдачи
			</h2>

		</div>
		<div class="card mb-2 py-3 px-4">
			<h2>
				Информация о заказе
			</h2>

		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>