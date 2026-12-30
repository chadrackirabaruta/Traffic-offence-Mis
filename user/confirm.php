<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Payment</title>
    <!-- Bootstrap CSS -->

</head>
<body>

</body>
</html>
<?php

if (isset($_POST['confirm'])) {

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
