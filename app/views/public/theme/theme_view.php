<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>

<div class="headpadding">
	<div class="container">
		<div class="row">
			<? foreach ($data['theme'] as $theme) : ?>
				<div class="col-3">
					<div class="card align-items-center">
						<div class="card-body ">
							<h2 class="card-title"><a href="/catalog/?theme=<?= $theme['id'] ?>"><?= $theme['name'] ?></a></h2>
						</div>
					</div>
				</div>
			<? endforeach; ?>
		</div>

	</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>