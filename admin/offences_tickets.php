<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['admin_email'])) {
?>




<!DOCTYPE html>
<html>

<head>
    <title>Offence Tickets | Traffic Police Admin</title>

    <!--Elements inside the head tag includes goes here-->
    <?php 
        include_once '../includes/header.php';
    ?>

</head>


<body class="overlay-scrollbar">

    <!--Top navigation bar includes goes here-->
    <?php 
        include 'includes/topNav.php';
    ?>


    <!--==================================================================================================================================SECTION_02====================================================================================================================================-->

    <!-- Left sidebar navigation start here =============================================-->
    <div class="leftsidebar overlay-scrollbar scrollbar-hover">
        <ul class="leftsidebar-nav overlay-scrollbar scrollbar-hover">
            <!--Left sidebar navigation items-->
            <li class="leftsidebar-nav-item">
                <a href="dashboard.php" class="leftsidebar-nav-link">
                    <div>
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="leftsidebar-nav-item">
                <a href="add_traffic_officer.php" class="leftsidebar-nav-link">
                    <div>
                        <i class="fas fa-address-card"></i>
                    </div>
                    <span>Add Traffic Officer</span>
                </a>
            </li>
            <li class="leftsidebar-nav-item">
                <a href="view_all_traffic_officers.php" class="leftsidebar-nav-link">
                    <div>
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <span>View All Traffic Officers</span>
                </a>
            </li>
            <li class="leftsidebar-nav-item">
                <a href="mtd_account.php" class="leftsidebar-nav-link">
                    <div>
                        <i class="fas fa-building"></i>
                    </div>
                    <span>MTD Account</span>
                </a>
            </li>
            <li class="leftsidebar-nav-item">
                <a href="offences_tickets.php" class="leftsidebar-nav-link active">
                    <div>
                        <i class="fas fa-receipt"></i>
                    </div>
                    <span>Offence Details</span>
                </a>
            </li>
            <li class="leftsidebar-nav-item">
                <a href="view_all_drivers.php" class="leftsidebar-nav-link">
                    <div>
                        <i class="fas fa-users"></i>
                    </div>
                    <span>View All Drivers</span>
                </a>
            </li>
            <li class="leftsidebar-nav-item">
                <a href="paid_offences_tickets.php" class="leftsidebar-nav-link">
                    <div>
                        <i class="fas fa-check-double"></i>
                    </div>
                    <span>Paid Offence Tickets</span>
                </a>
            </li>
            <li class="leftsidebar-nav-item">
                <a href="pending_offences_tickets.php" class="leftsidebar-nav-link">
                    <div>
                        <i class="fas fa-pause"></i>
                    </div>
                    <span>Pending OffenceTickets</span>
                </a>
            </li>
            <li class="leftsidebar-nav-item">
    <a href="add_user.php" class="leftsidebar-nav-link">
        <div>
            <i class="fas fa-user"></i>
        </div>
        <span>User</span>
    </a>
</li>
            <!--Left sidebar navigation items-->
        </ul>
    </div>
    <!-- Left sidebar navigation end here ============================================-->


    <!--==================================================================================================================================SECTION_03====================================================================================================================================-->

    <!-- Dashboard main content start here =================================================-->
    <div class="dashwrapper">
            <div class="container-fluid">
                <h1 class="mt-4">Offences Details</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Offences Details</li>
                </ol>
                            <!--Alert box -->
                            <?php if (isset($_GET['errorr'])) { ?>
									<div class="alert alert-danger" id="success-alert">
										<i class="fas fa-exclamation-circle"></i>
										<?php echo $_GET['errorr']; ?>
										<button type="button" class="close" data-dismiss="alert">&times;</button>
									</div>
								<?php } ?>
								<?php if (isset($_GET['successs'])) { ?>
									<div class="alert alert-success" id="success-alert">
										<i class="fas fa-check-circle"></i>
										<?php echo $_GET['successs']; ?>
  										<button type="button" class="close" data-dismiss="alert">&times;</button>
									</div>
								<?php } ?>

                <!--Add offence tickets form includes goes here-->
                <div class="card mt-5 mb-4">
                <div class="card-header">
                    <i class="fas fa-receipt"></i> Add  Traffic Offence  Details
                </div>
                <div class="card-body" style="margin:0 2rem 1rem 2rem;">
                <form action="offences_tickets_action" method="POST">

                <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="description">Offence ID</label>
                    <input type="text" class="form-control" id="offence_id" value="<?php echo (isset($_GET['offencesid']))? $_GET['offencesid'] : ''; ?>" name="offencesid" placeholder="Offence ID">
                </div>
                <div class="form-group col-md-6">
    <label for="description">Description</label>
    <textarea class="form-control" id="description" name="description" placeholder="description"><?php echo (isset($_GET['description'])) ? $_GET['description'] : ''; ?></textarea>
</div>

                <div class="form-group col-md-6">
                    <label for="offence_name">Traffic Offence Name</label>
                    <input type="text" class="form-control" id="offence_name" value="<?php echo (isset($_GET['offence_name']))? $_GET['offence_name'] : ''; ?>" name="offence_name" placeholder="Traffic Offence Name">
                </div>
                <div class="form-group col-md-6">
                    <label for="offence_amount">Offence Amount</label>
                    <input type="number" class="form-control" id="offence_amount" value="<?php echo (isset($_GET['offencesamount']))? $_GET['offencesamount'] : ''; ?>" name="offencesamount" placeholder="Offence Amount">
                </div>
                
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add Offence Ticket</button>
        </form>
    </div>
</div>  

                <div class="card mt-5 mb-4">
                    <div class="card-header">
                        <i class="fas fa-table mr-1"></i> All Offence Tickets Details
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <!--offences tickets table includes goes here-->
                            <?php 
                                //include 'offence_tickets_table.php';
                            ?>
                            <!--Alert box -->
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
							<table class="table table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr>
								
                                <th>Action</th>
										<th>Offence ID</th>
                                        <th>Traffic Offence Name</th>
										<th>offence_name</th>
										
										<th>Offence Amount</th>
									</tr>
								</thead>
								<tfoot>
									<tr>
										<th>Action</th>
										<th>Offence ID</th>
                                        <th>Traffic Offence Name</th>
										<th>offence_name</th>
										
										<th>Offence Amount</th>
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
									<td class="d-flex justify-content-around">	<!--consider about row and res when edit button add-->									
										<button type="button" name="edit" value="Edit" id="<?php echo $res["offence_id"]; ?>" class="btn btn-success btn-xs edit_data"><i class="fas fa-pen"></i></button>
										<button type="button" name="delete" value="Delete" id="<?php echo $res["offence_id"]; ?>" class="btn btn-danger btn-xs delete_data"><i class="fas fa-trash-alt"></i></button>
									</td>
									<td><?php echo $res['offence_id']; ?></td>
                                    <td><?php echo $res['offence_name']; ?></td>
									<td><?php echo $res['description']; ?></td>
									<td><?php echo $res['offence_amount']; ?></td>
									</tr>
									<?php 	
									}?>
								</tbody>
							</table>
							
                        </div>
                    </div>
                </div>
            </div>
    </div>

    <!-- Dashboard main content end here ========================================-->
	
	
	<!-- Popup modal for Edit offences details-->
	<div class="modal fade" id="editoffencesDetails" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header bg-success">
					<h4 class="modal-title text-white" id="exampleModalLabel"><i class="fas fa-pen"></i> Edit Offence Ticket Details</h4>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form id="insert_form" method="POST">
						<div class="form-row">
							<div class="form-row">
								<div class="form-group col-md-12">
									<label for="offencesid">Offence ID</label>
									<!--extra m added #offence_idm to unique from add offencesticket form input-->
									<input type="text" class="form-control" name="offence_idm" id="offence_idm" placeholder="Offence ID" disabled>
								</div>
							</div>
							
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="offence_namen">Traffic Offence Name</label>
								<input type="text" class="form-control" name="offence_namem" id="offence_namem" placeholder="Traffic Offence Name" >
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="offencesamount">Offence Amount</label>
								<input type="number" class="form-control" name="offence_amountm" id="offence_amountm" placeholder="Offence Amount" >
							</div> 
						</div>
						<input type="hidden" name="did" id="did" />
                        <div class="modal-footer"> 
                            <input type="submit" name="insert" id="insert" value="Insert" class="btn btn-success" />
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- Popup modal for Delete offences details-->
	<div class="modal fade" id="deleteoffencesDetails" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header bg-danger">
					<h4 class="modal-title text-white" id="exampleModalLabel"><i class="fas fa-trash-alt"></i> Delete Offence Ticket Details</h4>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<h6>Are you sure want to delete this offence ticket details from the system?</h6>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger">Confirm</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>


    <!--Javascripts includes goes here-->
    <?php 
        include '../includes/footer.php';
    ?>
	
	<!--Javascript external goes here-->
    <script type="text/javascript" language="javascript" src="../assets/vendors/bootstrap/bootstrap.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js" integrity="sha512-2rNj2KJ+D8s1ceNasTIex6z4HWyOnEYLVC3FigGOmyQCZc2eBXKgOxQmo3oKLHyfcj53uz4QMsRCWNbLd32Q1g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" language="javascript" src="../assets/vendors/DataTables/04_Admin_offence_nameDetails.js"></script>

	
	<script>
	
	 /*Delete function*/
	  /*$(document).on('click', '.delete_data', function(){  
           var did = $(this).attr("id");  
           $.ajax({  
                url:"view_all_drivers_delete_modal.php",  
                method:"POST",  
                data:{did:did},                
                success:function(data){
					$('#deleteDriverDetails').modal('show');
                    //$('#driver_detail').html(data);
					 
					 //$('#deleteDriverDetails').modal('hide');  
                     //$('#employee_table').html(data);
					 
					 //$('#insert').val("Confirm");
                       
                }  
           });   
      }); 
		$('#delete_form').on("submit", function(event){  
			event.preventDefault(); /*re-writing permission to table*/
/*			var did = $(this).attr("id");
			$.ajax({  
				url:"view_all_drivers_delete_modal.php",  
				method:"POST",
				data:{did:did},
				/*data:$('#insert_form').serialize(),  
				beforeSend:function(){  
					$('#insert').val("Inserting");  
				}, */ 
/*				success:function(data){ 					
					$('#deleteDriverDetails').modal('hide');  
					$('#employee_table').html(data);  
				}  
			}); 
		});
	  
	  /*Edit function*/  
      $(document).on('click', '.edit_data', function(){  
           var did = $(this).attr("id");  
           $.ajax({  
                url:"offences_tickets_edit_modal_formdata",  
                method:"POST",  
                data:{did:did},  
                dataType:"json",  
                success:function(data){ 
					//extra m added #offence_idm to unique from add offencesticket form input
                     $('#offence_idm').val(data.offence_id);  
                     $('#descriptionm').val(data.description);  
                     $('#offence_namem').val(data.offence_name);  
                     $('#offence_amountm').val(data.offence_amount);                                          
                       
                     $('#did').val(data.offence_id);  
                     $('#insert').val("Update");  
                     $('#editoffencesDetails').modal('show');  
                }  
           });  
      });  
      $('#insert_form').on("submit", function(event){  
           event.preventDefault();  
           if($('#offence_idm').val() == "")  
           {  
                alert("Offence ID is required");  
           }  
           else if($('#descriptionm').val() == '')  
           {  
                alert("offence_name is required");  
           }
			else if($('#offence_namem').val() == '')  
           {  
                alert("Traffic Offence Name is required");  
           }           
		   else if($('#offence_amountm').val() == '')  
           {  
                alert("Offence Amount is required");  
           }           
           else  
           { 
                $.ajax({  
                     url:"offences_tickets_edit_modal",  
                     method:"POST",  
                     data:$('#insert_form').serialize(),  
                     beforeSend:function(){  
                          $('#insert').val("Inserting");  
                     },  
                     success:function(data){  
                          $('#insert_form')[0].reset();  
                          $('#editoffencesDetails').modal('hide');
						  window.location = "./offences_tickets.php?success=offences details updated successfully";
						  //alert("Record removed successfully");
						  
                          //$('#employee_table').html(data);  
                     }  
                });  
           }  
      }); 
		 
		
		/*delete test sample*/
		$(".delete_data").click(function(event){
			event.preventDefault();
        //var did = $(this).parents("tr").attr("id");
		var did = $(this).attr("id");  

		
        if(confirm('Are you sure to remove this record ?'))
        {
            $.ajax({
               url:"offences_tickets_delete_modal",  
               type: "POST",
               data:{did:did},    
               error: function() {
                  alert('Something is wrong');
               },
               success: function(data) {
                    //$("#"+did).delete_data();
					//$('#employee_table').html(data);
					window.location = "./offences_tickets.php?success=Record delete successfully from the system";                    
               }
            });
        }
    });	


	//To close the success & error alert with slide up animation
	$("#success-alert").delay(4000).fadeTo(2000, 500).slideUp(1000, function(){
    	$("#success-alert").slideUp(1000);
	});

		
	</script>	

</body>

</html>

<?php
 mysqli_close($conn);
?>


<?php
}else{ 
	header("Location: index.php");
	exit();
}
?>