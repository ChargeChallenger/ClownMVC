<div id="footer" class="mt-5">
	<div class="container">
		<div class="row-12 centered">
			ClownMVC 2025
		</div>
	</div>
</div>
</body>
<script>
	function addToCart() {
		const input = document.getElementById('goodid');
		const id = input.value;
		const sizeSelect = document.getElementById('sizeid');
		const sizeParam = sizeSelect ? "&size=" + encodeURIComponent(sizeSelect.value) : "";

		const xhr = new XMLHttpRequest();
		xhr.open("GET", "/cart/add/?id=" + id + sizeParam, true);
		xhr.send();
		xhr.onload = () => {
			if (xhr.status === 200) {
				const data = JSON.parse(xhr.response);
				console.log(data);
				window.location.href = '/catalog/detail/?id=' + id;
			} else {
				console.error("Something happened with XHR query. Try again.")
			}
		}
	}

	function removeFromCart(id) {
		const xhr = new XMLHttpRequest();
		xhr.open("GET", "/cart/removebyid/?id=" + id, true);
		xhr.send();
		xhr.onload = () => {
			if (xhr.status === 200) {
				const data = JSON.parse(xhr.response);
				console.log(data);
				window.location.href = '/cart';
			} else {
				console.error("Something happened with XHR query. Try again.")
			}
		}
	}

	function updateResultSum() {
		const dateStart = document.getElementById('dateStart').value;
		const dateEnd = document.getElementById('dateEnd').value;

		if (dateStart && dateEnd) {
			const startDate = new Date(dateStart);
			const endDate = new Date(dateEnd);

			if (startDate > endDate) {
				document.getElementById('resultDays').innerText = `Некорректная дата!`;
				document.getElementById('resultSum').innerText = `0 ₽`;
				return;
			}

			const diffTime = Math.abs(endDate - startDate);
			const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

			const tariffInputs = document.querySelectorAll('.tariff');
			let totalTariff = 0;
			tariffInputs.forEach(input => {
				totalTariff += parseFloat(input.value);
			});

			const result = totalTariff * diffDays;
			document.getElementById('resultDays').innerText = `${diffDays} дней`;
			document.getElementById('resultSum').innerText = `${result} ₽`;
		}
	}
</script>
<script src="/js/bootstrap.bundle.js"></script>

</html>