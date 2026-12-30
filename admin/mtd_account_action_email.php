<?php
session_start();

if (isset($_SESSION['id']) && isset($_SESSION['admin_email'])) {
    include "../connection.php";

    if (isset($_POST['change-email'])) {
        $changeemail = $_POST['changeemail'];
        $phone = $_POST['phone']; // Add this line to get the phone input

        $user_data = 'changeemail=' . $changeemail . '&phone=' . $phone;

        if (empty($changeemail) || empty($phone)) {
            header("Location: mtd_account.php?error=MTD Email and Phone are required!&$user_data");
            exit();
        } else {
            $sql = "SELECT * FROM mtd WHERE mtd_email=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $changeemail);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                header("Location: mtd_account.php?error=You entered old MTD email; Nothing to change.&$user_data");
                exit();
            } else {
                // Assuming that the phone field is present in your mtd table
                $updateSql = "UPDATE mtd SET mtd_email=?, phone=?";
                $updateStmt = mysqli_prepare($conn, $updateSql);
                mysqli_stmt_bind_param($updateStmt, "ss", $changeemail, $phone);
                mysqli_stmt_execute($updateStmt);

                header("Location: mtd_account.php?success=MTD email and phone changed successfully.");
                exit();
            }
        }
    } else {
        header("Location: mtd_account.php?error=Error Occurred.");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
