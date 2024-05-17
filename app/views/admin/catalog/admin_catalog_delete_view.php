<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-6 mt-3">
		<h1 class="me-2">Удаление костюма</h1>
		<div class="card mt-3">
			<div class="card-body">
				<? if ($data['check'] == 1) { ?>
					<div class="mb-3">
						<label for="nameInput" class="form-label">У костюма есть дочерние элементы (заказы). Удалить категорию невозможно. Вы можете отключить костюм через Изменение.</label>
					</div>
					<a class="btn btn-primary" href="/admin/catalog">Вернуться на список категорий</a>
				<? } else { ?>
					<form action="/admin/catalog/delete" method="post">
						<input type="hidden" name="delete" value="delete">
						<input type="hidden" name="id" value="<?= $_GET['id'] ?>">
						<div class="mb-3">
							<label for="nameInput" class="form-label">Вы уверены, что хотите удалить костюм?</label>
						</div>
						<button type="submit" class="btn btn-danger">Удалить</button>
						<a class="btn btn-primary" href="/admin/catalog">Вернуться на список костюмов</a>
					</form>
				<? } ?>
			</div>
		</div>
	</div>


</div>


<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>