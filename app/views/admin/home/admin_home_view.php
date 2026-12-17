<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>



<div class="container">
	<h1 class="mt-3">Главная страница админ-панели</h1>
	<div class="row mt-3">
		<div class="card me-2 mb-2" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Список заказов</h5>
				<a href="/admin/order" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Список костюмов</h5>
				<a href="/admin/catalog" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Список категорий</h5>
				<a href="/admin/category" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Список тематик</h5>
				<a href="/admin/theme" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Список пользователей</h5>
				<a href="/admin/user" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Размеры костюмов</h5>
				<a href="/admin/size" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Статусы заказов</h5>
				<a href="/admin/orderstatus" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Уровни доступа</h5>
				<a href="/admin/userlevel" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2 border-success" style="width: 18rem;">
			<div class="card-body">
				<h5 class="card-title">Запросы и отчёты</h5>
				<a href="/admin/report" class="btn btn-success">Перейти</a>
			</div>
		</div>
	</div>

</div>



<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>