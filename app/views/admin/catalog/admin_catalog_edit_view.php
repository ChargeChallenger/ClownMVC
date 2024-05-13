<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-6 mt-3">
		<h1 class="me-2">Изменение категории</h1>
		<div class="card mt-3">
			<div class="card-body">
				<form action="/admin/category/edit" method="post">
					<input type="hidden" name="edit" value="edit">
					<input type="hidden" name="id" value="<?= $_GET['id'] ?>">
					<div class="mb-3">
						<label for="nameInput" class="form-label">Название категории</label>
						<input type="name" name="name" class="form-control" id="nameInput" value="<?= $data['categoryname'] ?>" required>
					</div>
					<div class="mb-3 form-check">
						<input type="checkbox" class="form-check-input" name="status" id="statusCheck" <? if ($data['status'] == 1) echo "checked" ?>>
						<label class="form-check-label" for="statusCheck">Включено</label>
					</div>
					<button type="submit" class="btn btn-primary">Изменить</button>
				</form>
			</div>
		</div>
	</div>


</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>