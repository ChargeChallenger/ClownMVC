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
			<!-- <div class="col-6 mt-3">
				<h1 class="me-2">Добавление размеров</h1>
				<div class="card mt-3">
					<div class="card-body">
						<div class="mb-3">
							<label for="nameInput" class="form-label">Доступные размеры</label>
							<select class="form-select" aria-label="Default select example" id="sizeselection" form="catalog">
								<option selected value="null">Не выбрано</option>
								<? foreach ($data['size'] as $size) : ?>
									<option value="<?= $size['id'] ?>"><?= $size['sizename'] ?> (<?= $size['sizenumberlow'] ?>-<?= $size['sizenumberhigh'] ?>)</option>
								<? endforeach; ?>
							</select>
							<button class="btn btn-success mt-3" type="button" onclick="addSize()">Добавить</button>
							<button class="btn btn-danger mt-3" type="button" onclick="deleteSize()">Удалить последний добавленный размер</button>
						</div>
						<h5>Список выбранных размеров костюма:</h5>
						<div class="sizelist" id="sizelist">

						</div>
					</div>
				</div>
			</div> -->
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