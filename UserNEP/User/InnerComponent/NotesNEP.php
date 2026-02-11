<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Learn Sphere</title>

	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

	<!-- Custom CSS -->
	<style>
		body {
			background-color: #f7f9fc;
		}

		.nav-link {
			cursor: pointer;
		}

		#content-area {
			padding: 20px;
		}

		.navbar-brand {
			font-weight: 700;
			font-size: 1.4rem;
		}
	</style>
</head>

<body>

	<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
		<div class="container">
			<a class="navbar-brand">Learn Sphere</a>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="menu">
				<ul class="navbar-nav ms-auto">
					<li class="nav-item"><a class="nav-link load-page" data-page="home.php">Home</a></li>
					<li class="nav-item"><a class="nav-link load-page" data-page="lesson.php">Lessons</a></li>
					<li class="nav-item"><a class="nav-link load-page" data-page="exercises.php">Exercises</a></li>
					<li class="nav-item"><a class="nav-link load-page" data-page="about.php">About</a></li>
				</ul>
			</div>
		</div>
	</nav>

	<div class="container mt-4">
		<div id="content-area">Loading...</div>
	</div>

	<!-- Bootstrap JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

	<script>
		function loadPage(page) {
			$("#content-area").html("<div class='text-center p-5'><div class='spinner-border'></div><p>Loading...</p></div>");
			$.ajax({
				url: page,
				success: function (result) {
					$("#content-area").html(result);
				}
			});
		}

		$(document).ready(function () {
			loadPage("home.php"); // default page

			$(".load-page").click(function () {
				loadPage($(this).data("page"));
			});
		});
	</script>

</body>

</html>