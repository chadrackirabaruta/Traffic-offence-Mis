<?php
include "../connection.php";
session_start();

if(isset($_POST['verifycode'])){
    $OTPverify = mysqli_real_escape_string($conn, $_POST['verify']);
    
    // Retrieve the verification code stored in the session
    $expectedVerificationCode = $_SESSION['verification_code'];

    if(empty($OTPverify)){
        header("Location: verification-code.php?error=Verification code is required!");
        exit();
    } else {
        if ($OTPverify == $expectedVerificationCode) {
            // Verification code is correct

            // Reset the stored verification code in the session
            unset($_SESSION['verification_code']);

            // Update the 'code' column to 0 in the database
            $newQuery = "UPDATE driver SET code = 0 WHERE code = $OTPverify";
            $run = mysqli_query($conn, $newQuery);

            if ($run) {
                header("location: new-password.php");
                exit();
            } else {
                header("Location: verification-code.php?error=Failed to update verification status!");
                exit();
            }
        } else {
            // Invalid verification code
            header("Location: verification-code.php?error=Invalid Verification code!");
            exit();
        }
    }
} else {
    header("location: verification-code.php");
    exit();
}
?>
