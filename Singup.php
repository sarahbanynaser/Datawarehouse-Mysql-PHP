<?php
session_start();

include("config.php"); 
include("header.php"); 



if(isset($_POST['Submit']))
{
	
	
	




$Name=mysqli_real_escape_string($Connection,$_POST['Name']);
$Email_Address=mysqli_real_escape_string($Connection,$_POST['Email_Address']);
$Password=mysqli_real_escape_string($Connection,$_POST['Password']);



$query = mysqli_query($Connection,"SELECT * FROM users WHERE Email_Address='$Email_Address'"); 
		









if (mysqli_num_rows($query)>0)
{



echo "<script language='JavaScript'>
			  alert ('Sorry ! This Email Address Is Already Exist !');
      </script>";

	
}else{
	
	
	
	

$insert = mysqli_query($Connection,"insert into users (Name,Email_Address,Password) values ('$Name','$Email_Address','$Password')");


echo "<script language='JavaScript'>
			  alert ('Thank You For Registeration ! You Can Login Now !');
      </script>";
	
echo '  <script language="JavaScript">
            document.location="Login.php";
        </script>';



}
}

?>


      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="py-5">

        <div class="container">
          
		  <br><br><br><br><br>
		  <center>
                <form  name="contact-form" method="post" action="#">
                <div class="col-md-6 col-sm-6 col-xs-12">
                   
                  <div class="form-group">
					Name
                        <input type="text" name="Name" id="email" class="form-control" required="required" placeholder="Name">
                    </div>
					
					<br><br>
					
                    <div class="form-group">
					Email Address
                        <input type="email" name="Email_Address" id="email" class="form-control" required="required" placeholder="Email Address">
                    </div>
					
					<br><br>
					<div class="form-group">
					Password
                        <input type="password" name="Password" id="email" class="form-control" required="required" placeholder="Password">
                    </div>
					
					
                </div>
				
				
				<br><br>
				
				
                <div class="col-md-6 col-sm-6 col-xs-12">
                   
                    <div class="form-group">
                        <button id="submit_btn" name="Submit" class="btn  btn-primary"> Signup <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
                   
				   </div>

                </div>
				
                </form>
            
			
			
			
			
        </div>
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->




     

 <?php

include("footer.php"); 



?>
   