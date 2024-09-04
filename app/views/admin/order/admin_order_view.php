<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Список заказов</h1>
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
			<? foreach ($data['orders'] as $orderItem): ?>
				<tr>
					<th scope="row"><?= $orderItem['id'] ?></th>
					<td><a href="/admin/user/edit/?id=<?= $orderItem['id_client'] ?>"><?= $orderItem['fullusername'] ?></a></td>
					<td><?= $orderItem['date'] ?></td>
					<td><?= $orderItem['totalcost'] ?> ₽</td>
					<td>
						<span class="badge <?= $orderItem['badgeClass'] ?>"><?= $orderItem['statusName'] ?></span>
					</td>
					<td>
						<a type="button" class="btn btn-success btn-sm" href="/admin/order/detail/?id=<?= $orderItem['id'] ?>">Подробности</a>
						<a type="button" class="btn btn-warning btn-sm" href="/admin/order/edit/?id=<?= $orderItem['id'] ?>">Изменить статус</a>
						<a type="button" class="btn btn-danger btn-sm" href="/admin/order/delete/?id=<?= $orderItem['id'] ?>">Удалить</a>
					</td>
				</tr>

			<? endforeach; ?>
		</tbody>
	</table>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>