<!DOCTYPE html>
<!-- Done by Ghala Alboqami-->
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <!--external style sheet to import icons in the i class-->
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <style type="text/css">
         /*Embeded style*/
         .header
         {
            background-color: #17103F;
			   font-Family: arial, helvetica , sans-serif;
            border-bottom-style: double;
            color: #EDEFF5;
            text-align: center;
            position: relative;
            padding-top: 7em;
            z-index: 1;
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
         /*login form style*/
         .login
         {
            
            width: 500px;
            color: #EDEFF5;
            margin: 0 auto;
            text-align: center;
            
         }
         .login .inputbox 
         {
            width: 70%;
            height: 50px;
            margin: 30px auto;
            background: #EDEFF5;
            position: relative;
         }
        
         input
         {
            width: calc(100%-40px);
            height: 90%;
            background:#EDEF ;
            color: #17103F;
            font-weight: bold;
            border:none;
            outline: none;
            border: 2px solid rgba(223, 224, 242, 0.263);
            border-radius: 40px;
         }
         /*icons positioning*/
          .inputbox i
         {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            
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
        /*footer link style*/
        footer a
        {
         color: #EDEFF5;
        }
        /*buttons style*/
        .login input[type="submit"],
        .login input[type="reset"]{
         font-size: medium;
        }
        .login input[type="submit"]:hover,
        .login input[type="reset"]:hover
         {
            background: #B9B9B9;
         }
         .forgetpass p
         {
            font-size: large;
         }

         .forgetpass 
         {
            font-family: arial, helvetica , sans-serif;
            background: #17103F;
            position: relative;
            margin-bottom: 20px;

         }

        .show-btn
         {
          padding: 10px 20px;
          font-size: 20px;
          font-weight: 500;
          color: white;
          cursor: pointer;
          background: rgba(223, 224, 242, 0.263);
          position: absolute;
          top: 145%;
          left: 50%;
          transform: translate(-50%, -50%);
          display: block;
          margin: 0 auto;
         } 

        .forgetpass input[type="checkbox"] 
        {
         display: none;
        }

        #show:checked ~ .container
        {
         display: block;
        }
      /* Forget Password Container Styles */
        .container
         {
         display: none;
         width: 350px;
         padding: 20px;
         border-radius: 4px;
         background: #17103F;
         border: 1px solid rgba(223, 224, 242, 0.263);
         position: absolute;
         top: 50%;
         left: 50%;
         transform: translate(-50%, -50%);
         }

        .container .close-btn
         {
         position: absolute;
         right: 20px;
         top: 15px;
         font-size: 25px;
         cursor: pointer;
        }

        .close-btn:hover 
        {
        color: red;
        }
        .forgetpass
        {
            text-align: center;
        }
        /* Forget Password Heading Styles */
        .forgetpass h1 
        {
         text-align: center;
         color: white;
          font-weight: bold;
          text-transform: uppercase;
        }

        .forgetpass form 
        {
         margin: 20px;
        }

       .forgetpass label
        {
        display: block;
        color: white;
        font-size: 18px;
        margin-top: 10px;
        }

       .forgetpass input
        {
        display: block;
        width: 90%;
        background: #EDEFF5;
        border: none;
        outline: none;
        border-bottom: 1px solid white;
        padding: 10px;
        color: black;
        }
       /* Restore Button Styles */
        button 
        {
         display: block;
         width: 95%;
         padding: 8px;
         border: none;
         outline: none;
         background: #EDEFF5;
         color: #17103F;
         font-size: 20px;
         font-weight: bold;
         cursor: pointer;
         margin-top: 20px;
        }


        </style>
    </head>
    <body>
      <!-- login -->

      <!--logo-->
        <a href="index.php"><img src=".\Assests\logo_white_font.png" alt="GameXplore" width="230" height="140" class="logo"></a> 
      
        <div class="header">
        <h1>Login</h1>
        <h3>Your gaming journey continues here! login to GameXplore to see our latest offerings!</h3>
        </div>
        <br>
      <!--user type radio button-->
        <label>Welcome back! Who are you?</label>
      <!--login form-->
     <div class="login">
     <form method="post" action="./php/login_process.php">
        <label>User Name :</label>
        <i class='bx bxs-user' ></i>
        <input name="username"  id="uname_input" type="text" placeholder="Enter your user name." required class="inputbox" autofocus>
        <label>Password :</label>
        <i class='bx bxs-lock-alt' ></i>
        <input name="password"  id="pass_input"type="password" placeholder="Enter your password." required class="inputbox">
        <br>
      
        <input type="submit" value="Login">
    
        <input type="reset" value="Reset">
      </div>
    </form>
    <br>
    <!--forget the password class-->
    <div class="forgetpass">
    <p>Forget your password? Click down below!</p> 
    <input type="checkbox" id="show">
    <label for="show" class="show-btn">View Form</label>
    <div class="container">
      <label for="show" class="close-btn" title="close">×</label>
      <h1>Restore password </h1>
      <form action="#">
          <label>Email</label>
          <input name="Remail" id="email_input" type="email"placeholder="Enter your email." autofocus required>
          <button>Restore</button>
      </form>
      <p>A link will be sent to your email to restore your password</p>
  </div>
   </div>
    <br>
   <!--footer with redirect to contact us interface-->
    <footer><p> &copy; Copyright GameXplore - All Rights Reserved </p>
      <p><a href="ContactUs.html">Contact us</a></p>
   </footer>
    </body>
</html>