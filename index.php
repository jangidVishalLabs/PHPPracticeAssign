<?php
	$server = "localhost";
	$username = "root";
	$password = "";
    $insert = false;

	$con = mysqli_connect($server, $username, $password);

	if (!$con) {
		die("connection to this db failed due to " . mysqli_connect_error());
	}

	// Optional: set charset
	mysqli_set_charset($con, 'utf8mb4');

	// Select your database (adjust 'trip' if your DB name differs)
	if (!mysqli_select_db($con, 'trip')) {
		die("No database selected. Please create/select the database 'trip'.");
	}

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		// Safely fetch POST data with defaults
		$name   = $_POST['name']   ?? '';
		$age    = isset($_POST['age']) ? (int)$_POST['age'] : null;
		$gender = $_POST['gender'] ?? '';
		$email  = $_POST['email']  ?? '';
		$phone  = $_POST['phone']  ?? '';
		$other  = $_POST['other']  ?? '';

		// Basic required check
		if ($name === '' || $age === null || $gender === '' || $email === '' || $phone === '') {
			http_response_code(400);
			$errorMessage = "Missing required fields.";
		}

		// Use prepared statements to avoid SQL injection
		if (!isset($errorMessage)) {
			$stmt = $con->prepare("INSERT INTO `student` (`name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP())");
			if (!$stmt) {
				http_response_code(500);
				$errorMessage = "Prepare failed: " . $con->error;
			} else {
				// s = string, i = integer
				$stmt->bind_param("sissss", $name, $age, $gender, $email, $phone, $other);

				if ($stmt->execute()) {
					$insert = true;
				} else {
					http_response_code(500);
					$errorMessage = "Insert failed: " . $stmt->error;
				}
				$stmt->close();
			}
		}
	}

	// Close DB connection
	mysqli_close($con);

	// Render a simple status page
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Submission Status</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="styles.css">
</head>

<body>
	<header class="site-header">
		<div class="container">
			<div class="brand">
				<div class="logo" aria-hidden="true">US</div>
				<div class="brand-copy">
					<h1 class="site-title">School US Study Tour</h1>
					<p class="site-tagline">Explore. Learn. Experience.</p>
				</div>
			</div>
			<nav class="site-nav" aria-label="Primary">
				<a href="index.html#about">About</a>
				<a href="index.html#highlights">Highlights</a>
				<a href="index.html#apply" class="cta-link">Apply</a>
			</nav>
		</div>
	</header>

	<main>
		<section class="section container">
			<div class="info-grid" style="grid-template-columns: 1fr;">
				<div class="info-card">
					<?php if ($insert): ?>
						<h3>Thanks for submitting your form</h3>
						<p>Your application has been received. We’ll reach out to you at the email/phone provided.</p>
						<div class="form-actions" style="margin-top: 10px;">
							<a class="btn btn-primary" href="index.html#apply">Submit another response</a>
							<a class="btn btn-ghost" href="index.html">Back to home</a>
						</div>
					<?php else: ?>
						<h3>Submission status</h3>
						<p><?php echo isset($errorMessage) ? htmlspecialchars($errorMessage) : 'Please submit the form from the Apply section.'; ?></p>
						<div class="form-actions" style="margin-top: 10px;">
							<a class="btn btn-primary" href="index.html#apply">Go to form</a>
							<a class="btn btn-ghost" href="index.html">Back to home</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	</main>

	<footer class="site-footer">
		<div class="container">
			<p>&copy; <span id="year">2025</span> School US Study Tour. All rights reserved.</p>
		</div>
	</footer>
</body>

</html>
