<?php 

session_start();
include "../connection.php";

if (isset($_POST['offencesid']) && isset($_POST['description'])
    && isset($_POST['offence_name']) && isset($_POST['offencesamount'])) {

	function validate($data){
       $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}

	$offencesid = validate($_POST['offencesid']);
	$description = validate($_POST['description']);
	$offence_name = validate($_POST['offence_name']);
	$offencesamount = validate($_POST['offencesamount']);

    
    $user_data = 'offencesid='. $offencesid. '&description='. $description. '&offence_name='. $offence_name. '&offencesamount='. $offencesamount;

    //Check text field empty or not
	if (empty($offencesid)) {
		header("Location: offences_tickets.php?errorr=offences ticket ID is required!&$user_data");
	    exit();
	}else if(empty($description)){
        header("Location: offences_tickets.php?errorr=Section of act is required!&$user_data");
	    exit();
	}else if(empty($offence_name)){
        header("Location: offences_tickets.php?errorr=offence_name is required!&$user_data");
	    exit();
	}
	else if(empty($offencesamount)){
        header("Location: offences_tickets.php?errorr=offences amount is required!&$user_data");
	    exit();
	}
	else{
		$sql = "SELECT * FROM Offences WHERE offence_id='$offencesid' ";
		$result = mysqli_query($conn, $sql);
		if (mysqli_num_rows($result) > 0) {
			header("Location: offences_tickets.php?errorr=offences ID already exist!");
		exit();
		}else {
        
        $query = "INSERT INTO offences(offence_id, description, offence_name, offence_amount) VALUES ('$offencesid','$description', '$offence_name', '$offencesamount')";
        $run = mysqli_query($conn, $query);
        if ($run) {
            header("Location: offences_tickets.php?successs=offences ticket added successfully");
            exit();
        }else {
            header("Location: offences_tickets.php?errorr=Unknown error occurred!");
            exit();
            }
        }
	}
}else{
	header("Location: offences_tickets.php");
	exit();
}

?>