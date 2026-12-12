<!DOCTYPE html>
<!-- Done by Ghala Alboqami-->
<html>
<head>
    <meta charset="utf-8">
    <title>Sign Up</title>
    <style type="text/css">
        /*style of the interface*/
        .header
        {
            background-color: #17103F;
			font-Family: arial, helvetica , sans-serif;
            border-bottom-style: double;
            color: #EDEFF5;
            text-align: center;
            position: relative;
            z-index: 1;
            padding-top: 7em;
        }
        .logo
         {
            position : absolute;
		   	left: 1.8%;
			top: 3%;
            z-index: 3;
         }
         body
         {
            background-color: #17103F;
            color: #EDEFF5 ;
            text-align: center;
         }
         .signup
         {
            width: 500px;
            color: #EDEFF5;
            margin:  auto;
            position: absolute;
            left: 40%;
            display: inline-block;
         }
         /* Input Box Styles */
         .signup .inputbox
         {
            width: 80%;
            height: 35px;
            margin:  auto;
            margin-top: 1px;
            margin-bottom: 1px;
            text-align: justify;
            position: relative; 
         }
         .box
        {
            
            background: #EDEFF5;
            display: inline-block;
        }
         input
         {
            width: calc(100%-40px);
            height: 90%;
            background:#EDEFF5 ;
            color: #17103F;
            font-weight: bold;
            border:none;
            outline: none;
            border: 2px solid rgba(223, 224, 242, 0.263);
            border-radius: 40px;
            
         }
         /*sign up container style*/
         .container
         {
	        position : relative;
		    top: 1.5%;
		    background-color: #17103F;
		    margin: auto;
		    width: 500px;
		    height: 260px;
		    border-radius:10px;
		    color: #EDEFF5;
		    margin-top: 10px;
		    margin-bottom: 10px;
		
         }
        /* Container Paragraph Styles */
         .container p
         {
             position: relative;
             margin-top: 5px;
         }
         label
        {
             font-weight: bold;
             font-size: larger;
        }
    
        footer
        {
             border-top-style: double;
		     border-top-color: #EDEFF5;
	         color: #EDEFF5;
		     font-size:.9em;
		     text-align: center;
        }
        /*link in footer style*/
        footer a
        {
             color: #EDEFF5;
        }
         /*buttons style*/
        .Signup input[type="submit"],
        .Signup input[type="reset"] {
            font-size: medium;
        }

        .Signup input[type="submit"]:hover,
        .Signup input[type="reset"]:hover {
            background: #B9B9B9;
        }
        /* terms (the pdf) Link Styles */
        .terms a
        {
            color:#B9B9B9;
        }
        /* Login Link Styles */
        .login a
        {
            color: #B9B9B9;
        }
       
    </style>
</head>
<body>
<?php
    // Display error message if set
    if (isset($_SESSION['error_message'])) {
        echo '<p style="color: red;">' . $_SESSION['error_message'] . '</p>';
        // Clear the message after displaying it once
        unset($_SESSION['error_message']);
    }
?>
<!--logo-->
    <a href="index.php"><img src=".\Assests\logo_white_font.png" alt="GameXplore" width="230" height="140"class="logo"></a>
<div class="header">

    <h1>Sign Up</h1>
    <h3>Ready to play? Sign Up at GameXplore and start your journey today!</h3>

</div>
<br>
<!-- Signup Form -->
<div class="Signup">

    <div class="container">
    <form method="POST" action="./php/signup_process.php">
        <!--nested classes-->
       <p class="inputbox"> <label>First Name:
        <input name="fname"  id="fname_input" type="text" placeholder="Enter your first name." required  class="box"></label></p>
       
        <p class="inputbox"><label>Last Name:
        <input name="lname"  id="lname_input" type="text" placeholder="Enter your last name." required class="box"></label></p>
        
        <p class="inputbox"><label>User Name:
        <input name="uname"  id="uname_input" type="text" placeholder="Enter your user name." required class="box" ></label></p>
        
        <p class="inputbox"><label>Email:  
        <input name="email"  id="email_input" type="email" placeholder="Enter your email." required class="box" ></label></p>
        
        <p class="inputbox"><label>Password:
        <input name="password"  id="pass_input" type="password" placeholder="Enter your password." required class="box"></label></p>
        
        <p class="inputbox"><label>Confirm Password:
        <input name="cpassword"  id="passc_input" type="password" placeholder="Reenter your password." required class="box"></label></p>
        
       <p><input type="submit" value="Sign up">
        <input type="reset" value="Reset"></p>
    </form>
</div>

</div>
<!--terms and condtions / checkbox-->
<div class="terms">
    <!--the link redirect to pdf file in diffrent window-->
<p>By checking the box, you agree to our <a target="_blank" href="terms.pdf">Terms and conditions.</a></p>
<label>I agree to the terms and conditions.</label>
<input name="terms"  id="terms_check" type="checkbox" value="I agree to the terms and conditions.">
</div>

<!--redirect to login interface-->
<div class="login">
<p>Already have an account? <a href="login.php">Login here!</a></p>
</div>

<footer>
    <p>&copy; Copyright GameXplore - All Rights Reserved </p>
    <p><a href="ContactUs.html">Contact us</a></p>
</footer>
</body>
</html>
