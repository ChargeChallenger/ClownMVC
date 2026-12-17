<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-md-6 mt-3">
		<h1>Добавление статуса заказа</h1>
		<?php if (!empty($data['error'])) : ?>
			<div class="alert alert-danger"><?= htmlspecialchars($data['error']) ?></div>
		<?php endif; ?>
		<div class="card mt-3">
			<div class="card-body">
				<form action="/admin/orderstatus/add" method="post">
					<div class="mb-3">
						<label for="nameInput" class="form-label">Системное имя (латиницей)</label>
						<input type="text" name="name" class="form-control" id="nameInput" required maxlength="100">
					</div>
					<div class="mb-3">
						<label for="displayInput" class="form-label">Отображаемое название</label>
						<input type="text" name="displayname" class="form-control" id="displayInput" required maxlength="150">
					</div>
					<div class="mb-3">
						<label for="badgeSelect" class="form-label">Стиль бейджа</label>
						<select name="badgeclass" id="badgeSelect" class="form-select">
							<option value="badge-light-blue">Голубой (badge-light-blue)</option>
							<option value="badge-orange">Оранжевый (badge-orange)</option>
							<option value="badge-teal">Бирюзовый (badge-teal)</option>
							<option value="badge-blue">Синий (badge-blue)</option>
							<option value="badge-green">Зелёный (badge-green)</option>
							<option value="badge-red">Красный (badge-red)</option>
							<option value="badge-purple">Фиолетовый (badge-purple)</option>
							<option value="badge-gray">Серый (badge-gray)</option>
						</select>
					</div>
					<div class="mb-3">
						<label for="colorInput" class="form-label">Цвет (HEX)</label>
						<input type="color" name="color" class="form-control form-control-color" id="colorInput" value="#add8e6">
					</div>
					<div class="mb-3 form-check">
						<input type="checkbox" class="form-check-input" name="status" id="statusCheck" checked>
						<label class="form-check-label" for="statusCheck">Активен</label>
					</div>
					<button type="submit" class="btn btn-primary">Сохранить</button>
					<a href="/admin/orderstatus" class="btn btn-secondary">Отмена</a>
				</form>
			</div>
		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>
