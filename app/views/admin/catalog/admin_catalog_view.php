<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Каталог костюмов</h1>
		<a type="button my-4" class="btn btn-success" href="/admin/catalog/add">Добавить костюм</a>
	</div>
	<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">ID</th>
				<th scope="col">Название</th>
				<th scope="col">Категория</th>
				<th scope="col">Тематика</th>
				<th scope="col">Тариф</th>
				<th scope="col">Статус</th>
				<th scope="col">Действия</th>
			</tr>
		</thead>
		<tbody>
			<? foreach ($data['catalog'] as $catitem) : ?>
				<tr>
					<th scope="row"><?= $catitem['id'] ?></th>
					<td><?= $catitem['name'] ?></td>
					<td>
						<? foreach ($data['category'] as $category) { ?>
							<? if ($category['id'] == $catitem['categoryid']) { ?>
								<?= $category['categoryname'] ?>
							<? } ?>
						<? } ?>
					</td>
					<td>
						<? foreach ($data['theme'] as $theme) { ?>
							<? if ($theme['id'] == $catitem['themeid']) { ?>
								<?= $theme['name'] ?>
							<? } ?>
						<? } ?>
					</td>
					<td>
						<?= $catitem['tariff'] ?>
					</td>
					<td>
						<? if ($catitem['status'] == 1) { ?>
							<span class="badge text-bg-success">Включено</span>
						<? } else { ?>
							<span class="badge text-bg-danger">Отключено</span>
						<? } ?>
					</td>
					<td>
						<a type="button" class="btn btn-warning btn-sm" href="/admin/catalog/edit/?id=<?= $category['id'] ?>">Изменить</a>
						<a type="button" class="btn btn-danger btn-sm" href="/admin/catalog/delete/?id=<?= $category['id'] ?>">Удалить</a>
					</td>
				</tr>
			<? endforeach; ?>

		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>