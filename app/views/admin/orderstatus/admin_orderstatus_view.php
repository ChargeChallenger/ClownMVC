<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col mt-3">
		<h1 class="me-2">Статусы заказов</h1>
		<a class="btn btn-success my-2" href="/admin/orderstatus/add">Добавить статус</a>
	</div>
	<table class="table table-striped">
		<thead>
			<tr>
				<th scope="col">ID</th>
				<th scope="col">Системное имя</th>
				<th scope="col">Отображаемое название</th>
				<th scope="col">Класс бейджа</th>
				<th scope="col">Статус</th>
				<th scope="col">Действия</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($data['statuses'] as $item) : ?>
				<tr>
					<th scope="row"><?= (int)$item['id'] ?></th>
					<td><?= htmlspecialchars($item['name']) ?></td>
					<td><span class="badge <?= htmlspecialchars($item['badgeclass']) ?>"><?= htmlspecialchars($item['displayname']) ?></span></td>
					<td><code><?= htmlspecialchars($item['badgeclass']) ?></code></td>
					<td>
						<?php if ($item['status'] == 1) : ?>
							<span class="badge text-bg-success">Включено</span>
						<?php else : ?>
							<span class="badge text-bg-danger">Отключено</span>
						<?php endif; ?>
					</td>
					<td>
						<a class="btn btn-warning btn-sm" href="/admin/orderstatus/edit?id=<?= (int)$item['id'] ?>">Изменить</a>
						<a class="btn btn-danger btn-sm" href="/admin/orderstatus/delete?id=<?= (int)$item['id'] ?>">Удалить</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>
