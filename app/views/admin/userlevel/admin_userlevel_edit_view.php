<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-md-6 mt-3">
		<h1>Редактирование уровня доступа</h1>
		<?php if (!empty($data['error'])) : ?>
			<div class="alert alert-danger"><?= htmlspecialchars($data['error']) ?></div>
		<?php endif; ?>
		<div class="card mt-3">
			<div class="card-body">
				<form action="/admin/userlevel/edit" method="post">
					<input type="hidden" name="id" value="<?= (int)$data['level']['id'] ?>">
					<div class="mb-3">
						<label for="levelInput" class="form-label">Название уровня доступа</label>
						<input type="text" name="levelname" class="form-control" id="levelInput" value="<?= htmlspecialchars($data['level']['levelname']) ?>" required maxlength="100">
					</div>
					<button type="submit" class="btn btn-primary">Сохранить</button>
					<a href="/admin/userlevel" class="btn btn-secondary">Отмена</a>
				</form>
			</div>
		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>
