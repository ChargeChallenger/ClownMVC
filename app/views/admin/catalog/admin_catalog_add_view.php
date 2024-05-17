<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-6 mt-3">
		<h1 class="me-2">Добавление костюма</h1>
		<div class="card mt-3">
			<div class="card-body">
				<form id="catalog" enctype="multipart/form-data" action="/admin/catalog/add" method="post">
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
						<label for="nameInput" class="form-label">Стоимость аренды (на сутки)</label>
						<input type="name" name="tariff" class="form-control" id="nameInput" required>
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
				</form>
			</div>
		</div>
	</div>


</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>