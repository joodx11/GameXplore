<?php 
   session_start();
?>
<!DOCTYPE html>
<!-- Done by Farah-->
<html>
<head>
    <meta charset="utf-8">
    <title>Cart</title>
	<style type="text/CSS">
.header { 
    background-color: #17103F;
    border-bottom-style: double;
    border-bottom-color: #EDEFF5;
}

.Hbody{   
    background-color: #EDEFF5;
    font-Family: arial, helvetica , sans-serif;
    overflow: scroll ;		
}

.Hplogo{
    position : relative;
    left: 1.8%;
    top: 3%;
}

.Hnav{ position: relative;
    left: 25%;
    bottom: .9em;	
    display: inline;
}

.Hlinks{
    position: relative;
    padding-right: 40px;
    padding-left: 40px;
    text-decoration: none;
    color: #EDEFF5;
    font-size:1.2em;
    font-weight: 600;
}

.Hlinks:hover{ 
    background-color: #B57AE9;
    color: #EDEFF5;
}

.searchdiv{ position : absolute;
    right: 30%;
    top: 3%;
    border: none;
    display: flex;
}

.searchtext{
    width: 450px;
    height: 31px ;
}

.searchbutton{
    background-color: #EDEFF5;
    color: #313146;
    float: right;
    padding: 5px 10px;
    margin-right: 16px;
    margin-left: 1.8px;
    margin-top: 0.5px;
    font-size: 12px;
    font-weight: bold;
    height: 29px;
    border: none;
    cursor: pointer;
}

.signbutton{
    position : absolute;
    right: 7%;
    top: 3.1%;
}


.cart{
    position : absolute;
    right: 3.5%;
    top: 3.1%;
}
.cartItemList{
position : relative;
    top: 5%;
    right: 15%;
    background-color: #EDEFF5;
    margin: auto;
    width: 55%;
    height: 50%;
    border-radius:10px;
    color: #000000;
    margin-top: 10px;
    margin-bottom: 10px;

}
.shoppingCart-header{
color: #17103F;
text-align: left;
margin-top: 2%;

}
.shoppingCart-header h1{
margin-left: 7%;
}
.shoppingCart-header hr{
height: 5px;
width: 60%;
margin-left: 6%;
background-color: #17103F;
}

.continueShopping { 
    display: inline-block;
	position: absolute;
	margin-top: 1%;
	margin-left:55%;
    background-color: #4CAF50;
    color: white;
    padding: 3px 3px;
	font-size: 14px;
    text-align: center;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.3s;
}

.continueShopping:hover {
    background-color: #45a049;
}


.cartItemList-header{
font-weight: bold;
color: #000;
padding: 19px 0 15px;
margin-bottom: 4px;
margin-left: 5px;
display: grid;
grid-gap: 10px;
grid-template-columns: 28fr 4fr 6fr;


}
table{
width: 95%;
height: 50%;
text-align: left;

}



.container{
    position : absolute;
    left: 70%;
    top: 35%;
	display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 20px;
    background-color: #17103F;
    margin: auto;
    width: 25%;
    height: 70%;
    border-radius:10px;
    color: #EDEFF5;
    box-shadow:0 0 40px -10px #000;
}  

.order-summary {
    background-color: #17103F;
    color: #EDEFF5;
    padding: 20px;
    border-radius: 10px;
}

.promo-inline {
	display: flex;
	flex-flow: row wrap;
	align-items: center;
	position : relative;
	}
	.promo-inline label {
	font-weight: bold;
	margin: 4px 10px 5px 5px;

	}

	.promo-inline input {
	vertical-align: middle;
	padding: 12px 20px;
	margin: 8px 0;
	display: flex;
	font: #000;
	border: 1px solid #ccc;
	border-radius: 4px;
	box-sizing: border-box;
	}

	.promo-inline button {
	padding: 10px 10px;
	margin-top: 7%;
	background-color: #FF5757;
	cursor: pointer;

	border-radius: 8px;
	border: 1px solid #ddd;
	color: white;
	}

	.promo-inline button:hover {
	background-color: #e04c4c;
	}

	.subtotal{
		position: relative;
		top: 5%;
		right: 13%;
		display: flex;
		flex-flow: row wrap;
	}

	.subtotal-number{
	position: relative;
	top: 5%;
	left: 60%;
	font-weight: 300;
	}

	.estimatedDel{
	position: relative;
	top: 6%;
	left: 2%;
	display: flex;
	position : relative;
	}

	.estimatedDel-t{
	position: relative;
	top: 25%;
	left: 4%;
	font-size: 14px;
	font-weight: 300;
	}

	.container hr{
		position: relative;
		top: 8%;
		left: 3%;
		width: 90%;
		color: #EDEFF5;

	}

	.total{
	position: relative;
	top: 10%;
	right: 15%;
	display: flex;
	}

	.total-number{
	position: relative;
	top: 7%;
	left: 74%;
	font-weight: 300;
	}

	.checkout-btn{
	padding: 15px 40px;
	font-size: large;
	font-weight: bold;
	background-color: dodgerblue;
	border-radius: 8px;
	border: 1px solid #ddd;
	color: white;
	cursor: pointer;
	width: 90%;
	float: center;
	text-align: center;
	text-decoration: none;
	position: absolute;
	left: 5%;
	bottom: 10%;
	}

	.checkout-btn:hover {
	background-color: royalblue;
	}



footer{
    position: absolute;
 	top: 100%;
	margin-top: 9%;
    width: 100%;
    background-color:#17103F;
    color:#EDEFF5 ;
    font-size:.9em;
    text-align: center;    
}


/* Reset CSS */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}



.product-img {
    width: 80px;
    height: 80px;
    margin-right: 10px;
}

.product-label {
    font-size: 16px;
}

.counter {
    display: flex;
    align-items: center;
}

.counter button {
    background-color: #f0f0f0;
    border: none;
    padding: 5px 10px;
    cursor: pointer;
}

.counter button:hover {
    background-color: #ccc;
}

.cartItemList-info {
    width: 100%;
}

.cartItemList-info table {
    width: 100%;
}

.cartItemList-info table td {
    padding: 10px;
	text-align: center; 

}

.cartItemList-info table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.giftContainer{
	position : absolute;
    left: 15%;
    top: 97%;
	display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 20px;
	background-color: #ffffff;
    margin: auto;
    width: 40%;
    height: 20%;
    border-radius:10px;
    color: #17103F;

}


.giftContainer-header{
	position: relative;
	top: 6%;
	right: 9%;
	display: flex;
	position : relative;
	font-size: 20px;
	}

	.giftContainer-header2{
	position: relative;
	top: 25%;
	left: 20%;
	font-size: 18px;
	color: #e04c91;
	font-weight: bold;
	}

	.wrapping-options{
	position: relative;
	top: 13%;
	left: 4%;

	}



.product {
    display: flex;
    align-items: center;
    padding: 0; 
    margin-bottom: 10px;
    width: 80%;
    max-width: 400px;
    border: none; 
    transition: box-shadow 0.3s; 
}

.product:hover {
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); 
}


.cartItemList-productHeader,
.cartItemList-quantitytHeader,
.cartItemList-pricetHeader {
    flex-basis: 50%;
    font-weight: bold;
	text-align: center;
}

.cartItemList-productHeader {
    flex-basis: 60%; 
	text-align: left;
}

.cartItemList-header {
    display: grid;
    grid-template-columns: 4fr 1fr 1fr; 
    align-items: center; 
    gap: 10px;
    font-weight: bold;
    color: #000;
    padding: 19px 0 15px;
    margin-bottom: 4px;
    margin-left: 5px;
}
	</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
	  
	  
   <body class="Hbody">
   
   <header class="header">
	   <a href="index.php"><img src="Images/logo_white_font.png" alt="GameXplore" width="230" height="140" class="Hplogo"></a>
	   <div> <nav class="Hnav">
	   <a href="index.php#AboutUs" class="Hlinks">About Us</a>
	   <a href="shop_toys.html" class="Hlinks">Shop Toys</a>
	   <a href="Shop_Egmae_toys.html" class="Hlinks">Shop E-games</a>
	    <a href="ContactUs.html" class="Hlinks">Contact Us</a>
	   </nav>
	   <div class="searchdiv"> <form action="#"> 
		   <input type="text" placeholder="Looking for something specific?.." size="20" class="searchtext" >
		   <button type="submit" class="searchbutton" >Search</button>
		   </form></div>
		   <div> <a href="signup.php" class="signbutton" >
			   <img src="Images/sign in icon.png" alt="sign up" width="29" height="25" title="Sign up/ Register">
			   </a></div>
		<div><a href="#" class="cart">
			<img src="Images/cart.png" alt="Shopping bag" width="31" height="27" title="Shopping cart"></a></div>
	   </div>
	   
   </header>

   <div class="shoppingCart-header">
	<a href="index.php" class="continueShopping">Continue Shopping</a>
	<h1>Shopping Cart</h1>
	<hr>
   </div>

   
   <?php
	require './php/db_connect.php'; // Make sure this path is correct

	$customerID = $_SESSION['user_id'] ?? null;

	if (!isset($_SESSION['user_id'])) {
		echo "Please log in to view your cart.";
		exit;
	}

	// SQL to get cart items for the logged-in customer
	$sql = "SELECT p.Name, p.Price, c.quantity, p.Picture, c.cartID 
			FROM cart c 
			JOIN product p ON c.productID = p.ProductID 
			WHERE c.CustomerID = ?";

	if ($stmt = $conn->prepare($sql)) {
		$stmt->bind_param("i", $customerID);
		$stmt->execute();
		$result = $stmt->get_result();

		echo '<div class="cartItemList">';
		echo '<div class="cartItemList-header">
				<span class="cartItemList-productHeader">Products</span>
				<span class="cartItemList-quantitytHeader">QTY</span>
				<span class="cartItemList-pricetHeader">Price</span>
			</div>';
		echo '<div class="cartItemList-info"><table><tbody>';

		while ($row = $result->fetch_assoc()) {
			$imageData = base64_decode($row['Picture']);
        	$imageSrc = 'data:image/jpeg;base64,' . base64_encode($imageData);
			$productName = $row['Name'];
			$productPrice = $row['Price'];
			$productQuantity = $row['quantity'];
			$cartID = $row['cartID']; // Ensure you retrieve cartID in your SELECT statement

			echo '<tr>
					<td>
						<div class="product">
							<img class="product-img" src="' . $imageSrc . '" alt="' . htmlspecialchars($productName) . '">
							<h4 class="product-label">' . htmlspecialchars($productName) . '</h4>
						</div>
					</td>
					<td>
						<div class="counter">
							<button>-</button>
							<span>' . $productQuantity . '</span>
							<button>+</button>
						</div>
					</td>
					<td>SAR ' . number_format($productPrice, 2) . '</td>
					<td>
						<a href="./php/deleteFromCart.php?cartID=' . $cartID . '" class="delete-btn">
							<i class="fas fa-trash-alt"></i>
						</a>
					</td>
				</tr>';
		}

		echo '</tbody></table></div></div>';
		$stmt->close();
	} else {
		echo "Error preparing statement: " . $conn->error;
	}

	$conn->close();
	?>


   <!-- <div class="giftContainer">
	<div class="giftContainer-header">
		<h3 class="giftContainer-header1">Choose your gift wrapping style</h3>
		<h3 class="giftContainer-header2">Free</h3>
	  </div>

	<div class="wrapping-options">
        <div class="button-row">

            <label for="pinkgift">
                <img src="Images/pinkgift.png" alt="pinkgift" width="80" height="70">
				<input type="radio" name="wrapping-style" id="pinkgift">
            </label>
            <label for="bluegift">
                <img src="Images/bluegift.png" alt="bluegift" width="80" height="70"> 
				<input type="radio" name="wrapping-style" id="bluegift">
            </label>

        </div>
    </div> 


   </div> -->
  
<div class="container">
  <div class="order-summary"><h1> Order Summary </h1></div>

	<form class="promo-inline" action="#">
		<label>Promo Code:
			<input class="input" type="text" id="promocode" placeholder="Enter promo code" name="promocode">
		</label>
		<button type="button">Apply</button>
  </form>

		<?php
		require './php/db_connect.php';

		$customerID = $_SESSION['user_id'] ?? null;
		$subtotal = 0;

		if (!$customerID) {
			echo "Please log in to view your cart.";
			exit;
		}

		$sql = "SELECT p.Name, p.Price, c.quantity, p.Picture 
				FROM cart c 
				JOIN product p ON c.productID = p.ProductID 
				WHERE c.CustomerID = ?";

		if ($stmt = $conn->prepare($sql)) {
			$stmt->bind_param("i", $customerID);
			$stmt->execute();
			$result = $stmt->get_result();

			
			while ($row = $result->fetch_assoc()) {
				$lineTotal = $row['Price'] * $row['quantity'];
				$subtotal += $lineTotal;
				$productImage = 'data:image/jpeg;base64,'.base64_encode($row['Picture']);
				$productName = $row['Name'];
				$productPrice = $row['Price'];
				$productQuantity = $row['quantity'];
			}

			// Display subtotal
			// echo "<div class='subtotal'>Subtotal: SAR ".number_format($subtotal, 2)."</div>";
			echo "<div class='subtotal'>
			<h3 class='subtotal-header'>Subtotal</h3>
			<h3 class='subtotal-number'>SAR ".number_format($subtotal, 2)."</h3>
		  </div>";
			// Placeholder for applying promo codes
			// echo "<form class='promo-inline' action='#' method='post'>
			// 		<label>Promo Code:
			// 			<input class='input' type='text' id='promocode' placeholder='Enter promo code' name='promocode'>
			// 		</label>
			// 		<button type='button' onclick='applyPromoCode()'>Apply</button>
			// 	</form>";

			// Placeholder for total - could be modified by promo code
			// echo "<div class='total'>Total: SAR ".number_format($subtotal, 2)."</div>";
			echo "<div class='total'>
				<h3 class='total-header'>TOTAL</h3>
				<h3 class='total-number'>SAR ".number_format($subtotal, 2)."</h3>
			</div>";
			$stmt->close();
		} else {
			echo "Error preparing statement: " . $conn->error;
		}

		$conn->close();
		?>
		<script>
		function applyPromoCode() {
			var promoCode = document.getElementById('promocode').value;
			// You would typically make an AJAX request here to check the promo code against the database
			// and apply any discounts, then update the total accordingly.
			console.log('Promo code applied:', promoCode); // Placeholder for promo code application logic
		}
		</script>




  <!-- <div class="subtotal">
	<h3 class="subtotal-header">Subtotal</h3>
	<h3 class="subtotal-number">SAR 250.00</h3>
  </div>

  <div class="estimatedDel">
	<h3 class="estimatedDel-header">Estimated Delivery</h3>
	<h3 class="estimatedDel-t">To be calculated</h3>
  </div>
  <hr>
  <div class="total">
	<h3 class="total-header">TOTAL</h3>
	<h3 class="total-number">SAR 250.00</h3>
  </div> -->

  <form action="./php/checkout.php">
	</label>
	<button type="submit" class="checkout-btn">Checkout</button>
	</label>


  </form>
</div>



   <footer>
   <p> &copy Copyright GameXplore All Rights Reserved. </p>
   </footer>
   
   
   </body>
   </html>
	 