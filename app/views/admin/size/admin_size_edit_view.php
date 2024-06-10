<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-6 mt-3">
		<h1 class="me-2">Изменение размера</h1>
		<div class="card mt-3">
			<div class="card-body">
				<form action="/admin/size/edit/" method="post">
					<input type="hidden" name="edit" value="true">
					<input type="hidden" name="id" value="<?= $_GET['id'] ?>">
					<div class="mb-3">
						<label for="nameInput" class="form-label">Название размера</label>
						<input type="name" name="name" class="form-control" id="nameInput" value="<?= $data['sizename'] ?>" required>
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Подходящий минимум</label>
						<input type="number" name="low" class="form-control" id="nameInput" value="<?= $data['sizenumberlow'] ?>" required>
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Подходящий максимум</label>
						<input type="number" name="high" class="form-control" id="nameInput" value="<?= $data['sizenumberhigh'] ?>" required>
					</div>
					<button type="submit" class="btn btn-primary">Сохранить</button>
				</form>
			</div>
		</div>
	</div>


</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>