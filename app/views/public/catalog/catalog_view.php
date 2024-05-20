<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<h1 class="mb-3">Каталог</h1>
		<div class="row-md-2 row">
			<div class="col-3">
				<div class="card py-3 px-3">
					<form id="sort" action="/catalog" method="GET">
						<div class="mb-3">
							<label for="exampleInputEmail1" class="form-label">Категория</label>
							<select class="form-select" name="category" form="sort">
								<option <? if (empty($_GET['category'])) echo 'selected' ?> value="">Все</option>
								<? foreach ($data['category'] as $category) : ?>
									<option <? if (!empty($_GET['category']) and $_GET['category'] == $category['id']) echo 'selected' ?> value="<?= $category['id'] ?>"><?= $category['categoryname'] ?></option>
								<? endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="exampleInputEmail1" class="form-label">Тематика</label>

							<select class="form-select" name="theme" form="sort">
								<option <? if (empty($_GET['theme'])) echo 'selected' ?> value="">Все</option>
								<? foreach ($data['theme'] as $theme) : ?>
									<option <? if (!empty($_GET['theme']) and $_GET['theme'] == $theme['id']) echo 'selected' ?> value="<?= $theme['id'] ?>"><?= $theme['name'] ?></option>
								<? endforeach; ?>
							</select>
						</div>
						<div class="mb-3">
							<label for="exampleInputEmail1" class="form-label">Стоимость</label>
							<input type="number" placeholder="Минимум" class="form-control mb-1" name="tariffmin" aria-describedby="emailHelp" <? if (!empty($_GET['tariffmin'])) echo 'value="' . $_GET['tariffmin'] . '"' ?>>
							<input type="number" placeholder="Максимум" class="form-control" name="tariffmax" aria-describedby="emailHelp" <? if (!empty($_GET['tariffmax'])) echo 'value="' . $_GET['tariffmax'] . '"' ?>>
						</div>
						<div class="d-grid gap-2 col-6 mx-auto">
							<button type="submit" class="btn btn-success centered">Показать</button>
						</div>

					</form>
				</div>

			</div>
			<div class="col-9">
				<div class="row">
					<? foreach ($data['catalog'] as $catalog) {
						require  $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/good_card.php' ?>
					<? } ?>
				</div>
			</div>
		</div>

	</div>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>