<?php
session_start();

if (isset($_SESSION['id']) && isset($_SESSION['admin_email'])) {
    include "../connection.php";

    if (isset($_POST['change-email'])) {
        $changeemail = $_POST['changeemail'];
        $phone = $_POST['changephone']; // Add this line to get the phone input

        $user_data = 'changeemail=' . $changeemail . '&phone=' . $phone;

        if (empty($changeemail) || empty($phone)) {
            header("Location: profile.php?error=Admin Email and Phone are required!&$user_data");
            exit();
        } else {
            $sql = "SELECT * FROM admins WHERE admin_email=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $changeemail);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                header("Location: profile.php?error=You entered old admin email; Nothing to change.&$user_data");
                exit();
            } else {
                // Assuming that the phone field is present in your admins table
                $updateSql = "UPDATE admins SET admin_email=?, phone=?";
                $updateStmt = mysqli_prepare($conn, $updateSql);
                mysqli_stmt_bind_param($updateStmt, "ss", $changeemail, $phone);
                mysqli_stmt_execute($updateStmt);

                header("Location: profile.php?success=Admin email and phone changed successfully.");
                exit();
            }
        }
    } else {
        header("Location: profile.php?error=Error Occurred.");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
