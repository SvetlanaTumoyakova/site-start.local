<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Site</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
	<main>
		<div>
			<?
			require_once "pages/functions.php";
			require_once "pages/menu.php";
			?>
		</div>
		<div class="container">
			<?
			if (isset($_GET["page"])) {
				$page = (int) $_GET["page"];
				if ($page === 1) {
					require_once "pages/home.php";
				}
				if ($page === 2) {
					require_once "pages/upload.php";
				}
				if ($page === 3) {
					require_once "pages/gallery.php";
				}
				if ($page === 4) {
					require_once "pages/registration.php";
				}
			}
			// if (isset($_GET["user"])) {
			
			// }
			// ;
			?>
		</div>
	</main>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
		crossorigin="anonymous"></script>
</body>

</html>