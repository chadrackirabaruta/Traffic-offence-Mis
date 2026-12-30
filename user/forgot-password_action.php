<?php
    include "../connection.php";
    session_start();

    if(isset($_POST['forgot_password'])) {
        $email = $_POST['email'];
        $_SESSION['email'] = $email;

        // Check if the email exists in the database
        $emailCheckQuery = "SELECT * FROM driver WHERE driver_email = '$email'";
        $emailCheckResult = mysqli_query($conn, $emailCheckQuery);

        if(mysqli_num_rows($emailCheckResult) == 0) {
            // Email does not exist in the database
            header("Location: forgot-password.php?error=Email Address not found in our records");
            exit();
        }

        // Retrieve the phone number associated with the email
        $row = mysqli_fetch_assoc($emailCheckResult);
        $hisphone = $row['phone']; // Assuming 'driver_phone' is the column in your database storing the phone number

        // Generate a random verification code
        $verificationCode = mt_rand(100000, 999999);

        // Store the verification code in the session for later verification
        $_SESSION['verification_code'] = $verificationCode;

        // Your SMS sending parameters
        $dates = date("d/m/Y");
        $amount1 = ''; // You may customize this part as needed

        // SMS sending data
        $data = array(
            "sender" => (getenv("TOMS_SMS_SENDER") ?: "TOMS"),
            "recipients" => $hisphone,
            "message" => "Your verification code is: $verificationCode",
            "dlrurl" => ""
        );

        // SMS API endpoint
        $url = "https://www.intouchsms.co.rw/api/sendsms/.json";
        
        // SMS API credentials
        $username = getenv("TOMS_SMS_USERNAME") ?: "";
        $password = getenv("TOMS_SMS_PASSWORD") ?: "";
        if (getenv("TOMS_ENABLE_SMS") !== "1" || $username === "" || $password === "") {
            http_response_code(503);
            exit("SMS integration is disabled in this portfolio copy.");
        }

        // Set up cURL for sending SMS
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $username . ":" . $password);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

        // Execute cURL and get the result
        $result = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        // Close cURL connection
        curl_close($ch);

        // Check if SMS was sent successfully
        if ($httpcode == 200) {
            // Redirect to a verification page
            header("Location: verification-code.php");
            exit();
        } else {
            // Handle SMS sending failure
            header("Location: forgot-password.php?error=Failed to send verification code via SMS");
            exit();
        }
    }
?>
