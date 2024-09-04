<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-6 mt-3">
		<h1 class="me-2">Изменение статуса заказа</h1>
		<div class="card mt-3">
			<div class="card-body">
				<form action="/admin/order/edit" method="post">
					<input type="hidden" name="edit" value="edit">
					<input type="hidden" name="id" value="<?= $_GET['id'] ?>">
					<div class="mb-3">
						<label for="nameInput" class="form-label">Статус заказа</label>
						<select name="status" class="form-select" id="">
							<? foreach ($data['status'] as $item): ?>
								<option value="<?= $item['id'] ?>"><?= $item['displayname'] ?></option>
							<? endforeach; ?>
						</select>
					</div>
					<button type="submit" class="btn btn-primary">Изменить</button>
				</form>
			</div>
		</div>
	</div>


</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>