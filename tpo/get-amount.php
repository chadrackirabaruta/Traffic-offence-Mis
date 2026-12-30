<?php
include "../connection.php";

if (isset($_GET['offence_name'])) {

    $offence_name = mysqli_real_escape_string($conn, $_GET['offence_name']);

    $query = "SELECT * FROM offences WHERE offence_name = '$offence_name'";
    $result_set = mysqli_query($conn, $query);

    $amount_list = "";
    while ($result = mysqli_fetch_assoc($result_set)) {
        $amount_list .= "<option value=\"{$result['offence_amount']}\">{$result['offence_amount']}</option>";
    }
    echo $amount_list;
} else {
    echo "<option>Error</option>";
}
?>
