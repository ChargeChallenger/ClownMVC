<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Каталог костюмов</h1>
		<a type="button" class="btn btn-success my-2" href="/admin/catalog/add">Добавить костюм</a>
	</div>
	<form method="get" action="/admin/catalog" class="row g-2 my-3">
		<div class="col-md-4">
			<input type="text" name="q" class="form-control" placeholder="Поиск по названию или описанию..." value="<?= htmlspecialchars($data['filter']['q'] ?? '') ?>">
		</div>
		<div class="col-md-3">
			<select name="categoryid" class="form-select">
				<option value="0">Все категории</option>
				<?php foreach ($data['category'] as $cat) : ?>
					<option value="<?= (int)$cat['id'] ?>" <?= ((int)($data['filter']['categoryid'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['categoryname']) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="col-md-3">
			<select name="themeid" class="form-select">
				<option value="0">Все тематики</option>
				<?php foreach ($data['theme'] as $th) : ?>
					<option value="<?= (int)$th['id'] ?>" <?= ((int)($data['filter']['themeid'] ?? 0) === (int)$th['id']) ? 'selected' : '' ?>><?= htmlspecialchars($th['name']) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="col-md-2 d-flex gap-1">
			<button type="submit" class="btn btn-primary w-100">Найти</button>
			<a href="/admin/catalog" class="btn btn-outline-secondary">Сброс</a>
		</div>
	</form>
	<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">ID</th>
				<th scope="col">Название</th>
				<th scope="col">Категория</th>
				<th scope="col">Тематика</th>
				<th scope="col">Тариф</th>
				<th scope="col">Размеры (наличие)</th>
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
						<?php $cSizes = $data['costumeSizes'][(int)$catitem['id']] ?? []; ?>
						<?php if (empty($cSizes)) : ?>
							<span class="text-muted small">—</span>
						<?php else : ?>
							<?php foreach ($cSizes as $cs) : ?>
								<span class="badge <?= (int)$cs['quantity'] > 0 ? 'text-bg-primary' : 'text-bg-secondary' ?> me-1">
									<?= htmlspecialchars($cs['sizename']) ?>: <?= (int)$cs['quantity'] ?>
								</span>
							<?php endforeach; ?>
						<?php endif; ?>
					</td>
					<td>
						<? if ($catitem['status'] == 1) { ?>
							<span class="badge text-bg-success">Включено</span>
						<? } else { ?>
							<span class="badge text-bg-danger">Отключено</span>
						<? } ?>
					</td>
					<td>
						<a type="button" class="btn btn-warning btn-sm" href="/admin/catalog/edit/?id=<?= $catitem['id'] ?>">Изменить</a>
						<a type="button" class="btn btn-danger btn-sm" href="/admin/catalog/delete/?id=<?= $catitem['id'] ?>">Удалить</a>
					</td>
				</tr>
			<? endforeach; ?>

		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>