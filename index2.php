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

?>


      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="py-5">

        <div class="container">
     
	 
	 
	 
<br><br>
<br><br>
	 
	 	<center>
<form method="GET" action="">
    <label for="min_price">Min Price:</label>
    <input type="number" id="min_price" name="min_price" step="0.01" min="0">

    <label for="max_price">Max Price:</label>
    <input type="number" id="max_price" name="max_price" step="0.01" min="0">
<br><br>
    <button type="submit" class="btn btn-primary">Filter</button>
</form>
</center>
<br><br>

<div class="row">
   <?php
    $min_price = isset($_GET['min_price']) ? $_GET['min_price'] : 0;
    $max_price = isset($_GET['max_price']) ? $_GET['max_price'] : PHP_INT_MAX;

    $sql = "SELECT * FROM services WHERE Price BETWEEN $min_price AND $max_price ORDER BY ID DESC";
    $sql1 = mysqli_query($Connection, $sql);

    while ($row1 = mysqli_fetch_array($sql1)){
        $S_ID = $row1['ID'];
        $S_Name = $row1['Name'];
        $S_Description = $row1['Description'];
        $S_Price = $row1['Price'];
    ?>
    
  <style>
    .service-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px; /* Adjust the space between each service card */
    }

    .service-card {
        flex: 1 1 calc(25% - 20px); /* Adjusts the width of each card, you can change 25% to any value depending on the number of services per row */
        box-sizing: border-box;
    }

    @media (max-width: 768px) {
        .service-card {
            flex: 1 1 calc(50% - 20px); /* For smaller screens, two services per row */
        }
    }

    @media (max-width: 480px) {
        .service-card {
            flex: 1 1 100%; /* For very small screens, one service per row */
        }
    }
</style>

<div class="service-container">
    <form id="paypalForm<?php echo $S_ID; ?>" action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post" class="service-card">
        <input type="hidden" name="cmd" value="_xclick">
        <input type="hidden" name="business" value="business-ebusiness@mycomoany.com">
        <input type="hidden" name="item_name" value="<?php echo $S_Name; ?>">
        <input type="hidden" name="currency_code" value="USD">

        <div class="benefits_1_single mb-50">
            <i class="lnr lnr-list"></i>
            <h6><?php echo $S_Name; ?></h6>
            <p><?php echo $S_Description; ?></p>
            <p style="color:red">Price per unit: $<?php echo $S_Price; ?> </p>
            
            <label for="qnt<?php echo $S_ID; ?>">Quantity:</label>
            <input type="number" id="qnt<?php echo $S_ID; ?>" name="qnt" value="1" min="1" onchange="updateTotalPrice(<?php echo $S_ID; ?>, <?php echo $S_Price; ?>)" required>

            <p style="color:red">Total Price: $<span id="total_price<?php echo $S_ID; ?>"><?php echo $S_Price; ?></span></p>
            <input type="hidden" id="amount<?php echo $S_ID; ?>" name="amount" value="<?php echo $S_Price; ?>">

            <input type="hidden" id="return<?php echo $S_ID; ?>" name="return" value="">
            <input type="hidden" name="cancel_return" value="http://localhost/Datawarehouse/Cancel.php">

            <input type="image" src="https://www.paypalobjects.com/en_US/i/btn/btn_buynow_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">
        </div>
    </form>
</div>


      <script>
        // Function to update the total price based on quantity and set return URL
        function updateTotalPrice(serviceID, pricePerUnit) {
            var quantity = document.getElementById('qnt' + serviceID).value;
            var totalPrice = quantity * pricePerUnit;

            // Update the displayed total price
            document.getElementById('total_price' + serviceID).textContent = totalPrice.toFixed(2);

            // Update the hidden amount field with the total price
            document.getElementById('amount' + serviceID).value = totalPrice.toFixed(2);

            // Update the return URL to include the correct quantity, total price, and service ID
            var returnUrl = "http://localhost/Datawarehouse/Thank_You.php?service_id=" + serviceID + "&qnt=" + quantity + "&total_price=" + totalPrice.toFixed(2);
            document.getElementById('return' + serviceID).value = returnUrl;

            return true; // Allows the form to submit
        }

        // Initialize the custom field on page load
        updateTotalPrice(<?php echo $S_ID; ?>, <?php echo $S_Price; ?>);
    </script>


    <?php
    }
?>

 
</div>
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 </div>

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->




      <!-- ============================================-->
      <!-- <section> begin ============================-->
     
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
     

 <?php

include("footer.php"); 



?>
   