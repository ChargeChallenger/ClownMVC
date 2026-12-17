<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<form id="catalog" enctype="multipart/form-data" action="/admin/catalog/add" method="post">
		<div class="row">
			<div class="col-6 mt-3">
				<h1 class="me-2">Добавление костюма</h1>
				<?php if (!empty($data['error'])) : ?>
					<div class="alert alert-danger mt-2"><?= htmlspecialchars($data['error']) ?></div>
				<?php endif; ?>
				<div class="card mt-3">
					<div class="card-body">
						<div class="mb-3">
							<label for="nameInput" class="form-label">Название костюма</label>
							<input type="name" name="name" class="form-control" id="nameInput" required>
						</div>
						<div class="mb-3">
							<label for="nameInput" class="form-label">Описание костюма</label>
							<textarea class="form-control" placeholder="Введите описание" name="desc" style="height: 100px" form="catalog"></textarea>
						</div>
						<div class="mb-3">
							<label for="formFile" class="form-label">Загрузка изображения</label>
							<input type="hidden" name="MAX_FILE_SIZE" value="209715200" />
							<input class="form-control" type="file" name="image">
						</div>
						<div class="mb-3">
							<label for="tariffInput" class="form-label">Стоимость аренды (на сутки)</label>
							<input type="number" step="0.01" min="1" max="1000000" name="tariff" class="form-control" id="tariffInput" required>
						</div>
						<div class="mb-3">
							<label for="nameInput" class="form-label">Категория</label>
							<select class="form-select" aria-label="Default select example" name="categoryid" form="catalog">
								<option selected value="null">Не выбрано</option>
								<? foreach ($data['category'] as $category) : ?>
									<option value="<?= $category['id'] ?>"><?= $category['categoryname'] ?></option>
								<? endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="nameInput" class="form-label">Тематика</label>
							<select class="form-select" aria-label="Default select example" name="themeid" form="catalog">
								<option selected value="null">Не выбрано</option>
								<? foreach ($data['theme'] as $theme) : ?>
									<option value="<?= $theme['id'] ?>"><?= $theme['name'] ?></option>
								<? endforeach; ?>
							</select>
						</div>
						<div class="mb-3 form-check">
							<input type="checkbox" class="form-check-input" name="status" id="statusCheck">
							<label class="form-check-label" for="statusCheck">Включено</label>
						</div>
						<button type="submit" class="btn btn-primary">Сохранить</button>

					</div>
				</div>
			</div>
			<div class="col-6 mt-3">
				<h2 class="me-2">Размеры и наличие</h2>
				<div class="card mt-3">
					<div class="card-body">
						<p class="text-muted small">Отметьте доступные размеры костюма и укажите количество штук в прокате (0 — временно нет в наличии).</p>
						<table class="table table-sm align-middle">
							<thead>
								<tr>
									<th>Вкл.</th>
									<th>Размер</th>
									<th>Кол-во (шт.)</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($data['size'] as $size) : ?>
									<tr>
										<td>
											<input class="form-check-input" type="checkbox" name="size_enabled[<?= (int)$size['id'] ?>]" value="1" id="size_chk_<?= (int)$size['id'] ?>">
										</td>
										<td>
											<label for="size_chk_<?= (int)$size['id'] ?>" class="form-check-label">
												<strong><?= htmlspecialchars($size['sizename']) ?></strong> (<?= (int)$size['sizenumberlow'] ?>–<?= (int)$size['sizenumberhigh'] ?>)
											</label>
										</td>
										<td style="width: 120px;">
											<input type="number" class="form-control form-control-sm" name="size_qty[<?= (int)$size['id'] ?>]" min="0" max="999" value="1">
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

	</form>

</div>
<!-- <script>
	function addSize() {
		var e = document.getElementById('sizeselection');
		var value = e.value;
		if (value != 'null') {
			var text = e.options[e.selectedIndex].text;
			alert(text);
			var list = document.getElementById('sizelist');
			var amount = document.querySelectorAll('.sizeitemnew').length
			list.innerHTML += `<div class="border border-secondary p-2 sizeitemnew" id="size${amount}">
			<input type="hidden" name="sizeid[${amount}]" value='${value}'>
								<div class="row justify-content-between">
									<div class="col-3">
										${text}
									</div>
									
								</div>
							</div>`;
		}
	}

	function deleteSize() {
		var amount = document.querySelectorAll('.sizeitemnew').length;
		var sizename = 'size' + (amount - 1);
		alert(sizename);
		var size = document.getElementById(sizename);
		size.remove();
	}
</script> -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>