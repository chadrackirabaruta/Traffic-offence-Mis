<?php
session_start();
if (isset($_SESSION['license_id']) && isset($_SESSION['driver_email']) && isset($_SESSION['driver_name']) && isset($_SESSION['home_address'])) {
?>


<?php

	$ref_id = $_GET['ref_no'];  
	include("../connection.php");
    include 'pay_parse.php';
    $sql = "SELECT * FROM issued_offences WHERE ref_no = '$ref_id'";
    $res = mysqli_query($conn, $sql);

 ?>

<!DOCTYPE html>
<html>
<head>
    <title>Offence Payment Process</title>
    <link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
        <link type="text/css" href="css/theme.css" rel="stylesheet">
        <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
        <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
            rel='stylesheet'>
        <script src="http://js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
        <script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        /* Adjust styling as needed */
        body {
            background-color: #f8f9fa;
        }
        .modal-content {
            background-color: #ffffff;
        }
    </style>
    <!--Elements inside the head tag includes goes here-->
    <?php 
        include_once '../includes/header.php';
    ?>

</head>


<body class="overlay-scrollbar">

    <!--Top navigation bar includes goes here-->
    <?php 
        include 'includes/topNav.php';
    ?>


    <!--==================================================================================================================================SECTION_03====================================================================================================================================-->

    <!-- Dashboard main content start here =================================================-->
    <div class="reciptwrapper animated fadeIn mt-2">
        <div class="container-fluid d-flex align-items-center justify-content-center">
            <div class="col-md-6">
                <div class="mycard">
                    <div class="mycard-header">
                        <h3 class="mt-4 recipt-head" style="text-transform: uppercase; font-size: 26px; font-weight: 700; text-align: center; letter-spacing: 2px;">
                            Pay your Offence ticket through online
                        </h3>
                        <hr>
                        <?php while($row = mysqli_fetch_array($res)){
                            ?>
                        <h6 class="mycard-heading-charts mt-4" style="font-size: 14px; float: left;">
                            Reference No : <span style="font-weight: 600;"><?php echo $row['ref_no']; ?></span>
                        </h6>
                        <div class="table-responsive-md">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td class="ExtraPaading">License ID</td>
                                        <td><?php echo $row['license_id']; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Driver Name</td>
                                        <td><?php echo $_SESSION['driver_name']; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Class of Vehicle</td>
                                        <td><?php echo $row['class_of_vehicle']; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Traffic Offence</td>
                                        <td><?php echo $row['offence_name']; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Vehicle No</td>
                                     <td><?php echo $row['vehicle_no']; ?></td>
                                    </tr>
                                    <tr>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Issue Date</td>
                                        <td><?php echo $row['issued_date']; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Issue Time</td>
                                        <td><?php echo $row['issued_time']; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Expire Date</td>
                                        <td><?php echo $row['expire_date']; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Court Date</td>
                                        <td><?php echo $row['court_date']; ?></td>
                                    </tr>
                                    <tr>
                                        <td class="ExtraPaading">Court</td>
                                        <td><?php echo $row['court']; ?></td>
                                    </tr>
                                    <tfooter>
                                        <tr style="font-weight: 700; background-color: #c2c2c2;">
                                            <td class="ExtraPaading">Total Amount</td>
                                            <td><input type="text" name="total_amount" value="<?php echo $row['total_amount']; ?>"  disabled Style="background-color:green;color:white"></td>


                                        </tr>
                                    </tfooter>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
  
                <form method="post">

                <div class="control-group"  >
                                                <label class="control-label" for="basicinput" style="background-color:yellow;">Phone number *</label>
                                                <div class="controls">                                         

                                                    <input type="text" name="phone" class="span8 tip"
                                                        value="" required>
                                                </div>
                                            </div>

                                            
                
                                            <div class="model-footer text-right mr-4 mt-4">
                            <a href="pending_offences.php"><span class="btn btn-secondary">Cancel</span></a>
                            
                            <button type="submit" name="paynow" class="btn btn-primary" class="btn btn-primary" >Confirm Pay</button>
                          
                        </div> 

                        </form>



                <?php
                }?>
            </div>
        </div>
    </div>
    <!-- Dashboard main content end here ========================================-->


    <!--Javascripts includes goes here-->
    <?php 
        include '../includes/footer.php';
    ?>
<!-- Modal for payment confirmation -->
<div id="confirmationModal" class="modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Payment successful! Do you want to confirm the payment?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="confirm.php" class="btn btn-primary">Confirm</a>
            </div>
        </div>
    </div>
</div>


<!-- Bootstrap JS (Popper.js and jQuery are required for Bootstrap) -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>


</body>

</html>

<?php

}else{ 
	header("Location: login.php");
	exit();
}

if (isset($_POST['paynow'])) {
    $phone = $_POST['phone'];
    $curl = curl_init();
    $transID = uniqid();
    $calback = "";
    $selectoff = mysqli_query($conn, "SELECT * FROM issued_offences  WHERE ref_no = '$ref_id'");
while ($row = mysqli_fetch_array($selectoff)) {
    $amount= $row['total_amount'];

}
                                     
    if (getenv("TOMS_ENABLE_PAYMENTS") !== "1" || !getenv("TOMS_PAYMENT_API_ID") || !getenv("TOMS_PAYMENT_API_KEY")) {
        http_response_code(503);
        exit("Payment integration is disabled in this portfolio copy.");
    }
    hdev_payment::api_id(getenv("TOMS_PAYMENT_API_ID") ?: ""); //send the api ID to hdev_payment
    hdev_payment::api_key(getenv("TOMS_PAYMENT_API_KEY") ?: ""); //send the api KEY to hdev_payment
    $pay = hdev_payment::pay($phone, $amount, $transID, $calback); //finishing the transaction                                 
    var_dump($pay);//to get payment server response
    $status = $pay->status; //get transaction status if sent or not
    $message = $pay->message; //transaction message 
    if ($status = 1) {

       
}


    $updat_issued_offence = mysqli_query($conn, "UPDATE issued_offences SET status='pending' WHERE ref_no='$ref_id'");
        

    $offenceid=$ref_id;
    $selectoff = mysqli_query($conn, "SELECT * FROM issued_offences  WHERE ref_no = '$ref_id'");
    while ($row = mysqli_fetch_array($selectoff)) {
        $amount1= $row['total_amount'];
        $driver=$row['driver_name'];
        $hisphone=$phone;
       
    
    }
    $dates=date("d/m/Y");
    
    
    
    $data = array(
        "sender" => (getenv("TOMS_SMS_SENDER") ?: "TOMS"),
        "recipients" => $hisphone,
        "message" => "Dear ".$driver." your Traffic offence payment was successfully paid on " .$dates. "your Amount paid was: ".$amount1."RWF",
        "dlrurl" => ""
    );
    $url = "https://www.intouchsms.co.rw/api/sendsms/.json";
    $data = http_build_query($data);
    $username = getenv("TOMS_SMS_USERNAME") ?: "";
    $password = getenv("TOMS_SMS_PASSWORD") ?: "";
        if (getenv("TOMS_ENABLE_SMS") !== "1" || $username === "" || $password === "") {
            http_response_code(503);
            exit("SMS integration is disabled in this portfolio copy.");
        }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_USERPWD, $username . ":" . $password);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    $result = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    echo $result;
    echo $httpcode;
        
          if ($updat_issued_offence = 1) {
    
            echo "<script>window.location='payements_thankyou.php';</script>"; 
         }
         else {
            echo "<script>window.alert('failed to load querry'); window.location='payment.php'; </script>";
    
            }
        }
       


?>