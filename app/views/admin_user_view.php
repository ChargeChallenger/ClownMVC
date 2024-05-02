<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Список пользователей</h1>
		<button type="button my-4" class="btn btn-success">Добавить пользователя</button>
	</div>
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
						<button type="button" class="btn btn-warning btn-sm">Изменить</button>
						<button type="button" class="btn btn-danger btn-sm">Удалить</button>
					</td>
				</tr>
			<? } ?>

		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>