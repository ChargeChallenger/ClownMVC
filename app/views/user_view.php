<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>
<div class="headpadding">
	<div class="row justify-content-center">
		<div class="col-md-10 col-sm-12">
			<div class="card py-3 px-4">
				<h1>Привет, <?= $_SESSION['username'] ?>!</h1>
			</div>
		</div>
	</div>


</div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>