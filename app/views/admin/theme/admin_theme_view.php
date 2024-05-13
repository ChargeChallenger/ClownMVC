<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Список тематик</h1>
		<a type="button my-4" class="btn btn-success" href="/admin/theme/add">Добавить тематику</a>
	</div>
	<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">ID</th>
				<th scope="col">Название</th>
				<th scope="col">Статус</th>
				<th scope="col">Действия</th>
			</tr>
		</thead>
		<tbody>
			<? foreach ($data['themes'] as $theme) { ?>
				<tr>
					<th scope="row"><?= $theme['id'] ?></th>
					<td><?= $theme['name'] ?></td>
					<td>
						<? if ($theme['status'] == 1) { ?>
							<span class="badge text-bg-success">Включено</span>
						<? } else { ?>
							<span class="badge text-bg-danger">Отключено</span>
						<? } ?>
					</td>
					<td>
						<a type="button" class="btn btn-warning btn-sm" href="/admin/theme/edit/?id=<?= $theme['id'] ?>">Изменить</a>
						<a type="button" class="btn btn-danger btn-sm" href="/admin/theme/delete/?id=<?= $theme['id'] ?>">Удалить</a>
					</td>
				</tr>
			<? } ?>

		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>