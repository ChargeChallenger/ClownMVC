<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Список категорий</h1>
		<a type="button my-4" class="btn btn-success" href="/admin/category/add">Добавить категорию</a>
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
			<? foreach ($data['categories'] as $category) { ?>
				<tr>
					<th scope="row"><?= $category['id'] ?></th>
					<td><?= $category['categoryname'] ?></td>
					<td>
						<? if ($category['status'] == 1) { ?>
							<span class="badge text-bg-success">Включено</span>
						<? } else { ?>
							<span class="badge text-bg-danger">Отключено</span>
						<? } ?>
					</td>
					<td>
						<a type="button" class="btn btn-warning btn-sm" href="/admin/category/edit/?id=<?= $category['id'] ?>">Изменить</a>
						<a type="button" class="btn btn-danger btn-sm" href="/admin/category/delete/?id=<?= $category['id'] ?>">Удалить</a>
					</td>
				</tr>
			<? } ?>

		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>