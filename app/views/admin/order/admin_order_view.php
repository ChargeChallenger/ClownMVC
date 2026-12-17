<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Список заказов</h1>
	</div>
	<form method="get" action="/admin/order" class="row g-2 my-3">
		<div class="col-md-5">
			<input type="text" name="q" class="form-control" placeholder="Поиск по ID заказа или ФИО клиента..." value="<?= htmlspecialchars($data['filter']['q'] ?? '') ?>">
		</div>
		<div class="col-md-4">
			<select name="status" class="form-select">
				<option value="0">Все статусы</option>
				<?php foreach ($data['orderstatus'] as $st) : ?>
					<option value="<?= (int)$st['id'] ?>" <?= ((int)($data['filter']['status'] ?? 0) === (int)$st['id']) ? 'selected' : '' ?>><?= htmlspecialchars($st['displayname']) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="col-md-3 d-flex gap-1">
			<button type="submit" class="btn btn-primary w-100">Найти</button>
			<a href="/admin/order" class="btn btn-outline-secondary">Сброс</a>
		</div>
	</form>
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