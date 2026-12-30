 <?php  
    // create database connectivity  
	include "../connection.php";
	$output_del = ''; 
      
	  
	  if($_POST["did"] != '') 
      {  	  
            $query = "DELETE FROM offences WHERE offence_id ='".$_POST["did"]."'";
			$message = 'Delete success';
      }  
      else  
      {		
		$output = "not updated";	  
      }
	  
	  if(mysqli_query($conn, $query))  
      {  
           $output_del .= '<label class="alert alert-success">' . $message . '</label>';  
           $select_query = "SELECT * FROM offences";  
           $result = mysqli_query($conn, $select_query);  
           $output_del .= '  
                <table class="table table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">  
                    <thead>
						<tr>
							<th>Action</th>
							<th>offences ID</th>
							<th>Section of Act</th>
							<th>offence_name</th>
							<th>offences Amount</th>
						</tr>
					</thead>
					<tfoot>
						<tr>
							<th>Action</th>
							<th>offences ID</th>
							<th>Section of Act</th>
							<th>offence_name</th>
							<th>offences Amount</th>
						</tr>
					</tfoot>
           ';  
           while($row = mysqli_fetch_array($result))  
           {  
                $output_del .= '  
                     <tr> 
						  <td>
							<input type="button" name="edit" value="Edit" id="'.$row["offence_id"] .'" class="btn btn-info btn-xs edit_data" />							
							<input type="button" name="delete" value="Delete" id="' . $row["offence_id"] . '" class="btn btn-danger btn-xs delete_data" />
						  </td>
							
						  <td>' . $row["offence_id"] . '</td>
                          <td>' . $row["description"] . '</td>						  
						  <td>' . $row["offence_name"] . '</td>
						  <td>' . $row["offence_amount"] . '</td>
                          
						  
                     </tr>  
                ';  
           }  
           $output_del .= '</table>';  
      }
	  echo $output_del;
	  
 ?>