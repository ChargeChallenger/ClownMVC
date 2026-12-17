<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Уровни доступа пользователей</h1>
		<a class="btn btn-success my-2" href="/admin/userlevel/add">Добавить уровень доступа</a>
	</div>
	<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">ID</th>
				<th scope="col">Название уровня доступа</th>
				<th scope="col">Действия</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($data['levels'] as $level) : ?>
				<tr>
					<th scope="row"><?= (int)$level['id'] ?></th>
					<td><?= htmlspecialchars($level['levelname']) ?></td>
					<td>
						<a class="btn btn-warning btn-sm" href="/admin/userlevel/edit?id=<?= (int)$level['id'] ?>">Изменить</a>
						<a class="btn btn-danger btn-sm" href="/admin/userlevel/delete?id=<?= (int)$level['id'] ?>">Удалить</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>
