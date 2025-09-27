<?php
session_start();

include("config.php"); 
include("header.php"); 



if(isset($_POST['Submit']))
{

	
$Email_Address = $_POST['Email_Address'];
$Password = $_POST['Password'];



$query = mysqli_query($Connection,"SELECT * FROM users WHERE (Email_Address='$Email_Address' AND Password='$Password') AND Admin='1'"); 
		

if (mysqli_num_rows($query)>0)
{
$row=mysqli_fetch_array($query);
$A_ID=$row['ID'];
$_SESSION['A_Log'] = $A_ID;



	echo '<script language="JavaScript">
            document.location="Admin/index.php";
          </script>';


}
else
{
	
	
	echo "<script language='JavaScript'>
			  alert ('Sorry ! Check Your Admin Access Information !');
      </script>";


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
                        <button id="submit_btn" name="Submit" class="btn  btn-primary"> Login <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
                   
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
   