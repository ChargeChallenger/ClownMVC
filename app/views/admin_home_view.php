<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_header_template_view.php' ?>



<div class="container">
	<h1 class="mt-3">Главная страница админ-панели</h1>
	<div class="row mt-3">
		<div class="card me-2 mb-2" style="width: 18rem;">
			<img src="..." class="card-img-top" alt="...">
			<div class="card-body">
				<h5 class="card-title">Список заказов</h5>
				<a href="/admin/order" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<img src="..." class="card-img-top" alt="...">
			<div class="card-body">
				<h5 class="card-title">Список костюмов</h5>
				<a href="/admin/catalog" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<img src="..." class="card-img-top" alt="...">
			<div class="card-body">
				<h5 class="card-title">Список категорий</h5>
				<a href="/admin/category" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<img src="..." class="card-img-top" alt="...">
			<div class="card-body">
				<h5 class="card-title">Список тематик</h5>
				<a href="/admin/theme" class="btn btn-primary">Перейти</a>
			</div>
		</div>
		<div class="card me-2 mb-2" style="width: 18rem;">
			<img src="..." class="card-img-top" alt="...">
			<div class="card-body">
				<h5 class="card-title">Список пользователей</h5>
				<a href="/admin/user" class="btn btn-primary">Перейти</a>
			</div>
		</div>
	</div>

</div>



<?php include $_SERVER['DOCUMENT_ROOT'] . '/app/views/templates/admin_footer_template_view.php' ?>