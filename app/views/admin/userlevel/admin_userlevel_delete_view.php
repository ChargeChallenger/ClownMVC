<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-md-6 mt-3">
		<h1>Удаление уровня доступа</h1>
		<div class="card mt-3">
			<div class="card-body">
				<?php if (!empty($data['check'])) : ?>
					<div class="alert alert-warning">
						Невозможно удалить уровень доступа «<?= htmlspecialchars($data['level']['levelname']) ?>», так как к нему привязаны пользователи.
					</div>
					<a href="/admin/userlevel" class="btn btn-secondary">Назад</a>
				<?php else : ?>
					<p>Вы действительно хотите удалить уровень доступа «<strong><?= htmlspecialchars($data['level']['levelname']) ?></strong>»?</p>
					<form action="/admin/userlevel/delete" method="post">
						<input type="hidden" name="id" value="<?= (int)$data['level']['id'] ?>">
						<button type="submit" name="delete" value="1" class="btn btn-danger">Удалить</button>
						<a href="/admin/userlevel" class="btn btn-secondary">Отмена</a>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>
