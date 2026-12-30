<?php
if (isset($_SESSION['license_id']) && isset($_SESSION['driver_email']) && isset($_SESSION['driver_name']) && isset($_SESSION['home_address'])) {
?>


<table class="table table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
    <thead>
        <tr>
			<th>Offence ID</th>
			<th>Traffic Offence Name</th>
            <th>Description</th>   
            <th>Offence Amount</th>
        </tr>
    </thead>
    <tfoot>
	<tr>
			<th>Offence offences ID</th>
            <th>Traffic Offence Name</th>
			<th>Description</th>
            <th>Offence Amount</th>
        </tr>
    </tfoot>
    <tbody>
		<?php //get data from offences_tickets table
		include "../connection.php";		
		$sql=mysqli_query($conn,"select * from offences");
		while($res=mysqli_fetch_assoc($sql))
		{		
		?>
		<tr>
		<td><?php echo $res['offence_id']; ?></td>
		<td><?php echo $res['description']; ?></td>
	    <td><?php echo $res['description']; ?></td>
		<td><?php echo $res['offence_amount']; ?></td>
		</tr>
	    <?php 	
		}?>
	</tbody>
</table>

<?php
}else{ 
	header("Location: login.php");
	exit();
}
?>

