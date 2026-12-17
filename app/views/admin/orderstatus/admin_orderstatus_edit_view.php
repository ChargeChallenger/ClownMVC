<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-md-6 mt-3">
		<h1>Редактирование статуса заказа</h1>
		<?php if (!empty($data['error'])) : ?>
			<div class="alert alert-danger"><?= htmlspecialchars($data['error']) ?></div>
		<?php endif; ?>
		<div class="card mt-3">
			<div class="card-body">
				<form action="/admin/orderstatus/edit" method="post">
					<input type="hidden" name="id" value="<?= (int)$data['statusItem']['id'] ?>">
					<div class="mb-3">
						<label for="nameInput" class="form-label">Системное имя</label>
						<input type="text" name="name" class="form-control" id="nameInput" value="<?= htmlspecialchars($data['statusItem']['name']) ?>" required maxlength="100">
					</div>
					<div class="mb-3">
						<label for="displayInput" class="form-label">Отображаемое название</label>
						<input type="text" name="displayname" class="form-control" id="displayInput" value="<?= htmlspecialchars($data['statusItem']['displayname']) ?>" required maxlength="150">
					</div>
					<div class="mb-3">
						<label for="badgeSelect" class="form-label">Стиль бейджа</label>
						<?php $badges = ['badge-light-blue' => 'Голубой', 'badge-orange' => 'Оранжевый', 'badge-teal' => 'Бирюзовый', 'badge-blue' => 'Синий', 'badge-green' => 'Зелёный', 'badge-red' => 'Красный', 'badge-purple' => 'Фиолетовый', 'badge-gray' => 'Серый']; ?>
						<select name="badgeclass" id="badgeSelect" class="form-select">
							<?php foreach ($badges as $cls => $label) : ?>
								<option value="<?= $cls ?>" <?= $data['statusItem']['badgeclass'] === $cls ? 'selected' : '' ?>><?= $label ?> (<?= $cls ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label for="colorInput" class="form-label">Цвет (HEX)</label>
						<input type="color" name="color" class="form-control form-control-color" id="colorInput" value="<?= htmlspecialchars($data['statusItem']['color'] ?: '#add8e6') ?>">
					</div>
					<div class="mb-3 form-check">
						<input type="checkbox" class="form-check-input" name="status" id="statusCheck" <?= $data['statusItem']['status'] == 1 ? 'checked' : '' ?>>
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
