<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Список пользователей</h1>
		<a type="button" class="btn btn-success my-2" href="/admin/user/add">Добавить пользователя</a>
	</div>
	<form method="get" action="/admin/user" class="row g-2 my-3">
		<div class="col-md-5">
			<input type="text" name="q" class="form-control" placeholder="Поиск по имени, фамилии, email или телефону..." value="<?= htmlspecialchars($data['filter']['q'] ?? '') ?>">
		</div>
		<div class="col-md-4">
			<select name="userlevel" class="form-select">
				<option value="0">Все уровни доступа</option>
				<?php foreach ($data['userlevel'] as $lvl) : ?>
					<option value="<?= (int)$lvl['id'] ?>" <?= ((int)($data['filter']['userlevel'] ?? 0) === (int)$lvl['id']) ? 'selected' : '' ?>><?= htmlspecialchars($lvl['levelname']) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="col-md-3 d-flex gap-1">
			<button type="submit" class="btn btn-primary w-100">Найти</button>
			<a href="/admin/user" class="btn btn-outline-secondary">Сброс</a>
		</div>
	</form>
	<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">ID</th>
				<th scope="col">Имя и Фамилия</th>
				<th scope="col">Номер телефона</th>
				<th scope="col">Доступ</th>
				<th scope="col">Действия</th>
			</tr>
		</thead>
		<tbody>
			<? foreach ($data['users'] as $user) { ?>
				<tr>
					<th scope="row"><?= $user['id'] ?></th>
					<td><?= $user['name'] . " " . $user['surname'] ?></td>
					<td><?= $user['number'] ?></td>
					<td>
						<? foreach ($data['userlevel'] as $level) { ?>
							<? if ($level['id'] == $user['userlevel']) { ?>
								<?= $level['levelname'] ?>
							<? } ?>
						<? } ?>
					</td>
					<td>
						<a type="button" class="btn btn-warning btn-sm" href="/admin/user/edit/?id=<?= $user['id'] ?>">Изменить</a>
						<a type="button" class="btn btn-danger btn-sm" href="/admin/user/delete/?id=<?= $user['id'] ?>">Удалить</a>
					</td>
				</tr>
			<? } ?>

		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>