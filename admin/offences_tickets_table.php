<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['admin_email'])) {
?>




<table class="table table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
    <thead>
        <tr>
            <th>Action</th>
			<th>OffenceID</th>
            <th>Section of Act</th>
            <th>offence Name</th>
            <th>Offence Amount</th>
        </tr>
    </thead>
    <tfoot>
        <tr>
            <th>Action</th>
			<th>Offence ID</th>
            <th>Section of Act</th>
            <th>offence Name</th>
            <th>OffenceAmount</th>
        </tr>
    </tfoot>
    <tbody>
		<?php //Read officer details from tpo table
		include "../connection.php";		
		$sql=mysqli_query($conn,"select * from offences");
		while($res=mysqli_fetch_assoc($sql))
		{		
		?>
		<tr>
		<td class="d-flex justify-content-around">
			<a href="#" data-toggle="tooltip" data-title="Edit"><span class="btn btn-success btn-sm"><i class="fas fa-pen"></i></span></a>
			<a href="#" data-toggle="tooltip" data-title="Delete"><span class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></span></a>

		</td>
		<td><?php echo $res['offence_id']; ?></td>
	    <td><?php echo $res['description']; ?></td>
		<td><?php echo $res['offence_name']; ?></td>
		<td><?php echo $res['offence_amount']; ?></td>
		</tr>
	    <?php 	
		}?>
	</tbody>
</table>

<?php
}else{ 
	header("Location: index.php");
	exit();
}
?>