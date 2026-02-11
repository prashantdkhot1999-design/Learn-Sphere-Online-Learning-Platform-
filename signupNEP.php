<section class="signup" style="background-color:#C0C0C0;max-width:1450px; height:800px;">
	<div class="signup-content">
		<div class="signup-form">
			<h2 class="form-title">Registration Here</h2>

			<form method="POST" name="myForm" onsubmit="return formValidate()" autocomplete="off">

				<div class="input-container">
					<i class="fas fa-user icon"></i>
					<input class="input-field" type="text" name="name" placeholder="Username">
				</div>

				<div class="input-container">
					<i class="fas fa-envelope icon"></i>
					<input class="input-field" type="email" name="email" placeholder="Email">
				</div>

				<div class="input-container">
					<i class="fas fa-phone icon"></i>
					<input class="input-field" type="text" name="mobile" placeholder="Phone">
				</div>

				<div class="input-container">
					<i class="fas fa-edit icon"></i>
					<input class="input-field" type="date" name="dob">
				</div>

				<div class="input-container">
					<i class="fas fa-book icon"></i>
					<input class="input-field" type="text" name="college" placeholder="College">
				</div>

				<div class="input-container">
					<i class="fas fa-key icon"></i>
					<input class="input-field" type="password" name="password" placeholder="Password">
				</div>

				<div class="input-container">
					<i class="fas fa-key icon"></i>
					<input class="input-field" type="text" name="hint" placeholder="Who is your role model...?">
				</div>

				<!-- Already member link -->
				<a href="User-loginNEP.php" class="member" style="margin-top:20px; display:block; text-align:center;">
					I am already member
				</a>

				<!-- Register button at bottom -->
				<div style="text-align:center; margin-top:40px;">
					<input type="submit" class="btn" name="register" value="Register" />
				</div>

			</form>

		</div>
	</div>
</section>	