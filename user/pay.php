<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en" class="" style="height: auto;">
<?php require_once('inc/header.php') ?>

<body
    class="sidebar-mini layout-fixed control-sidebar-slide-open layout-navbar-fixed dark-mode sidebar-mini-md sidebar-mini-xs"
    data-new-gr-c-s-check-loaded="14.991.0" data-gr-ext-installed="" style="height: auto;">
    <div class="wrapper">
        <?php require_once('inc/topBarNav.php') ?>
        <?php require_once('inc/navigation.php') ?>

        <div class="content-wrapper bg-dark pt-3" style="min-height: 567.854px;">

            <!-- Main content -->
            <section class="content text-dark">
                <div class="container-fluid">

                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h5 class="card-title">Pay for Service </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <colgroup>
                                    <col width="5%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="15%">
                                    <col width="20%">
                                    <col width="15%">
                                    <col width="10%">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date Time</th>
                                        <th>Owner Name</th>
                                        <th>Service Type</th>
                                        <th colspan="2">Fill Payment Form</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <?php
                                require_once('inc/conn_pay.php');
                                $i = 1;
                                $stmt = $conn->prepare("select * from offences  where status = '0' ");
                                $stmt->execute();
                                $service = $stmt->fetchAll();
                                foreach ($service as $row) {
                                    ?>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">
                                                <?php echo $i++; ?>
                                            </td>
                                            <td>
                                                <?php echo date("Y-m-d H:i", strtotime($row['date_created'])) ?>
                                            </td>
                                            <td>
                                                <?php echo ucwords($row['owner_name']) ?>
                                            </td>
                                            <td class='text-center'>
                                                <?php echo ucwords($row['service_type']) ?>
                                            </td>
                                            <form method="post" action="" class="form-group">
                                                <td>
                                                    <input type="hidden" name="owner"
                                                        value="<?php echo $row['owner_name'] ?>">
                                                    <input type="hidden" name="dats"
                                                        value="<?php echo $row['date_created'] ?>">
                                                    <input type="hidden" name="serv"
                                                        value="<?php echo $row['service_type'] ?>">
                                                    <input type="hidden" name="sid" value="<?php echo $row['id'] ?>">
                                                    <input type="text" name="driver_name" class="form-control"
                                                        placeholder="Driver Name">
                                                </td>
                                                <td>
                                                    <input type="text" name="vehicle_no" class="form-control"
                                                        placeholder="Vehicle Number">
                                                </td>
                                                <td>
                                                    <input type="text" name="place" class="form-control"
                                                        placeholder="Place">
                                                </td>
                                                <td>
                                                    <input type="date" name="issued_date" class="form-control"
                                                        placeholder="Issued Date">
                                                </td>
                                                <td>
                                                    <input type="time" name="issued_time" class="form-control"
                                                        placeholder="Issued Time">
                                                </td>
                                                <td>
                                                    <input type="date" name="expire_date" class="form-control"
                                                        placeholder="Expire Date">
                                                </td>
                                                <td>
                                                    <input type="date" name="court_date" class="form-control"
                                                        placeholder="Court Date">
                                                </td>
                                                <td>
                                                    <input type="text" name="court" class="form-control"
                                                        placeholder="Court">
                                                </td>
                                                <td>
                                                    <input type="number" name="total_amount" class="form-control"
                                                        placeholder="Total Amount">
                                                </td>
                                                <td>
                                                    <button type="submit" name="pay" class="btn btn-primary">Charge</button>
                                                </td>
                                            </form>
                                        </tr>
                                    </tbody>
                                <?php } ?>
                            </table>
                            <?php
                            include 'inc/conn_pay.php';
                            include 'pay_parse.php';

                                if (isset($_POST['paynow'])) {
                                    $phone = $_POST['phone'];
                                    $id = $ref_id;
                                    $curl = curl_init();
                                    $transID = uniqid();
                                    $calback = "";
                                    $price= $_POST['total_amount'];
                                    $phone1 = "$phone";

                                $transID = uniqid();
                                $calback = "";

                                // REQUEST PAYMENT
                                if (getenv("TOMS_ENABLE_PAYMENTS") !== "1" || !getenv("TOMS_PAYMENT_API_ID") || !getenv("TOMS_PAYMENT_API_KEY")) {
        http_response_code(503);
        exit("Payment integration is disabled in this portfolio copy.");
    }
    hdev_payment::api_id(getenv("TOMS_PAYMENT_API_ID") ?: "");
                                hdev_payment::api_key(getenv("TOMS_PAYMENT_API_KEY") ?: "");

                                $pay = hdev_payment::pay($driverName, $totalAmount, $transID, $calback);

                                $status = $pay->status;
                                $message = $pay->message;

                                if ($status == 1) {
                                    // make query here
                           
                                   $updat_issued_offence = mysqli_query($conn, "UPDATE issued_offences SET status='$status' WHERE ref_no='$ref_id'");

                                    if ($insertQuery == 1) {
                                        echo "<script>window.location='payements_thankyou.php';</script>"; 
                                    } else {
                                        echo "<script>window.alert('failed to load query'); window.location='payment.php'; </script>";
                                    }
                                } else {
                                    echo "<script>window.alert('transaction was not successfuly sent'); window.location='payment.php'; </script>";
                                }
                            }
                            ?>

                        </div>
                    </div>
                    <noscript>
                        <style>
                            .m-0 {
                                margin: 0;
                            }

                            .text-center {
                                text-align: center;
                            }

                            .text-right {
                                text-align: right;
                            }

                            .table {
                                border-collapse: collapse;
                                width: 100%
                            }

                            .table tr,
                            .table td,
                            .table th {
                                border: 1px solid gray;
                            }
                        </style>
                    </noscript>
                </div>
            </section>
        </div>

        <?php require_once('inc/footer.php') ?>
    </body>
</html>
<script>
    $(document).ready(function () {
        $('.table').DataTable();
    })
</script>
