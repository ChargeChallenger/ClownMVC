<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Список размеров</h1>
		<a type="button my-4" class="btn btn-success" href="/admin/category/add">Добавить размер</a>
	</div>
	<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">ID</th>
				<th scope="col">Название</th>
				<th scope="col">Размер</th>
				<th scope="col">Действия</th>
			</tr>
		</thead>
		<tbody>
			<? foreach ($data['size'] as $size) { ?>
				<tr>
					<th scope="row"><?= $size['id'] ?></th>
					<td><?= $size['sizename'] ?></td>
					<td>
						<?= $size['sizenumberlow'] ?> - <?= $size['sizenumberhigh'] ?>
					</td>
					<td>
						<a type="button" class="btn btn-warning btn-sm" href="/admin/category/edit/?id=<?= $size['id'] ?>">Изменить</a>
						<a type="button" class="btn btn-danger btn-sm" href="/admin/category/delete/?id=<?= $size['id'] ?>">Удалить</a>
					</td>
				</tr>
			<? } ?>
		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>