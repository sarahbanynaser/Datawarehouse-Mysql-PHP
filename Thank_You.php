<?php

session_start();




include("config.php"); 
include("header2.php"); 


$U_ID = $_SESSION['U_Log'];


if (!$_SESSION['U_Log'])
echo '<script language="JavaScript">
 document.location="Login.php";
</script>';




$sql = mysqli_query($Connection,"SELECT * FROM users where ID='$U_ID'"); 
$row = mysqli_fetch_array($sql);


$Name=$row['Name'];
$Email_Address=$row['Email_Address'];
$Password=$row['Password'];

$service_id = $_GET['service_id'];
$user_id = $_GET['user_id'];
$qnt = $_GET['qnt'];
$total_price = $_GET['total_price'];

$sql = "INSERT INTO orders (User_ID, Service_ID, QNT, Total_Price) VALUES ('$U_ID', '$service_id', '$qnt', '$total_price')";

mysqli_query($Connection, $sql);

$sql2 = mysqli_query($Connection,"SELECT * FROM services where ID='$service_id'"); 
$row2 = mysqli_fetch_array($sql2);


$SName=$row2['Name'];





$sql3 = mysqli_query($Connection,"SELECT * FROM orders where User_ID='$U_ID' order by ID DESC"); 
$row3 = mysqli_fetch_array($sql3);
$Order_ID = $row3['ID'];






?>


      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="py-5">

        <div class="container">
     
	 
	 
	 
	  <style>
        .print-area {
            border: 1px solid #000;
            padding: 20px;
            margin: 20px 0;
        }
        .print-area h3 {
            margin-top: 0;
        }
        .print-area p {
            margin: 5px 0;
        }
    </style>	
						
						<h1>Thank You for Your Order From Datawarehouse!</h1>

<!-- Order Details Print Area -->
<div class="print-area" id="printArea">
<center><img src="assets/img/icons/logo.png"/>

    <h3>Order Details</h3>
    <p><strong>Order ID:</strong> <?php echo $Order_ID; ?></p>
    <p><strong>Service Name:</strong> <?php echo $SName; ?></p>
    <p><strong>Quantity:</strong> <?php echo $qnt; ?></p>
    <p><strong>Total Price:</strong> $<?php echo $total_price; ?></p>
    <p><strong>Order Date:</strong> <?php echo date("Y-m-d H:i:s"); ?></p>
</div>

<!-- Print Button -->
<button onclick="printDiv('printArea')">Print Order Details</button>

<script>
// Function to print the order details
function printDiv(divId) {
    var printContents = document.getElementById(divId).innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;
}
</script>

	<center><a href="index2.php" class="btn btn-primary">Back To Home</a></center>


	 
	 
	 
	 
	 
	 
	 
	 
	 
	 </div>

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->




      <!-- ============================================-->
      <!-- <section> begin ============================-->
     
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
     

 <?php

include("footer.php"); 



?>
   