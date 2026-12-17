<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-6 mt-3">
		<h1 class="me-2">Изменение костюма</h1>
		<div class="card mt-3">
			<div class="card-body">
				<form id="catalog" enctype="multipart/form-data" action="/admin/catalog/edit" method="post">
					<input type="hidden" name="edit" value="edit">
					<input type="hidden" name="id" value="<?= $_GET['id'] ?>">
					<div class="mb-3">
						<label for="nameInput" class="form-label">Название костюма</label>
						<input type="name" name="name" class="form-control" id="nameInput" required value="<?= $data['catalog']['name'] ?>">
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Описание костюма</label>
						<textarea class="form-control" placeholder="Введите описание" name="desc" style="height: 100px" form="catalog"><?= $data['catalog']['description'] ?></textarea>
					</div>
					<div class="mb-3">
						<label for="formFile" class="form-label">Загрузка изображения</label>
						<p>Текущее изображение (не загружайте новое, если хотите оставить текущее):</p>
						<img class="img-thumbnail rounded float-start mb-2" style="width: 50%;" src="<?= $data['catalog']['imgpath'] ?>">
						<input type="hidden" name="MAX_FILE_SIZE" value="209715200" />
						<input class="form-control" type="file" name="image">
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Стоимость аренды (на сутки)</label>
						<input type="name" name="tariff" class="form-control" id="nameInput" required value="<?= $data['catalog']['tariff'] ?>">
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Категория</label>
						<select class="form-select" aria-label="Default select example" name="categoryid" form="catalog">
							<? foreach ($data['category'] as $category) : ?>
								<option <? if ($category['id'] == $data['catalog']['categoryid']) echo "selected" ?> value="<?= $category['id'] ?>"><?= $category['categoryname'] ?></option>
							<? endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Тематика</label>
						<select class="form-select" aria-label="Default select example" name="themeid" form="catalog">
							<? foreach ($data['theme'] as $theme) : ?>
								<option <? if ($theme['id'] == $data['catalog']['themeid']) echo "selected" ?> value="<?= $theme['id'] ?>"><?= $theme['name'] ?></option>
							<? endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Размеры и наличие (шт.)</label>
						<table class="table table-sm align-middle">
							<thead>
								<tr>
									<th>Вкл.</th>
									<th>Размер</th>
									<th>Кол-во</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($data['size'] as $size) :
									$sId = (int)$size['id'];
									$isLinked = array_key_exists($sId, $data['linkedSizes'] ?? []);
									$qtyVal = $isLinked ? (int)$data['linkedSizes'][$sId] : 1;
								?>
									<tr>
										<td>
											<input class="form-check-input" type="checkbox" name="size_enabled[<?= $sId ?>]" value="1" id="edit_size_<?= $sId ?>" <?= $isLinked ? 'checked' : '' ?>>
										</td>
										<td>
											<label for="edit_size_<?= $sId ?>" class="form-check-label">
												<strong><?= htmlspecialchars($size['sizename']) ?></strong> (<?= (int)$size['sizenumberlow'] ?>–<?= (int)$size['sizenumberhigh'] ?>)
											</label>
										</td>
										<td style="width: 110px;">
											<input type="number" class="form-control form-control-sm" name="size_qty[<?= $sId ?>]" min="0" max="999" value="<?= $qtyVal ?>">
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
					<div class="mb-3 form-check">
						<input type="checkbox" class="form-check-input" name="status" id="statusCheck" <? if ($data['catalog']['status'] == 1) echo "checked" ?>>
						<label class="form-check-label" for="statusCheck">Включено</label>
					</div>
					<button type="submit" class="btn btn-primary">Сохранить</button>
				</form>
			</div>
		</div>
	</div>


</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>