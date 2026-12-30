<?php
include "../connection.php";

$query = "SELECT * FROM offences";
$result_set = mysqli_query($conn, $query);

$offence_name_list = "";
while ($result = mysqli_fetch_assoc($result_set)) {
    $offence_name_list .= "<option value=\"{$result['offence_name']}\">{$result['offence_name']}</option>";
}

session_start();
if (isset($_SESSION['police_id']) && isset($_SESSION['officer_email']) && isset($_SESSION['officer_name']) && isset($_SESSION['police_station']) && isset($_SESSION['court'])) {
    include "../connection.php";
    error_reporting(0);

    if (isset($_POST['search'])) {
        $dlno = $_POST['licenseid'];

        if (empty($dlno)) {
            header("Location: add_new_offence.php?error=License ID search required!");
            exit();
        } else {
            $sql = mysqli_query($conn, "SELECT * FROM driver WHERE license_id='$dlno'");

            if (mysqli_num_rows($sql)) {
                $res = mysqli_fetch_assoc($sql);
            } else {
                header("Location: add_new_offence.php?error=Invalid License ID!");
                exit();
            }
        }
    }

    if (isset($_POST['issuefine'])) {
        $license = $_POST['license'];
        $drivername = $_POST['drivername'];
        $homeaddress = $_POST['homeaddress'];
        $classofvehicle = $_POST['classofvehicle'];
        $policeid = $_POST['policeid'];
        $officername = $_POST['officername'];
        $policestation = $_POST['policestation'];
        $court = $_POST['court'];
        $issuedate = $_POST['issuedate'];
        $issuetime = $_POST['issuetime'];
        $expiredate = $_POST['expiredate'];
        $courtdate = $_POST['courtdate'];
        $place = $_POST['place'];
        $vehicleno = $_POST['vehicleno'];
        $offence_name = $_POST['offence_name'];
        $fineamount = $_POST['district'];

        $user_data = 'license=' . $license . '&drivername=' . $drivername . '&homeaddress=' . $homeaddress . '&classofvehicle=' . $classofvehicle . '&place=' . $place;

        if (empty($license)) {
            header("Location: add_new_offence.php?error=Please Search Licence ID&$user_data");
            exit();
        } else if (empty($drivername)) {
            header("Location: add_new_offence.php?error=Please Search Licence ID&$user_data");
            exit();
        } else if (empty($homeaddress)) {
            header("Location: add_new_offence.php?error=Please Search Licence ID&$user_data");
            exit();
        } else if (empty($classofvehicle)) {
            header("Location: add_new_offence.php?error=Please Search Licence ID&$user_data");
            exit();
        } else if (empty($place)) {
            header("Location: add_new_offence.php?error=Place is required!&$user_data");
            exit();
        } else if (empty($vehicleno)) {
            header("Location: add_new_offence.php?error=Vehicle Number is required!&$user_data");
            exit();
        } else if (empty($offence_name)) {
            header("Location: add_new_offence.php?error=offence_name is required!&$user_data");
            exit();
        } else {
            include "../connection.php";
            $sql2 = "INSERT INTO issued_offences(police_id, license_id, vehicle_no, class_of_vehicle, place, issued_date, issued_time, expire_date, court, court_date, offence_name, total_amount, status, paid_date)VALUES('$policeid', '$license', '$vehicleno', '$classofvehicle', '$place', '$issuedate', '$issuetime', '$expiredate', '$court', '$courtdate', '$offence_name', '$fineamount', 'pending', NOW())";
            $result2 = mysqli_query($conn, $sql2);
            if ($result2) {
                header("Location: add_new_offence.php?success=Added Successfully");
                exit();
            } else {
                header("Location: add_new_offence.php?error=Unknown error occurred!");
                exit();
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Report Offence| Traffic Police Officer</title>
        <?php include_once '../includes/header.php'; ?>
    </head>

    <body class="overlay-scrollbar">
        <?php include 'includes/topNav.php'; ?>
        <div class="leftsidebar overlay-scrollbar scrollbar-hover">
            <!-- ... Your existing left sidebar HTML code ... -->
        </div>

        <div class="dashwrapper animated fadeIn">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                <div class="container-fluid">
                    <h1 class="mt-4">Report Offence</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Report Offence</li>
                    </ol>
                    <?php if (isset($_GET['error'])) { ?>
                        <div class="alert alert-danger" id="success-alert">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo $_GET['error']; ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php } ?>
                    <?php if (isset($_GET['success'])) { ?>
                        <div class="alert alert-success" id="success-alert">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $_GET['success']; ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php } ?>
                    <div class="card mb-4">
                        <div class="card-body p-lg-5">
                            <form action="" method="POST">
                                <!-- ... Your existing form HTML code ... -->
                                <h3 class="mt-4">Traffic Offence & Amount</h3>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="province">Select Offence</label>
                                        <select class="form-control custom-select" name="province" id="province" onchange="fineselect();">
                                            <option>Please Select Offence</option>
                                            <?php echo $offence_name_list; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="district">Total Offence Amount</label>
                                        <select class="form-control custom-select" name="district" id="district">
                                            <option>Amount</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <input type="hidden" class="form-control" id="offence_name" name="offence_name" placeholder="offence_name">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary" name="issuefine"><i class="fas fa-plus-circle"></i> Issue Offence</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../includes/footer.php'; ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.0/jquery.min.js"></script>
        <script>
            $(document).ready(function () {
                $("#province").on("change", function () {
                    var offence_nameId = $("#province").val();
                    var getURL = "get-amount.php?offence_name=" + offence_nameId;
                    $.get(getURL, function (data, status) {
                        $("#district").html(data);
                    });
                });
            });

            function fineselect() {
                var d = document.getElementById("province");
                var displaytext = d.options[d.selectedIndex].text;
                document.getElementById("offence_name").value = displaytext;
            }
        </script>
    </body>

    </html>

    <?php
} else {
    header("Location: index.php");
    exit();
}
?>
