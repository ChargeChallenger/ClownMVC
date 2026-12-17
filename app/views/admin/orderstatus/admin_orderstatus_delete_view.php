<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-md-6 mt-3">
		<h1>Удаление статуса заказа</h1>
		<div class="card mt-3">
			<div class="card-body">
				<?php if (!empty($data['check'])) : ?>
					<div class="alert alert-warning">
						Невозможно удалить статус «<?= htmlspecialchars($data['statusItem']['displayname']) ?>», так как он используется в существующих заказах.
					</div>
					<a href="/admin/orderstatus" class="btn btn-secondary">Назад</a>
				<?php else : ?>
					<p>Вы действительно хотите удалить статус «<strong><?= htmlspecialchars($data['statusItem']['displayname']) ?></strong>»?</p>
					<form action="/admin/orderstatus/delete" method="post">
						<input type="hidden" name="id" value="<?= (int)$data['statusItem']['id'] ?>">
						<button type="submit" name="delete" value="1" class="btn btn-danger">Удалить</button>
						<a href="/admin/orderstatus" class="btn btn-secondary">Отмена</a>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>
