<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>

<div class="container">
	<div class="col-12 mt-3">
		<h1 class="me-2"><?= $data['order']['id'] ?>. Заказ от <?= $data['order']['date'] ?> на сумму <?= $data['order']['totalcost'] ?>₽</h1>
		<div class="card mt-3">
			<div class="card-body">
				<ol class="list-group list-group-numbered">
					<? foreach ($data['detail'] as $detailItem) : ?>
						<li class="list-group-item d-flex justify-content-between align-items-start">
							<div class="ms-2 me-auto">
								<div class="fw-bold"><a href="/catalog/detail/?id=<?= $detailItem['costumeinfo']['id'] ?>"><?= $detailItem['costumeinfo']['name'] ?></a></div>
								Аренда с <?= $detailItem['orderinfo']['datestart'] ?> по <?= $detailItem['orderinfo']['dateend'] ?>
							</div>
							<span class="badge bg-primary rounded-pill"><?= $detailItem['orderinfo']['cost'] ?>₽</span>
						</li>
					<? endforeach; ?>
				</ol>
			</div>
		</div>
	</div>


</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>