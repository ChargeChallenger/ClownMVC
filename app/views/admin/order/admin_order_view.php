<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Список заказов</h1>
		<button type="button my-4" class="btn btn-success">Добавить пользователя</button>
	</div>
	<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">ID</th>
				<th scope="col">Клиент</th>
				<th scope="col">Дата создания</th>
				<th scope="col">Сумма</th>
				<th scope="col">Статус</th>
				<th scope="col">Действия</th>
			</tr>
		</thead>
		<tbody>

			<tr>
				<th scope="row">1</th>
				<td>1</td>
				<td>1</td>
				<td>1</td>
				<td>
					1
				</td>
				<td>
					<button type="button" class="btn btn-warning btn-sm">Изменить</button>
					<button type="button" class="btn btn-danger btn-sm">Удалить</button>
				</td>
			</tr>


		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>