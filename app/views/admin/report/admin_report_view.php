<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container pb-5">
	<h1 class="mt-3">Запросы и отчёты</h1>
	<p class="text-muted">Аналитические запросы к базе данных и выгрузка отчётов в Microsoft Excel (<code>.xlsx</code>).</p>

	<!-- Запрос 3 (Многотабличный JOIN) -->
	<div class="card mt-4">
		<div class="card-header d-flex justify-content-between align-items-center">
			<span><strong>Запрос 3 (Многотабличный JOIN):</strong> Сводный отчёт по заказам клиентов</span>
			<a href="/admin/report/export?type=orders" class="btn btn-success btn-sm">Экспорт в MS Excel (.xlsx)</a>
		</div>
		<div class="card-body">
			<table class="table table-bordered table-striped mb-0">
				<thead>
					<tr>
						<th>№ заказа</th>
						<th>Дата</th>
						<th>Клиент</th>
						<th>Email</th>
						<th>Статус</th>
						<th>Костюмы</th>
						<th>Позиций</th>
						<th>Итого (₽)</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($data['joinedReport'] as $row) : ?>
						<tr>
							<td><?= (int)$row['order_id'] ?></td>
							<td><?= htmlspecialchars($row['order_date']) ?></td>
							<td><?= htmlspecialchars($row['client_name']) ?></td>
							<td><?= htmlspecialchars($row['client_email']) ?></td>
							<td><?= htmlspecialchars($row['status_name']) ?></td>
							<td><?= htmlspecialchars($row['costumes_list']) ?></td>
							<td><?= (int)$row['items_count'] ?></td>
							<td><?= number_format((float)$row['totalcost'], 2, '.', ' ') ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- Запрос 2 (Параметризованный) -->
	<div class="card mt-4">
		<div class="card-header d-flex justify-content-between align-items-center">
			<span><strong>Запрос 2 (С параметрами):</strong> Подбор костюмов по тарифу и тематике</span>
			<a href="/admin/report/export?type=param&min_tariff=<?= urlencode($data['params']['min_tariff']) ?>&max_tariff=<?= urlencode($data['params']['max_tariff']) ?>&themeid=<?= (int)$data['params']['themeid'] ?>" class="btn btn-success btn-sm">Экспорт в MS Excel (.xlsx)</a>
		</div>
		<div class="card-body">
			<form method="get" action="/admin/report" class="row g-2 mb-3">
				<div class="col-md-3">
					<label class="form-label">Тариф от (₽)</label>
					<input type="number" step="50" min="0" name="min_tariff" class="form-control" value="<?= htmlspecialchars($data['params']['min_tariff']) ?>">
				</div>
				<div class="col-md-3">
					<label class="form-label">Тариф до (₽)</label>
					<input type="number" step="50" min="0" name="max_tariff" class="form-control" value="<?= htmlspecialchars($data['params']['max_tariff']) ?>">
				</div>
				<div class="col-md-4">
					<label class="form-label">Тематика</label>
					<select name="themeid" class="form-select">
						<option value="0">Все тематики</option>
						<?php foreach ($data['themes'] as $th) : ?>
							<option value="<?= (int)$th['id'] ?>" <?= ((int)$data['params']['themeid'] === (int)$th['id']) ? 'selected' : '' ?>><?= htmlspecialchars($th['name']) ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-2 d-flex align-items-end">
					<button type="submit" class="btn btn-primary w-100">Выполнить</button>
				</div>
			</form>
			<table class="table table-bordered table-striped mb-0">
				<thead>
					<tr>
						<th>ID</th>
						<th>Название костюма</th>
						<th>Тематика</th>
						<th>Тариф (₽/сутки)</th>
						<th>Просмотры</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($data['paramReport'])) : ?>
						<tr><td colspan="5" class="text-center text-muted">По заданным параметрам костюмы не найдены.</td></tr>
					<?php else : ?>
						<?php foreach ($data['paramReport'] as $row) : ?>
							<tr>
								<td><?= (int)$row['id'] ?></td>
								<td><?= htmlspecialchars($row['name']) ?></td>
								<td><?= htmlspecialchars($row['theme_name']) ?></td>
								<td><?= number_format((float)$row['tariff'], 2, '.', ' ') ?></td>
								<td><?= (int)$row['views'] ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- Запрос 1 (Простой) -->
	<div class="card mt-4">
		<div class="card-header d-flex justify-content-between align-items-center">
			<span><strong>Запрос 1 (Простой):</strong> Рейтинг активных костюмов по популярности</span>
			<a href="/admin/report/export?type=simple" class="btn btn-success btn-sm">Экспорт в MS Excel (.xlsx)</a>
		</div>
		<div class="card-body">
			<table class="table table-bordered table-striped mb-0">
				<thead>
					<tr>
						<th>ID</th>
						<th>Название костюма</th>
						<th>Тариф (₽/сутки)</th>
						<th>Просмотры</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($data['simpleReport'] as $row) : ?>
						<tr>
							<td><?= (int)$row['id'] ?></td>
							<td><?= htmlspecialchars($row['name']) ?></td>
							<td><?= number_format((float)$row['tariff'], 2, '.', ' ') ?></td>
							<td><?= (int)$row['views'] ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>
