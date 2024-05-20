<div class="col-12 col-sm-6 col-md-3">
	<div class="card mb-3">
		<img style="height: 300px; width: auto; object-fit: cover;" src="../..<? if ($catalog['imgpath'] == "default") echo '/images/stock-item.png';
																																					else echo $catalog['imgpath'] ?>" class="card-img-top" alt="...">
		<div class="card-body">
			<h5 class="card-title"><a href="/catalog/detail/?id=<?= $catalog['id'] ?>"><?= $catalog['name'] ?></a></h5>
			<p><?= $catalog['tariff'] ?> руб\сут</p>
			<a href="/catalog/detail/?id=<?= $catalog['id'] ?>" class="btn btn-success">Подробнее</a>
		</div>
	</div>
</div>