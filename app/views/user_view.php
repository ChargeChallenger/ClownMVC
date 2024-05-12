<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/header_template_view.php' ?>
<div class="headpadding">
	<div class="row justify-content-center">
		<div class="col-md-10 col-sm-12">
			<div class="card py-3 px-4">
				<div class="row justify-content-between">
					<div class="col-6">
						<h1>Привет, <?= $_SESSION['username'] ?>!</h1>
					</div>
					<div class="col-<? if ($_SESSION['userlevel'] < 3) echo 3;
													else echo 2; ?> align-self-center">
						<div class="row">
							<? if ($_SESSION['userlevel'] < 3) : ?>
								<div class="col">
									<a href="/admin" class="btn btn-danger" style="width: 100%;">Перейти в админ-панель</a>
								</div>
							<? endif; ?>
							<div class="col">
								<a href="/user/logout" class="btn btn-danger" style="width: 100%;">Выйти из профиля</a>
							</div>
						</div>

					</div>

				</div>

			</div>
		</div>
	</div>


</div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/footer_template_view.php' ?>