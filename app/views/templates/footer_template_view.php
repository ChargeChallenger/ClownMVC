<div id="footer" class="mt-5">
	<div class="container">
		<div class="row-12 centered">
			<a href="#">link</a>
			<a href="#">link</a>
			<a href="#">link</a>
		</div>
	</div>
</div>
</body>
<script>
	function addToCart() {
		const input = document.getElementById('goodid');
		const id = input.value;

		const xhr = new XMLHttpRequest();
		xhr.open("GET", "/cart/add/?id=" + id, true);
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
</script>
<script src="/js/bootstrap.bundle.js"></script>

</html>