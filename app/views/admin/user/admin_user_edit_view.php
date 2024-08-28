<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-6 mt-3">
		<h1 class="me-2">Изменение пользователя</h1>
		<div class="card mt-3">
			<div class="card-body">
				<form action="/admin/user/edit" method="post">
					<input type="hidden" name="edit" value="edit">
					<input type="hidden" name="id" value="<?= $_GET['id'] ?>">
					<div class="mb-3">
						<label for="nameInput" class="form-label">Имя</label>
						<input type="name" name="name" class="form-control" id="nameInput" value="<?= $data['user']['name'] ?>" required>
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Фамилия</label>
						<input type="name" name="surname" class="form-control" id="nameInput" value="<?= $data['user']['surname'] ?>" required>
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Электронная почта</label>
						<input type="email" name="email" class="form-control" id="nameInput" value="<?= $data['user']['email'] ?>" required>
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Номер телефона</label>
						<input type="text" name="phone" class="form-control" id="nameInput" value="<?= $data['user']['number'] ?>" required>
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Уровень доступа</label>
						<select name="userlevel" class="form-select" id="">
							<? foreach ($data['userlevel'] as $item): ?>
								<option <? if ($item['id'] == $data['user']['userlevel']) echo 'selected' ?> value="<?= $item['id'] ?>"><?= $item['levelname'] ?></option>
							<? endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label for="nameInput" class="form-label">Пароль</label>
						<input type="password" name="password" class="form-control" id="nameInput">
					</div>
					<div class="mb-3 form-check">
						<input type="checkbox" class="form-check-input" name="status" id="statusCheck" <? if ($data['user']['status'] == 1) echo 'checked' ?>>
						<label class="form-check-label" for="statusCheck">Включено</label>
					</div>
					<button type="submit" class="btn btn-primary">Сохранить</button>
				</form>
			</div>
		</div>
	</div>


</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>