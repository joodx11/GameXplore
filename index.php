<!DOCTYPE html>

<!-- Done by Sara Alzahrani-->

<html>

<head>
	<meta charset="utf-8">
	<title>Homepage</title>
	<meta name="keywords"
		content="toys, e-games, gaming app, gaming platform, video games, virtual toys, gaming community, online gaming, interactive toys">
	<meta name="description"
		content="GameXplore is your ultimate destination for a wide range of toys and e-games. Discover a vast collection of virtual toys and video games, connect with a vibrant gaming community, and experience immersive online gaming adventures. Join GameXplore today and explore the world of interactive entertainment!">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

	<link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<body class="Hbody">
	<header>
		<a href="index.php"><img src=".\Assests\logo_white_font.png" alt="GameXplore" width="230" height="140"
				class="Hplogo"></a>
		<div>
			<nav class="Hnav">
				<a href="#AboutUs" class="Hlinks">About Us</a>
				<a href="shop_toys.html" class="Hlinks">Shop Toys</a>
				<a href="Shop_Egmae_toys.html" class="Hlinks">Shop E-games</a>
				<a href="ContactUs.html" class="Hlinks">Contact Us</a>
			</nav>
			<div class="searchdiv">
				<form action="#">
					<input type="text" placeholder="Looking for something specific?.." size="20" class="searchtext">
					<button type="submit" class="searchbutton">Search</button>
				</form>
			</div>
			<div>
				<?php
				// Start the session to access session variables
				session_start();

				// Check if the user's first name is set in the session (indicating they are logged in)
				if (isset($_SESSION['user_fname'])) {
					echo '<h3 class=" hello">Hello ' . htmlspecialchars($_SESSION['user_fname']) . "</h3>";
					// Provide a logout button
					echo '<a href="php/logout.php" class="signbutton" title="Logout">
                <img src="./Assests/sign in icon.png" alt="Logout" width="29" height="25">
              </a>';
				} else {
					// Display the signup link if the user is not logged in
					echo '<a href="signup.php" class="signbutton" title="Sign up / Register">
                <img src="./Assests/sign in icon.png" alt="sign up" width="29" height="25">
              </a>';
				}
				?>
			</div>

			<div><a href="Cart.php" class="cart">
					<img src=".\Assests\cart.png" alt="Shopping bag" width="31" height="27" title="Shopping cart"></a>
			</div>
		</div>
	</header>

	<div id="slideshow">
		<div class="slide-wrapper">
			<!-- Define each of the slides
		 and write the content -->
			<div class="slide">
				<img src=".\Assests\greeting.png" class="slide-number"
					alt="GameXplore, your portal to a universe where age is just a number in the world of gaming">
			</div>
			<div class="slide">
				<img src=".\Assests\GIFT CARDS.png" class="slide-number"
					alt="Gift cards from GameXplore: Your pass to unlimited gaming joy and choice!">
			</div>
		</div>
	</div>
	<br>
	<br>

	<div>
		<div class="figdiv">
			<p>
			<figure><img src=".\Assests\Monster.jpg" alt="Monstor jam PS4" width="260" height="290">
				<figcaption> Monstor Jam PS4 </figcaption>
			</figure>
			<figure><img src=".\Assests\SPIDER.jpg" alt="Spiderman 2 PS5" width="260" height="290">
				<figcaption> Spiderman 2 PS5</figcaption>
			</figure>
			<figure><img src=".\Assests\SPORTS.jpg" alt="FIFA PS4" width="260" height="290">
				<figcaption> EA SPORTS™ FC 24 - PS4 </figcaption>
			</figure>
			<figure><img src=".\Assests\Dragon.jpg" alt="Dragon PS5" width="260" height="290">
				<figcaption> Like a Dragon PS5 </figcaption>
			</figure>
			<figure><img src=".\Assests\Cars.jpg" alt="Driven to Win PS4" width="260" height="290">
				<figcaption> Driven to Win PS4</figcaption>
			</figure>
			<figure><img src=".\Assests\Patrol.jpg" alt="Patrol PS4" width="260" height="290">
				<figcaption> PAW Patrol PS4 </figcaption>
			</figure>
			</p>
		</div>
			<p><a type="submit" value="Show All" class="showButton btn" href = "Shop_Egmae_toys.html"> Show All</a></p>
	</div>


	<div id="AboutUs">
		<section class="aboutusdiv">
			<section class="aboutusdiv">
				<h1 class="brandName">Game<span>X</span>plore</h1>
				<p class="des"><i>Where Play Knows No Age</i></p>
				<p class="aboutUs">
					Welcome to GameXplore! We're your go-to destination for all things gaming and toys. Here at
					GameXplore, we're all about bringing fun and excitement to everyone, no matter their age or
					interests. Whether you're a seasoned gamer or just looking for the perfect toy, we've got you
					covered. Our collection is carefully curated to ensure there's something special for everyone. So
					come on in, explore our world of games and toys, and let the adventures begin!<br></p>
			</section>
		</section>
	</div>



	<footer>
		<p> &copy Copyright GameXplore All Rights Reserved. </p>
		<div class="icon-container">
			<i class="fa fa-cc-visa" style="color:navy;"></i>
			<i class="fa fa-cc-amex" style="color:blue;"></i>
			<i class="fa fa-cc-mastercard" style="color:red;"></i>
			<i class="fa fa-cc-discover" style="color:orange;"></i>
		</div>
	</footer>
</body>

</html>