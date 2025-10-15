<?php
if(session_id() == '') {
	session_start();
}
function executeQuery($query,$db=null) {
  // require "config.php";
	$username = "root";
	$servername = "172.17.0.34";
	$password = "c!P@pK4u";
	// $servername = "localhost";
	// $password = "nopassword";
	$dbname = "badge";
  if($db != null) {
    $dbname = $db;
  }
  try {
		$pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8",$username,$password);
    $result = $pdo->query($query);
    $pdo = null;
    return $result;
  } catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
  }
}
function escapeString($string) {
  // require "config.php";
	$username = "root";
	$servername = "172.17.0.34";
	$password = "c!P@pK4u";
	// $servername = "localhost";
	// $password = "nopassword";
	$dbname = "badge";
  $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
	$string = $pdo->quote($string);
	$pdo = null;
  return $string;
}
function displayDate($date,$format=null) {
  if(!$date || $date == "0000-00-00 00:00:00") {
    return "";
  } else {
    if($format == null) {
      return date("d-m-y H:i:s",strtotime($date));
    } else {
      return date($format,strtotime($date));
    }
  }
}
function isEmpty($str) {
	if(!$str) {
		echo "N/A";
	} else {
		echo $str;
	}
}
function getExtension($name) {
  $ext = pathinfo($name, PATHINFO_EXTENSION);
  return $ext;
}
function overwrite($name) {
  $ext = getExtension($name);
  date_default_timezone_set("asia/kuala_lumpur");
  $datetime = date("dmYhis");
  return $datetime.".".$ext;
}
function dashboard($task=null){
	$query = "SELECT ref_id FROM reference WHERE";
	if($task == "new") {
		$query .= " ref_status_id NOT IN(4,14) AND ref_acknowledge_by IS NULL";
	} else if($task == "draw") {
		$query .= " ref_status_id IN(4)";
	} else if($task == "active") {
		$query = "SELECT form_id FROM form WHERE form_status=1 AND (form_type_id LIKE '%1%' OR form_type_id LIKE '%3%')";
		// $query .= " ref_status_id IN(13)";
	} else if($task == "inactive") {
		$query = "SELECT form_id FROM form WHERE form_status=1 AND form_type_id LIKE '%5%'";
		// $query .= " ref_status_id IN(14)";
	}
	$result = executeQuery($query);
	echo $result->rowCount();
}
function employee_detail($id,$type=null) {
  $query = "SELECT *,(SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.supervisor_id) AS supervisorName,
          (SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.immediate_supid) AS immediateName,
			    (SELECT grp_name FROM eleave_v4.group_comp where id=employee_grpcompany)AS comp,
          (SELECT s.job_grade FROM eleave_v4.status s INNER JOIN eleave_v4.entitlement e ON s.entitle_id=e.id WHERE s.employee_id=employee.employee_id) AS grade FROM eleave_v4.user
          INNER JOIN eleave_v4.employee ON user.id=employee.user_id
					INNER JOIN eleave_v4.company ON employee.employee_company=company.id";
	if($type == "login"){
		$query .= " INNER JOIN access ON access_user_id=employee.user_id";
	}
    $query .= " WHERE";
	if($type <> null) {
		if($type == "login"){
			$query .= " user.username='$id'";
		} else {
			$query .= " user.id=$id";
		}
	} else {
		$query .= " user.username='$id'";
	}
  $result = executeQuery($query);
  return $result->fetch();
}
function showType($str) {
	$txt = "";
	$count = 0;
	$result = executeQuery("SELECT type_desc_code FROM type WHERE type_id IN($str)");
	while($row = $result->fetch()){
		$count++;
		if($count > 1) {
			$txt .= ",".$row['type_desc_code'];
		} else {
			$txt .= $row['type_desc_code'];
		}
	}
	echo $txt;
}
function getLocation($str) {
	$txt = "";
	$count = 0;
	if(!$str){
		return $txt;
	} else {
		$result = executeQuery("SELECT loc_desc_code FROM location
													WHERE loc_id IN($str)");
		while($row = $result->fetch()){
			$count++;
			if($count > 1) {
				$txt .= ", ".$row['loc_desc_code'];
			} else {
				$txt .= $row['loc_desc_code'];
			}
		}
		return $txt;
	}
}
function getTask($str=null) {
	$txt = "";
	$count = 0;
	if($str == null){
		return $txt;
	} else {
		$result = executeQuery("SELECT task_desc FROM task
													WHERE task_id IN($str)");
		while($row = $result->fetch()){
			$count++;
			if($count > 1) {
				$txt .= ", ".$row['task_desc'];
			} else {
				$txt .= $row['task_desc'];
			}
		}
		return $txt;
	}
}
function countDate($date,$count=5){
	$year = date("Y");
	$holidayDates = array();
	$result = executeQuery("SELECT holiday_realdate FROM holiday WHERE holiday_realdate LIKE '$year-%' AND holiday_cat=1 AND holiday_base='HQ'","eleave_v4");
	while ($row = $result->fetch()) {
		array_push($holidayDates,$row['holiday_realdate']);
	}
	$count5WD = 0;
	$temp = strtotime($date); //example as today is 2016-03-25
while($count5WD<$count){
    $next1WD = strtotime('+1 weekday', $temp);
    $next1WDDate = date('Y-m-d', $next1WD);
    if(!in_array($next1WDDate, $holidayDates)){
        $count5WD++;
    }
    $temp = $next1WD;
}

$next5WD = date("Y-m-d", $temp);

return $next5WD;
}
function user($id=null){
	$result = executeQuery("SELECT form_username,post_desc,form_loc_id FROM form
													LEFT JOIN post ON post_id=form_post_id
													WHERE form_status=1
													ORDER BY form_username ASC");
	while($row = $result->fetch()){
		$txt = $row['form_username']." | ".$row['post_desc']." | ".getLocation($row['form_loc_id']);
		if($id == null) {
			?><option value="<?php echo $row['form_username'];?>"><?php echo $txt;?></option><?php
		} else {
			$user = explode(",",$id);
			?><option value="<?php echo $row['form_username'];?>" <?php if(in_array($row['form_username'],$user)){ echo "selected";};?>><?php echo $txt;?></option><?php
		}
	}
}
function fullname($id=null){
	$result = executeQuery("SELECT employee_name FROM eleave_v4.employee
												LEFT JOIN eleave_v4.user ON user_id=id
												WHERE username='$id'");
	$row = $result->fetch();
	return $row['employee_name'];
}
function type($id=null,$exist=null){
	// $query = "SELECT * FROM type WHERE type_id NOT IN(5,8)";
	// if($exist <> null) {
	// 	$query = "SELECT * FROM type WHERE type_id NOT IN(1)";
	// }
	$query = "SELECT * FROM type";
	if($exist == "new"){
		$query .= " WHERE type_id NOT IN($id)";
	} else if($exist == "edit"){
		$query .= "";
	} else {
		$query .= " WHERE type_id NOT IN(5)";
	}
	$result = executeQuery($query);
	while($row = $result->fetch()){
		if($id == null) {
			?><option value="<?php echo $row['type_id'];?>"><?php echo $row['type_desc'];?></option><?php
		} else {
			$type = explode(",",$id);
			?><option value="<?php echo $row['type_id'];?>" <?php if(in_array($row['type_id'],$type)){ echo "selected";};?>><?php echo $row['type_desc'];?></option><?php
		}
	}
}
function location($id=null){
	$result = executeQuery("SELECT * FROM region");
	?><option value="All">All</option><?php
	while($row = $result->fetch()){
		$region = $row['region_id'];
		echo "<optgroup class='optGroup' label='".$row['region_desc']."'>";
		$results = executeQuery("SELECT * FROM location WHERE loc_region_id=$region");
		while($rows = $results->fetch()){
			if($id == null) {
				?><option value="<?php echo $rows['loc_id'];?>"><?php echo $rows['loc_desc'];?></option><?php
			} else {
				$loc = explode(",",$id);
				?><option value="<?php echo $rows['loc_id'];?>" <?php if(in_array($rows['loc_id'],$loc)){ echo "selected";};?>><?php echo $rows['loc_desc'];?></option><?php
			}
		}
		echo "</optgroup>";
	}
}
function position($id=null){
	$result = executeQuery("SELECT * FROM post");
	while($row = $result->fetch()){?>
		<option value="<?php echo $row['post_id'];?>" <?php if($id == $row['post_id']) { echo "selected";}?>><?php echo $row['post_desc'];?></option>
	<?php }
}
function region($id=null){
	$result = executeQuery("SELECT * FROM region");
	while($row = $result->fetch()){?>
		<option value="<?php echo $row['region_id'];?>" <?php if($id == $row['region_id']) { echo "selected";}?>><?php echo $row['region_desc'];?></option>
	<?php }
}
function getRef($year=null){
	if($year == null){
		// $result = executeQuery("SELECT ref_id FROM reference ORDER BY ref_id DESC");
		// if($result->rowCount() > 0) {
		// 	$row = $result->fetch();
		// 	$counter = $row['ref_id']+1;
		// } else {
		// 	$counter = 1;
		// }
		// if($counter < 10) {
		// 	$counter = "00".$counter;
		// }
		// return date("Y").$counter;
		$result = executeQuery("SELECT ref_id FROM reference WHERE ref_code NOT LIKE '%PM%'");
		$counter = $result->rowCount()+1;
		if($counter < 10) {
			$counter = "00".$counter;
		} else if($counter < 100) {
			$counter = "0".$counter;
		}
		return date("Y").$counter;
	} else {
		$result = executeQuery("SELECT ref_id FROM reference WHERE ref_code LIKE '%PM%'");
		$counter = $result->rowCount()+1;
		if($counter < 10) {
			$counter = "00".$counter;
		} else if($counter < 100) {
			$counter = "0".$counter;
		}
		return "PM".date("Y").$counter;
	}
}
function getSub($id=null){
	if($id != "profile"){
		$result = executeQuery("SELECT menu_sub FROM menu WHERE menu_id='$id'");
		$row = $result->fetch();
		return $row['menu_sub'];
	}
}
function access($id=1,$task=null){
	$str = "false";
	$access = explode(",",$_SESSION["login"]["access"]);
	if($task == null){
		$result = executeQuery("SELECT menu_access FROM menu WHERE menu_id='$id'");
		$row = $result->fetch();
		$menu = explode(",",$row['menu_access']);
		foreach ($access as $key => $value) {
			foreach ($menu as $key => $val) {
				if($value == $val) {
						$str = "true";
						break;
				}
			}
		}
	} else {
		foreach ($access as $key => $value) {
			if($value == $id) {
				$str = "true";
				break;
			}
		}
	}
	return $str;
}
function getUsername($id){
	$result = executeQuery("SELECT employee_name
						FROM eleave_v4.user
						INNER JOIN eleave_v4.employee ON user.id=employee.user_id
						WHERE user.id='$id'");
	$row = $result->fetch();
	return $row['employee_name'];
}
function getStatus($id,$task=null,$ref=null){
	$result = executeQuery("SELECT status_desc,status_dept
						FROM status
						WHERE status_id='$id'");
	$row = $result->fetch();
	if($id == 13 && $task == null){
		?>
		Status: <b>Waiting for Acknowledge</b><br>
		Pending At: <b>ATM</b>
		<?php
	} else if($id == 13){
		echo "Active";
	} else if($id == 4){
		?>
		Status: <b>Withdraw</b>
		<?php
	} else {
		?>
		Status: <b><?php echo $row['status_desc'];?></b><br>
		Pending At: <b><?php echo $row['status_dept'];?></b>
		<?php
	//	if($id == 5){
			?>
			<br>Region: <b><?php echo getRegion($ref);?></b>
			<?php
//		}
	}
}
function getRegion($ref){
	$result = executeQuery("SELECT form_loc_id FROM form WHERE form_ref_no='$ref'");
	$c = 0;
	while($row = $result->fetch()){
		if($c > 0){
			$loc .= ",".$row['form_loc_id'];
		} else {
			$loc = $row['form_loc_id'];
		}
		$c++;
	}
	$result = executeQuery("SELECT DISTINCT(loc_region_id) AS region FROM location WHERE loc_id IN($loc)");
	$c = 0;
	while($row = $result->fetch()){
		if($c > 0){
			$region .= ", Region ".$row['region'];
		} else {
			$region = "Region ".$row['region'];
		}
		$c++;
	}
	return $region;
}
function subContent($name=null,$badge=null){
	if($name == null){
		?>
		<input type="hidden" id="badge" value="">
		<div class="row">
			<div class="col-md-6">
				<div class="form-group" id="type">
					<label for="exampleInputEmail1">Type <b class="text-danger">*</b></label>
					<select class="select2" multiple="multiple" data-placeholder="Please Select" style="width: 100%;" id="new_type" onchange="showService()">
						<?php type();?>
					</select>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="exampleInputEmail1">Position <b class="text-danger">*</b></label>
					<select class="form-control" id="new_position">
						<option value="0">-- Please Select --</option>
						<?php position();?>
					</select>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4" id="service" style="display:none;">
				<div class="form-group">
					<label for="exampleInputEmail1">Service Number <b class="text-danger">*</b></label>
					<input type="text" class="form-control" id="new_service" placeholder="Service Number">
				</div>
			</div>
		<!-- </div>
		<div class="row"> -->
			<div class="col-md-6">
				<div class="form-group">
					<label for="exampleInputEmail1">Location <b class="text-danger">*</b></label>
					<select class="select2" multiple="multiple" data-placeholder="Please Select" style="width: 100%;" id="new_location">
						<?php location();?>
					</select>
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="exampleInputEmail1">Card Quantity</label>
					<input type="number" class="form-control" id="new_quantity" placeholder="Card Quantity" value="0" min="0">
				</div>
			</div>
		</div>
		<?php
	} else {
		$name = escapeString($name);
		if($badge != "null"){
			$query = "SELECT * FROM form WHERE form_username=$name AND form_badge_no='$badge'";
		} else {
			$query = "SELECT * FROM form WHERE form_username=$name";
		}
		$result = executeQuery($query);
		if($result->rowCount() > 0){
			$row = $result->fetch();
			?>
			<input type="hidden" id="badge" value="<?php echo $row['form_badge_no'];?>">
			<div class="row">
				<div class="col-md-6">
					<div class="form-group" id="type">
						<label for="exampleInputEmail1">Type <b class="text-danger">*</b></label>
						<select class="select2" multiple="multiple" data-placeholder="Please Select" style="width: 100%;" id="new_type" onchange="showService()">
							<?php type($row['form_type_id'],"new");?>
						</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label for="exampleInputEmail1">Position <b class="text-danger">*</b></label>
						<select class="form-control" id="new_position">
							<option value="0">-- Please Select --</option>
							<?php position($row['form_post_id']);?>
						</select>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-4" id="service" style="display:none;">
					<div class="form-group">
						<label for="exampleInputEmail1">Service Number <b class="text-danger">*</b></label>
						<input type="text" class="form-control" id="new_service" placeholder="Service Number">
					</div>
				</div>
			<!-- <div class="row"> -->
				<div class="col-md-6">
					<div class="form-group">
						<label for="exampleInputEmail1">Location <b class="text-danger">*</b></label>
						<select class="select2" multiple="multiple" data-placeholder="Please Select" style="width: 100%;" id="new_location">
							<?php location($row['form_loc_id']);?>
						</select>
					</div>
				</div>
				<div class="col-md-2">
					<div class="form-group">
						<label for="exampleInputEmail1">Card Quantity</label>
						<input type="number" class="form-control" id="new_quantity" placeholder="Card Quantity" value="0" min="0">
					</div>
				</div>
			</div>
			<?php
		} else {
			subContent();
		}
	}
}
function active_list($ref=null){
	?>
	<table class="table tableExport" id="list-active">
		<thead>
			<tr class="text-center">
				<th>No</th>
				<th>Name</th>
				<th>Position</th>
				<th>Location</th>
				<th>Badge ID</th>
				<th>W.E.F</th>
				<th>&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$count = 1;
				$c = 1;
				$code = "";
				$result = executeQuery("SELECT ref_code FROM reference WHERE ref_status_id IN(13)");
				while($row = $result->fetch()){
					if($c > 1){
						$code .= ",'".$row['ref_code']."'";
					} else {
						$code .= "'".$row['ref_code']."'";
					}
						$c++;
				}
				$result = executeQuery("SELECT * FROM form
																LEFT JOIN post ON post_id=form_post_id
																WHERE form_ref_no IN($code) AND form_status=1 AND form_type_id=1
																ORDER BY form_username");
				if($result->rowCount() > 0) {
					while($row = $result->fetch()){
						$badge = $row['form_badge_no'];
						$results = executeQuery("SELECT form_id FROM form WHERE form_badge_no='$badge' AND form_ref_no='$ref'");
						if($results->rowCount() == 0){
						$btn = "<i class=\"fas fa-search\"></i> Review";
						if($row['form_status'] == 3) {
							$btn = "<i class=\"fas fa-check\"></i> Approve";
						}
			?>
				<tr class="text-center">
					<td><?php echo $count++;?></td>
					<td class="text-left"><?php echo $row['form_username'];?></td>
					<td><?php echo $row['post_desc_code'];?></td>
					<td><?php echo getLocation($row['form_loc_id']);?></td>
					<td><?php isEmpty($row['form_badge_no']);?></td>
					<td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
					<td>
						<div class="icheck-info d-inline">
							<input name="access" type="checkbox" id="type_<?php echo $row['form_id'];?>" value="<?php echo $row['form_id'];?>">
							<label for="type_<?php echo $row['form_id'];?>" title="Tick to inactive"></label>
						</div>
					</td>
				</tr>
			<?php }}}?>
		</tbody>
		<tfoot>
			<tr class="text-center">
				<th>No</th>
				<th>Name</th>
				<th>Position</th>
				<th>Location</th>
				<th>Badge ID</th>
				<th>W.E.F</th>
				<th>&nbsp;</th>
			</tr>
		</tfoot>
	</table>
	<?php
}
function inactive_list($ref=null){
	?>
	<table class="table tableExport" id="list-inactive">
		<thead>
			<tr class="text-center">
				<th>No</th>
				<th>Name</th>
				<th>Position</th>
				<th>Location</th>
				<th>Badge ID</th>
				<th>W.E.F</th>
				<th>&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$count = 1;
				$result = executeQuery("SELECT * FROM form
																LEFT JOIN post ON post_id=form_post_id
																WHERE form_ref_no='$ref'
																ORDER BY form_username");
				while($row = $result->fetch()){
			?>
				<tr class="text-center">
					<td><?php echo $count++;?></td>
					<td class="text-left"><?php echo $row['form_username'];?></td>
					<td><?php echo $row['post_desc_code'];?></td>
					<td><?php echo getLocation($row['form_loc_id']);?></td>
					<td><?php isEmpty($row['form_badge_no']);?></td>
					<td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
					<td>
						<div class="icheck-info d-inline">
							<input name="access" type="checkbox" id="type_<?php echo $row['form_id'];?>" value="<?php echo $row['form_id'];?>">
							<label for="type_<?php echo $row['form_id'];?>" title="Tick to inactive"></label>
						</div>
					</td>
				</tr>
			<?php }?>
		</tbody>
		<tfoot>
			<tr class="text-center">
				<th>No</th>
				<th>Name</th>
				<th>Position</th>
				<th>Location</th>
				<th>Badge ID</th>
				<th>W.E.F</th>
				<th>&nbsp;</th>
			</tr>
		</tfoot>
	</table>
	<input type="hidden" id="inactive" value="<?php echo $count;?>">
	<?php
}
function house(){
	$date = date("Y-m-d");
	$result = executeQuery("SELECT house_id FROM house WHERE '$date' BETWEEN house_from AND house_to");
	if($result->rowCount() == 0){
		return false;
	} else {
		return true;
	}
}
function countHouse(){
	$date = date("Y");
	$result = executeQuery("SELECT house_id FROM house WHERE house_year=$date");
	return $result->rowCount();
}
function enable($loc){
	$access = explode(",",$_SESSION["login"]["location"]);
	$location = explode(",",$loc);
	$task = false;
	foreach ($location as $key => $value) {
		if(in_array($value,$access)) {
			$task = true;
			break;
		} else {
			$task = false;
		}
	}
	if($task == false){
		return "disabled";
	} else {
		return "";
	}
}
function handle($id=null){
	$user = "";
	if($id <> null){
		$result = executeQuery("SELECT form_handle AS userID,form_date FROM form WHERE form_ref_no='$id' GROUP BY form_handle");
		$counter = 0;
		while($row = $result->fetch()){
			if($row['form_date'] != NULL ){
				if($counter>0){
					$user .= ",<br><b>".getUsername($row['userID'])."</b> (<small>".displayDate($row['form_date'],"d M Y h:i A")."</small>)";
				} else {
					$user .= "<b>".getUsername($row['userID'])."</b> (<small>".displayDate($row['form_date'],"d M Y h:i A")."</small>)";
				}
			}
			$counter++;
		}
	}
	if($user == "<b></b> (<small></small>)") {
		return "";
	}
	return $user;
}
function sendMail($ref){
	$result = executeQuery("SELECT ref_status_id FROM reference WHERE ref_code=$ref");
	$row = $result->fetch();
	$status = $row['ref_status_id'];
	$ref = str_replace("'","",$ref);
	$query = "SELECT access_user_id,access_loc_id FROM access WHERE ";
	$header = "From: USER ID for TOLL SYSTEM \n";
	$header .= "MIME-Version: 1.0\r\n" . "Content-type: text/html; charset=UTF-8 \r\n";
	$subject = "New Request Ref. No: ".$ref;
	$message_header = '<html>
	<head>
		<title>USER ID for TOLL SYSTEM: New Request (Ref. No: '.$ref.')</title>
	</head>
	<body>';
	$message_footer = '----------------------------------------------------------------------------------<br>
			This is an auto notification from System. Please do not reply.
		</body>
	</html>';
	$task = "";
	if($status == "1"){
		$query .= "access_task_id LIKE '%2%'";
		$task .= "New form request for your review";
	} else if($status == "3"){
		$query .= "access_task_id LIKE '%3%'";
		$task .= "New form request for your approval";
	} else if($status == "5"){
		$query .= "access_task_id LIKE '%4%'";
		$task .= "New form request from ATMSB";
	} else if($status == "8"){
		$query .= "access_task_id LIKE '%5%'";
		$task .= "New form request has been updated and waiting for your confirmation";
	} else if($status == "9"){
		$query .= "access_task_id LIKE '%6%'";
		$task .= "New form request has been checked and waiting for your verification";
	} else if($status == "10"){
		$query .= "access_task_id LIKE '%7%'";
		$task .= "New form request has been verified and waiting for your approval";
	} else if($status == "13"){
		$query .= "access_task_id LIKE '%8%'";
		$task .= "Request approved and waiting for acknowledge";
	}
	$results = executeQuery($query);
	$send = true;
	while($rows = $results->fetch()){
		$user = $rows['access_user_id'];
		$location = explode(",",$rows['access_loc_id']);
		$res = executeQuery("SELECT employee_name,employee_email FROM employee WHERE user_id=$user","eleave_v4");
		$ro = $res->fetch();
		$email = $ro['employee_email'];
		$message = '<p>Dear '.$ro['employee_name'].',</p>
		<p>'.$task.'<p>
		Reference No: <b>'.$ref.'</b><br></p>
		<p>Please login <a href="http://apps.mtdgroup.com.my/badge/">http://apps.mtdgroup.com.my/badge/</a> and go to USER ID for TOLL SYSTEM to check or approve this request</p>
		<p>Regards.</p>';
		$body =  $message_header.$message.$message_footer;
		if($status == "5"){
			$str = "";
			$result = executeQuery("SELECT form_loc_id FROM form WHERE form_ref_no='$ref'");
			while($row = $result->fetch()){
				$str .= $row['form_loc_id'];
			}
			$txt = explode(",",$str);
			foreach ($txt as $key => $value) {
				if(in_array($value,$location)){
					$send = true;
					break;
				} else {
					$send = false;
				}
			}
		}
		if($send == true){
			mail($email,$subject,$body,$header);
		}
	}
	if($status == "13"){
		$result = executeQuery("SELECT oe_user_id,employee_name,employee_email FROM oe
		LEFT JOIN eleave_v4.employee_info ON oe_user_id=user_id");
		if($result->rowCount() > 0) {
			while($row = $result->fetch()){
				$email = $row['employee_email'];
				$message = '<p>Dear '.$row['employee_name'].',</p>
				<p>'.$task.'<p>
				Reference No: <b>'.$ref.'</b><br></p>
				<p>Please login <a href="http://apps.mtdgroup.com.my/badge/">http://apps.mtdgroup.com.my/badge/</a> and go to TS-Access to check or approve this request</p>
				<p>Regards.</p>';
				mail($email,$subject,$body,$header);
			}
		}
	}
}
function senderMail(){
	$header = "From: USER ID for TOLL SYSTEM \n";
	$header .= "MIME-Version: 1.0\r\n" . "Content-type: text/html; charset=UTF-8 \r\n";
	$subject = "New Request Ref. No: ".$ref;
	$message_header = '<html>
	<head>
		<title>USER ID for TOLL SYSTEM: New Request (Ref. No: '.$ref.')</title>
	</head>
	<body>';
	$message_footer = '----------------------------------------------------------------------------------<br>
			This is an auto notification from System. Please do not reply.
		</body>
	</html>';
	$message = '<p>Dear Fauzi,</p>
	<p>test<p>
	Reference No: <b>test</b><br></p>
	<p>Please login <a href="http://apps.mtdgroup.com.my/badge/">http://apps.mtdgroup.com.my/badge/</a> and go to USER ID for TOLL SYSTEM to check or approve this request</p>
	<p>Regards.</p>';
	$body = $message_header.$message.$message_footer;
	$email = "fauzi.hashim@mtdgroup.com.my";
	mail($email,$subject,$body,$header);
}
function administrator($user){
	$result = executeQuery("SELECT dept_desc FROM eleave_v4.employee_info WHERE user_id=$user");
	$row = $result->fetch();
	if($row['dept_desc'] == "OPERATION DIVISION"){
		return "ATM";
	} else {
		return "IT";
	}
}
if(isset($_POST['q'])){
	$search = strip_tags(trim($_POST['q']));
	$result = executeQuery("SELECT form_id,form_username,post_desc,form_loc_id,form_badge_no FROM form
	          LEFT JOIN post ON post_id=form_post_id
	          WHERE form_status=1 AND form_username LIKE '%$search%'
	          ORDER BY form_username ASC");
	$data = array();
	while($row = $result->fetch()) {
	  $row_array['id'] = utf8_encode($row['form_username'])."|".strtoupper($row['form_badge_no']);
	  $row_array['text'] = utf8_encode(strtoupper($row['form_username']));
	  $row_array['position'] = strtoupper($row['post_desc']);
	  $row_array['location'] = getLocation($row['form_loc_id']);
		$row_array['badge'] = strtoupper($row['form_badge_no']);
	  array_push($data,$row_array);
	}
	echo json_encode($data,TRUE);
}
if(isset($_POST['func'])){
  $function = $_POST['func'];
  if($function == "lock"){
    $_SESSION['lock'] = true;
  } else if($function == "modal"){
		$task = $_POST['task'];
		if($task == "new"){
		?>
			<div class="row">
				<div class="col-md-4">
					<div class="form-group">
			      <label for="exampleInputEmail1">W.E.F <b class="text-danger">*</b></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="far fa-calendar"></i></span>
	            </div>
	            <input type="text" class="form-control displayDate" id="new_date" placeholder="Effective Date" required>
	          </div>
			    </div>
				</div>
				<div class="col-md-8">
					<div class="form-group">
						<label for="exampleInputEmail1">Name <b class="text-danger">*</b></label>
						<select data-placeholder="Please Select" style="width: 100%;" id="new_name" onchange="checkUser()">
							<option value="0">-- Please Select --</option>
						</select>
					</div>
				</div>
			</div>
			<div id="sub">
				<?php subContent();?>
			</div>
			<div class="row">
				<div class="col-md-12 form-group">
					<div class="btn btn-default btn-file">
						<b class="text-danger">*</b><i class="fas fa-paperclip"></i> Attachment
						<input type="file" id="attachment" name="attachment" onchange="getAttach()">
					</div>
					<p><sup id="attach_file"></sup></p>
					<p class="help-block"><sup>* Allowed filetypes: .pdf | .jpg | .jpeg | .png | .gif<br>* Maximum file size: 5MB<br></sup><sup class="text-danger">The attachment is required</sup></p>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Remark</label>
			      <textarea class="form-control" rows="3" id="new_remark" placeholder="Enter ..." required></textarea>
			    </div>
				</div>
			</div>
			<div class="row">
				 <div class="col-md-12">
					 <b class="text-danger">*</b> required field.
				 </div>
			 </div>
		<?php
	} else if($task == "edit"){
		$id = $_POST['id'];
		$result = executeQuery("SELECT * FROM form WHERE form_id=$id");
		$row = $result->fetch();
	?>
		<input type="hidden" id="form_id" value="<?php echo $id;?>">
		<div class="row">
			<div class="col-md-4">
				<div class="form-group">
					<label for="exampleInputEmail1">Effective Date <b class="text-danger">*</b></label>
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text"><i class="far fa-calendar"></i></span>
						</div>
						<input type="text" class="form-control displayDate" id="new_date" placeholder="Effective Date" value="<?php echo displayDate($row['form_date_join'],"d/m/Y");?>" required>
					</div>
				</div>
			</div>
			<div class="col-md-8">
				<div class="form-group">
					<label for="exampleInputEmail1">Name <b class="text-danger">*</b></label>
					<select class="select2" data-placeholder="Please Select" style="width: 100%;" id="new_name" onchange="checkUser()">
						<option value="0">-- Please Select --</option>
						<option value="<?php echo $row['form_username'];?>" selected><?php echo $row['form_username'];?></option>
						<?php //user($row['form_username']);?>
					</select>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group" id="type">
					<label for="exampleInputEmail1">Type <b class="text-danger">*</b></label>
					<select class="select2" multiple="multiple" data-placeholder="Please Select" style="width: 100%;" id="new_type" onchange="showService()">
						<?php type($row['form_type_id'],"edit");?>
					</select>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="exampleInputEmail1">Position <b class="text-danger">*</b></label>
					<select class="form-control" id="new_position">
						<option value="0">-- Please Select --</option>
						<?php position($row['form_post_id']);?>
					</select>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4" id="service" <?php if($row['form_service_no'] == null){ echo "style='display:none;'";}?>>
				<div class="form-group">
					<label for="exampleInputEmail1">Service Number <b class="text-danger">*</b></label>
					<input type="text" class="form-control" id="new_service" placeholder="Service Number" value="<?php echo $row['form_service_no'];?>">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="exampleInputEmail1">Location <b class="text-danger">*</b></label>
					<select class="select2" multiple="multiple" data-placeholder="Please Select" style="width: 100%;" id="new_location">
						<?php location($row['form_loc_id']);?>
					</select>
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="exampleInputEmail1">Card Quantity</label>
					<input type="number" class="form-control" id="new_quantity" placeholder="Card Quantity" value="0" min="0" value="<?php echo $row['form_quantity'];?>">
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12 form-group">
				<?php if($row['form_attach'] <> NULL){?>
					<input type="hidden" id="attach" value="1">
					<p class="help-block"><a href="src/images/<?php echo $row['form_attach'];?>" target="_blank">Attach File</a></p>
				<?php }?>
				<div class="btn btn-default btn-file">
					<b class="text-danger">*</b><i class="fas fa-paperclip"></i> Attachment
					<input type="file" id="attachment" name="attachment" onchange="getAttach()">
				</div>
				<p><sup id="attach_file"></sup></p>
				<p class="help-block"><sup>* Allowed filetypes: .pdf | .jpg | .jpeg | .png | .gif<br>* Maximum file size: 5MB<br></sup><sup class="text-danger">The attachment is required</sup></p>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="exampleInputEmail1">Remark</label>
					<textarea class="form-control" rows="3" id="new_remark" placeholder="Enter ..." required><?php echo $row['form_remark'];?></textarea>
				</div>
			</div>
		</div>
		<div class="row">
			 <div class="col-md-12">
				 <b class="text-danger">*</b> required field.
			 </div>
		 </div>
		<?php
	} else if($task == "view" || $task == "review" || $task == "atm" || $task == "check" || $task == "verify" || $task == "it" || $task == "acknowledge"){
			$id = $_POST['id'];
			?>
			<input type="hidden" id="code" value="<?php echo $id;?>">
			<div id="tableModal" class="row table-responsive">
				<table class="table">
		      <thead>
		        <tr class="text-center">
		          <th>No</th>
		          <th>Type</th>
		          <th>Name</th>
		          <th>Position</th>
		          <th>Location</th>
		          <th>Badge ID/Service No</th>
		          <th>W.E.F</th>
		          <th>Qty Card</th>
		          <th>Remark</th>
							<?php if($task == "check"){?>
								<th>&nbsp;</th>
							<?php }?>
							<th>&nbsp;</th>
		        </tr>
		      </thead>
		      <tbody>
						<?php
		          $count = 1;
							$result = executeQuery("SELECT * FROM form
																			LEFT JOIN post ON form_post_id=post_id
																			WHERE form_ref_no='$id'");
		          if($result->rowCount() > 0) {
								$bdate = "";
		            while($row = $result->fetch()){
									if($row['form_badge_date'] != ""){
										if($count > 1){
											$bdate .= ",".$row['form_badge_date'];
										} else {
											$bdate .= $row['form_badge_date'];
										}
									}
									?>
									<tr class="text-center">
				            <td><?php echo $count++;?></td>
				            <td><?php showType($row['form_type_id']);?></td>
				            <td class="text-left"><?php echo $row['form_username'];?></td>
				            <td><?php echo $row['post_desc_code'];?></td>
				            <td><?php echo getLocation($row['form_loc_id']);?></td>
				            <td><?php isEmpty($row['form_badge_no']); if($row['form_service_no'] <> NULL && (strpos($row['form_type_id'],"6") || $row['form_type_id'] == 6)){ echo "/".$row['form_service_no'];}?></td>
				            <td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
				            <td><?php echo $row['form_quantity'];?></td>
				            <td><?php echo  $row['form_remark'];?></td>
										<?php if($task == "check"){?>
											<td><input type="checkbox" name="checker" id="checker_<?php echo $row['form_id'];?>" <?php if($row['form_check'] == 1){ echo "checked";}?> onchange="checkVal()"></td>
										<?php }?>
										<td>
											<?php if($row['form_attach'] <> null){?>
												<a class="btn btn-info btn-sm btn-block" title="View Attachment" href="src/images/<?php echo $row['form_attach'];?>" target="_blank"><i class="fas fa-paperclip"></i></a>
											<?php } if($task == "review"){?>
												<a class="btn btn-info btn-sm btn-block" title="Edit Form" onclick="showModal('lg','edit',<?php echo $row['form_id'];?>)"><i class="fas fa-edit"></i></a>
											<?php }?>
										</td>
									</tr>
						<?php		}
							} else {
								?>
								<tr class="text-center">
			            <td colspan="10">List is Empty</td>
			          </tr>
								<?php
							}
		        ?>
					</tbody>
					<tfoot>
		        <tr class="text-center">
		          <th>No</th>
		          <th>Type</th>
		          <th>Name</th>
		          <th>Position</th>
		          <th>Location</th>
		          <th>Badge ID/Service No</th>
		          <th>W.E.F</th>
		          <th>Qty Card</th>
		          <th>Remark</th>
							<?php if($task == "check"){?>
								<th>&nbsp;</th>
							<?php }?>
							<th>&nbsp;</th>
		        </tr>
		      </tfoot>
				</table>
			</div>
			<div class="separator">ATMSB</div>
			<div class="row">
				<div class="col-9">
					<?php
					$result = executeQuery("SELECT * FROM reference WHERE ref_code='$id'");
					$row = $result->fetch();
					?>
					<table width="100%">
						<tr>
							<td width="16%" style="padding: 5px;">Requested by: </td>
							<td width="34%" style="padding: 5px;"><b><?php echo getUsername($row['ref_request_by']);?></b></td>
							<td width="16%" style="padding: 5px;">Requested date: </td>
							<td style="padding: 5px;"><b><?php echo displayDate($row['ref_date'],"d M Y h:i A");?></b></td>
						</tr>
						<tr>
							<td style="padding: 5px;">Remarks: </td>
							<td colspan="3" style="padding: 5px;">
								<?php if($task == "review"){?>
									<div class="col-md-8">
								     <textarea class="form-control" rows="4" id="remark" placeholder="Enter ..."><?php echo $row['ref_remark'];?></textarea>
									</div>
								<?php } else {?>
									<b><?php echo $row['ref_remark'];?></b>
								<?php }?>
							</td>
						</tr>
					</table>
				</div>
				<div class="col-3">
					<table width="100%">
						<tr class="text-center">
							<td style="padding: 2px;">Checked By: </td>
						</tr>
						<tr class="text-center">
							<td style="padding: 2px;border-bottom:dashed 1px;">
								<b><?php echo getUsername($row['ref_review_by']);?></b><br><sup><?php echo displayDate($row['ref_review_date'],"d M Y h:i A");?></sup>
							</td>
						</tr>
						<tr class="text-center" style="valign:top;">
							<td style="padding: 2px;"><sup>(HOS/Supervisor/Sr. Executive)</sup></td>
						</tr>
						<tr class="text-center">
							<td style="padding: 2px;">Approved By: </td>
						</tr>
						<tr class="text-center">
							<td style="padding: 2px;border-bottom:dashed 1px;">
								<b><?php echo getUsername($row['ref_approve_by']);?></b><br><sup><?php echo displayDate($row['ref_approve_date'],"d M Y h:i A");?></sup>
							</td>
						</tr>
						<tr class="text-center" style="valign:top;">
							<td style="padding: 2px;"><sup>(HOD/HOS)</sup></td>
						</tr>
					</table>
				</div>
			</div>
			<div class="separator">IT Department</div>
			<div class="row">
				<div class="col-12">
					<table width="100%">
						<tr>
							<td width="14%" style="padding: 2px;">Reference(s)</td>
							<td width="1%" style="padding: 2px;">:</td>
							<td width="35%" style="padding: 2px;border-bottom:dashed 1px;">
								<?php if($task == "check") {?>
									<textarea class="form-control" rows="3" id="ref_remark" placeholder="Enter ..." value="<?php echo $row['ref_it_reference'];?>"></textarea>
								<?php } else {
									echo $row['ref_it_reference'];
								}?>
							</td>
							<td width="14%" style="padding: 2px;" class="text-right">Ref. No</td>
							<td width="1%" style="padding: 2px;">:</td>
							<td width="35%" style="padding: 2px;border-bottom:dashed 1px;" class="text-center"><b><?php echo $id;?></b></td>
						</tr>
						<tr>
							<td style="padding: 2px;">Handled By</td>
							<td style="padding: 2px;">:</td>
							<td style="padding: 2px;border-bottom:dashed 1px;" class="text-center"><?php echo handle($id);?></td>
							<td style="padding: 2px;" class="text-right">Date/Time Uploaded</td>
							<td style="padding: 2px;">:</td>
							<td style="padding: 2px;border-bottom:dashed 1px;" class="text-center"><b>
								<?php
								$arr = explode(",",$bdate);
								$c = 0;
								$str = "";
								foreach ($arr as $key => $value) {
									if($c > 0){
										$str.= ",<br>".displayDate($value,"d M Y");
									} else {
										$str.= displayDate($value,"d M Y");
									}
									$c++;
								}
								echo $str;
								?>
							</b></td>
						</tr>
						<tr>
							<td style="padding: 2px;">Status</td>
							<td style="padding: 2px;">:</td>
							<td style="padding: 2px;border-bottom:dashed 1px;">
								<?php if($task == "check") {?>
										<textarea class="form-control" rows="3" id="ref_status" placeholder="Enter ..." value="<?php echo $row['ref_it_status'];?>"></textarea>
								<?php } else {
									echo $row['ref_it_status'];
								}?>
							</td>
							<td style="padding: 2px;" class="text-right">Checked By</td>
							<td style="padding: 2px;">:</td>
							<td style="padding: 2px;border-bottom:dashed 1px;" class="text-center"><b><?php echo getUsername($row['ref_check_by']);?></b><br><sup><?php echo displayDate($row['ref_check_date'],"d M Y h:i A");?></sup></td>
						</tr>
						<tr>
							<td style="padding: 2px;vertical-align:top;" rowspan="2">Remark(s)</td>
							<td style="padding: 2px;vertical-align:top;" rowspan="2">:</td>
							<td style="padding: 2px;border-bottom:dashed 1px;vertical-align:bottom;" rowspan="2"><b><?php echo $row['ref_set_remark'];?></b></td>
							<td style="padding: 2px;" class="text-right">Verify By</td>
							<td style="padding: 2px;">:</td>
							<td style="padding: 2px;border-bottom:dashed 1px;" class="text-center"><b><?php echo getUsername($row['ref_verify_by']);?></b><br><sup><?php echo displayDate($row['ref_verify_date'],"d M Y h:i A");?></sup></td>
						</tr>
						<tr>
							<td style="padding: 2px;" class="text-right">Approved By</td>
							<td style="padding: 2px;">:</td>
							<td style="padding: 2px;border-bottom:dashed 1px;" class="text-center"><b><?php echo getUsername($row['ref_approved_by']);?></b><br><sup><?php echo displayDate($row['ref_approved_date'],"d M Y h:i A");?></sup></td>
						</tr>
					</tr>
				</div>
			</div>
			<?php
		} else if($task == "update"){
				$id = $_POST['id'];
				?>
				<input type="hidden" id="code" value="<?php echo $id;?>">
				<div class="row table-responsive">
					<table class="table">
			      <thead>
			        <tr class="text-center">
			          <th>No</th>
			          <th>Type</th>
			          <th>Name</th>
			          <th>Position</th>
			          <th>Location</th>
			          <th>Badge ID/Service No</th>
			          <th>W.E.F</th>
			          <th>Qty Card</th>
			          <th>Remark</th>
								<th>&nbsp;</th>
			        </tr>
			      </thead>
			      <tbody>
							<?php
			          $count = 1;
			          $result = executeQuery("SELECT * FROM form
																				LEFT JOIN post ON form_post_id=post_id
																				WHERE form_ref_no='$id'");
			          if($result->rowCount() > 0) {
			            while($row = $result->fetch()){
										?>
										<tr class="text-center">
					            <td><?php echo $count++;?></td>
					            <td><?php showType($row['form_type_id']);?></td>
					            <td class="text-left"><?php echo $row['form_username'];?></td>
					            <td><?php echo $row['post_desc_code'];?></td>
					            <td><?php echo getLocation($row['form_loc_id']);?></td>
					            <td><?php isEmpty($row['form_badge_no']); if($row['form_service_no'] <> NULL && (strpos($row['form_type_id'],"6") || $row['form_type_id'] == 6)){ echo "/".$row['form_service_no'];}?></td>
					            <td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
					            <td><?php echo $row['form_quantity'];?></td>
					            <td><?php echo  $row['form_remark'];?></td>
											<td>
												<?php if($row['form_attach'] <> null){?>
													<a class="btn btn-info btn-sm btn-block" title="View Attachment" href="src/images/<?php echo $row['form_attach'];?>" target="_blank"><i class="fas fa-paperclip"></i></a>
												<?php }?>
												<button class="btn btn-info btn-sm btn-block" title="Update Request" onclick="showModal('md','badge',<?php echo $row['form_id'];?>)" <?php echo enable($row['form_loc_id']);?>><i class="fas fa-edit"></i></button>
												<input type="checkbox" style="display:none;" name="checker" id="checker_<?php echo $row['form_id'];?>" <?php if($row['form_checked'] == 1){ echo "checked";}?>>
											</td>
										</tr>
							<?php		}
								} else {
									?>
									<tr class="text-center">
				            <td colspan="10">List is Empty</td>
				          </tr>
									<?php
								}
			        ?>
						</tbody>
						<tfoot>
			        <tr class="text-center">
			          <th>No</th>
			          <th>Type</th>
			          <th>Name</th>
			          <th>Position</th>
			          <th>Location</th>
			          <th>Badge ID/Service No</th>
			          <th>W.E.F</th>
			          <th>Qty Card</th>
			          <th>Remark</th>
								<th>&nbsp;</th>
			        </tr>
			      </tfoot>
					</table>
				</div>
				<input type="hidden" id="counter" value="<?php echo $count-1;?>">
				<div class="separator">ATMSB</div>
				<div class="row">
					<div class="col-9">
						<?php
						$result = executeQuery("SELECT * FROM reference WHERE ref_code='$id'");
						$row = $result->fetch();
						?>
						<table width="100%">
							<tr>
								<td width="16%" style="padding: 5px;">Requested by: </td>
								<td width="34%" style="padding: 5px;"><b><?php echo getUsername($row['ref_request_by']);?></b></td>
								<td width="16%" style="padding: 5px;">Requested date: </td>
								<td style="padding: 5px;"><b><?php echo displayDate($row['ref_date'],"d M Y h:i A");?></b></td>
							</tr>
							<tr>
								<td style="padding: 5px;">Remarks: </td>
								<td colspan="3" style="padding: 5px;"><b><?php echo $row['ref_remark'];?></b></td>
							</tr>
						</table>
					</div>
					<div class="col-3">
						<table width="100%">
							<tr class="text-center">
								<td style="padding: 2px;">Check By: </td>
							</tr>
							<tr class="text-center">
								<td style="padding: 2px;border-bottom:dashed 1px;">
									<b><?php echo getUsername($row['ref_review_by']);?></b><br><sup><?php echo displayDate($row['ref_review_date'],"d M Y h:i A");?></sup>
								</td>
							</tr>
							<tr class="text-center" style="valign:top;">
								<td style="padding: 2px;"><sup>(HOS/Supervisor/Sr. Executive)</sup></td>
							</tr>
							<tr class="text-center">
								<td style="padding: 2px;">Approved By: </td>
							</tr>
							<tr class="text-center">
								<td style="padding: 2px;border-bottom:dashed 1px;">
									<b><?php echo getUsername($row['ref_approve_by']);?></b><br><sup><?php echo displayDate($row['ref_approve_date'],"d M Y h:i A");?></sup>
								</td>
							</tr>
							<tr class="text-center" style="valign:top;">
								<td style="padding: 2px;"><sup>(HOD/HOS)</sup></td>
							</tr>
						</table>
					</div>
				</div>
				<div class="separator">IT Department</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
				      <label for="exampleInputEmail1">Reference(s)</label>
				      <textarea class="form-control" rows="3" id="ref_remark" placeholder="Enter ..."></textarea>
				    </div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
				      <label for="exampleInputEmail1">Status</label>
				      <textarea class="form-control" rows="3" id="ref_status" placeholder="Enter ..."></textarea>
				    </div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
				      <label for="exampleInputEmail1">Remark(s)</label>
				      <textarea class="form-control" rows="3" id="remark" placeholder="Enter ..."></textarea>
				    </div>
					</div>
				</div>
				<?php
		} else if($task == "badge"){
			$id = $_POST['id'];
			$result = executeQuery("SELECT form_type_id,form_badge_no,form_badge_date,form_access FROM form WHERE form_id='$id'");
			$row = $result->fetch();
			if(!$row['form_badge_date']){
				$date = "";
			} else {
				$day = explode("-",trim($row['form_badge_date']," 00:00:00"));
				$date = $day[2]."/".$day[1]."/".$day[0];
			}
			$badge = $row['form_badge_no'];
			$access = $row['form_access'];
			$str = "Date Created";
			if($row['form_type_id'] == 5){
				$str = "Date Resign";
			}
			?>
			<input type="hidden" id="form_id" value="<?php echo $id;?>">
			<div class="row">
				<div class="col-6">
					<div class="form-group">
			      <label for="exampleInputEmail1">Badge No <b class="text-danger">*</b></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
	            </div>
	            <input style="text-transform: uppercase;" type="text" id="badge" class="form-control" placeholder="Badge No" onkeyup="checkBadge()" value="<?php echo $badge;?>">
	          </div>
			    </div>
				</div>
				<div class="col-6">
					<div class="form-group">
			      <label for="exampleInputEmail1"><?php echo $str;?> <b class="text-danger">*</b></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="far fa-calendar"></i></span>
	            </div>
	            <input type="text" id="date_set" class="form-control displayDate" placeholder="<?php echo $str;?>" value="<?php echo $date;?>">
	          </div>
			    </div>
				</div>
				<div class="col-6">
					<div class="form-group">
	          <label>Level Access <b class="text-danger">*</b></label>
	          <select class="form-control" id="access">
							<option value="0">Please Select</option>
							<?php
							$result = executeQuery("SELECT * FROM post");
							while($row = $result->fetch()){
							?>
	              <option value="<?php echo $row['post_id'];?>" <?php if($access == $row['post_id']){ echo "selected";}?>><?php echo $row['post_desc'];?></option>
							<?php }?>
	          </select>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<b class="text-danger">*</b> required field.
				</div>
			</div>
			<?php
		} else if($task == "badges"){
			$id = $_POST['id'];
			$result = executeQuery("SELECT form_badge_no FROM form WHERE form_id='$id'");
			$row = $result->fetch();
			?>
			<input type="hidden" id="form_id" value="<?php echo $id;?>">
			<div class="row">
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Badge No</label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
	            </div>
	            <input style="text-transform: uppercase;" type="text" id="badge" class="form-control" placeholder="Enter" onkeyup="checkBadge()" value="<?php echo $row ['form_badge_no'];?>">
	          </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="form-group">
						<div class="form-group">
              <label>Level Access</label>
              <select class="form-control">
								<?php
								$result = executeQuery("SELECT * FROM post");
								while($row = $result->fetch()){
								?>
	                <option value="<?php echo $row['post_id'];?>"><?php echo $row['post_desc'];?></option>
								<?php }?>
              </select>
            </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Date Created</label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="far fa-calendar"></i></span>
	            </div>
	            <input type="text" id="date_set" class="form-control displayDate" placeholder="Enter" value="<?php echo $row ['form_badge_date'];?>">
	          </div>
			    </div>
				</div>
			</div>
			<?php
		} else if($task == "type"){
			$id = $_POST['id'];
			$result = executeQuery("SELECT * FROM type WHERE type_id=$id");
			$row = $result->fetch();
			?>
			<input type="hidden" id="type_id" value="<?php echo $id;?>">
			<div class="row">
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Type <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
	            </div>
	            <input type="text" id="type" class="form-control" placeholder="Enter ..." value="<?php echo $row['type_desc'];?>">
	          </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Short Code <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
	            </div>
	            <input type="text" id="code" class="form-control" placeholder="Enter ..." value="<?php echo $row['type_desc_code'];?>" maxlength="3">
	          </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12"><span class="text-danger">*</span> required field.</div>
			</div>
			<?php
		} else if($task == "position"){
			$id = $_POST['id'];
			$result = executeQuery("SELECT * FROM post WHERE post_id=$id");
			$row = $result->fetch();
			$pri = explode(",",$row['post_privilege']);
			?>
			<input type="hidden" id="post_id" value="<?php echo $id;?>">
			<div class="row">
				<div class="col-6">
					<div class="form-group">
			      <label for="exampleInputEmail1">Position <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
	            </div>
	            <input type="text" id="post" class="form-control" placeholder="Enter ..." value="<?php echo $row['post_desc'];?>" maxlength="3">
	          </div>
			    </div>
				</div>
				<div class="col-2">
					<div class="form-group">
			      <label for="exampleInputEmail1">Short Code <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
	            </div>
	            <input type="text" id="code" class="form-control" placeholder="Enter ..." value="<?php echo $row['post_desc_code'];?>" maxlength="3">
	          </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<label for="exampleInputEmail1">Privilege</label>
				</div>
			</div>
			<div class="row">
				<?php
				$result = executeQuery("SELECT * FROM privilege ORDER BY privilege_desc");
				while($row = $result->fetch()){
				?>
				<div class="col-4">
					<div class="icheck-info d-inline">
						<input type="checkbox" name="privilege" id="pri_<?php echo $row['privilege_id'];?>" value="<?php echo $row['privilege_id'];?>" <?php if(in_array($row['privilege_id'],$pri)){echo "checked";}?>>
						<label for="pri_<?php echo $row['privilege_id'];?>"><?php echo $row['privilege_desc'];?></label>
					</div>
				</div>
				<?php }?>
			</div>
			<div class="row">
				<div class="col-12"><span class="text-danger">*</span> required field.</div>
			</div>
			<?php
		} else if($task == "location"){
			$id = $_POST['id'];
			$result = executeQuery("SELECT * FROM location WHERE loc_id=$id");
			$row = $result->fetch();
			?>
			<input type="hidden" id="loc_id" value="<?php echo $id;?>">
			<div class="row">
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Location <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-map-pin"></i></span>
	            </div>
	            <input type="text" id="loc" class="form-control" placeholder="Enter ..." value="<?php echo $row['loc_desc'];?>">
	          </div>
			    </div>
				</div>
			</div>
			<!-- <div class="row">
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Email</label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-envelope"></i></span>
	            </div>
	            <input type="text" id="loc_email" class="form-control" placeholder="Enter ..." value="<?php echo $row['loc_email'];?>">
	          </div>
			    </div>
				</div>
			</div> -->
			<div class="row">
				<div class="col-6">
					<div class="form-group">
			      <label for="exampleInputEmail1">Short Code <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="fas fa-code"></i></span>
	            </div>
	            <input type="text" id="code" class="form-control" placeholder="Enter ..." value="<?php echo $row['loc_desc_code'];?>" maxlength="3">
	          </div>
			    </div>
				</div>
				<div class="col-6">
					<div class="form-group">
	          <label>Region <span class="text-danger">*</span></label>
	          <select class="custom-select" id="region">
							<?php region($row['loc_region_id']);?>
	          </select>
	        </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12"><span class="text-danger">*</span> required field.</div>
			</div>
			<?php
		} else if($task == "house"){
			$id = $_POST['id'];
			$result = executeQuery("SELECT * FROM house WHERE house_id=$id");
			$row = $result->fetch();
			if(!$row['house_from']) {
				$date = "";
			} else {
				$date = displayDate($row['house_from'],"d/m/Y")." - ".displayDate($row['house_to'],"d/m/Y");
			}
			?>
			<input type="hidden" id="house_id" value="<?php echo $id;?>">
			<div class="row">
				<div class="col-4">
					<div class="form-group">
			      <label for="exampleInputEmail1">Year <span class="text-danger">*</span></label>
						<select class="form-control" id="house_year">
							<?php
							$current = date("Y")+1;
							for($year=2021;$year<=$current;$year++){
							?>
								<option value="<?php echo $year;?>" <?php if($year == $row['house_year'] || (!$row['house_year'] && ($year == date("Y")))){ echo "selected";}?>><?php echo $year;?></option>
							<?php }?>
						</select>
			    </div>
				</div>
				<div class="col-8">
					<div class="form-group">
			      <label for="exampleInputEmail1">Date <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="far fa-calendar"></i></span>
	            </div>
	            <input type="text" id="house_date" class="form-control daterange" placeholder="Enter ..." value="<?php echo $date;?>">
	          </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 form-group">
					<div class="btn btn-default btn-file">
						<b class="text-danger">*</b><i class="fas fa-paperclip"></i> Attachment
						<input type="file" id="attachment" name="attachment" onchange="getAttachDoc()">
					</div>
					<p><sup id="attach_file">
						<?php $code=0; if($row['house_doc'] != ""){?>
							<a href="src/doc/<?php echo $row['house_doc'];?>" target="_blank">Attachment</a>
						<?php $code=1; }?>
						<input type="hidden" id="attach" value="<?php echo $code;?>">
					</sup></p>
					<p class="help-block"><sup>* Allowed filetypes: .doc | .docx | .xls | .xlsx  <br>* Maximum file size: 5MB<br></sup><sup class="text-danger">The attachment is required</sup></p>
				</div>
			</div>
			<div class="row">
				<div class="col-12"><span class="text-danger">*</span> required field.</div>
			</div>
			<?php
		} else if($task == "oe"){
			?>
			<input type="hidden" id="oe_id" value="<?php echo $id;?>">
			<div class="row">
				<div class="col-md-12">
					<label>User List</label><br>
					<div class="form-group">
			      <select class="form-control select2" id="userlist" style="width:100%">
			        <option value="0">-- Please Select --</option>
			        <?php
			          $result = executeQuery("SELECT user_id,employee_name FROM eleave_v4.employee_info
			                    WHERE (dept_desc='OPERATION DIVISION' or dept_desc='GROUP IT & TECHNICAL SUPPORT DEPARTMENT') AND status='Active'
			                    ORDER BY employee_name");
			          while($row = $result->fetch()){
			        ?>
			          <option value="<?php echo $row['user_id'];?>"><?php echo $row['employee_name'];?></option>
			        <?php }?>
			      </select>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12"><span class="text-danger">*</span> required field.</div>
			</div>
			<?php
		} else if($task == "region"){
			$id = $_POST['id'];
			$result = executeQuery("SELECT * FROM region WHERE region_id=$id");
			$row = $result->fetch();
			$desc = $row['region_desc'];
			$mail = $row['region_email'];
			?>
			<input type="hidden" id="region_id" value="<?php echo $id;?>">
			<div class="row">
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Region <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="far fa-map"></i></span>
	            </div>
	            <input type="text" id="region_desc" class="form-control" placeholder="Region" value="<?php echo $desc;?>">
	          </div>
			    </div>
				</div>
				<div class="col-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Email <span class="text-danger">*</span></label>
						<div class="input-group">
	            <div class="input-group-prepend">
	              <span class="input-group-text"><i class="far fa-envelope"></i></span>
	            </div>
	            <input type="text" id="region_email" class="form-control" placeholder="Email" value="<?php echo $mail;?>">
	          </div>
			    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-12"><span class="text-danger">*</span> required field.</div>
			</div>
			<?php
		}
	} else if($function == "save"){
		$task = $_POST['task'];
		if($task == "form_new") {
			$attach_name = NULL;
			if(isset($_FILES["file"])){
				$target_dir = "../src/images";
			  if (!file_exists($target_dir)) {
			    mkdir($target_dir, 0777, true);
			  }
				$name = $_FILES["file"];
				$attach_name = overwrite(basename($name['name']));
			  $file_name = basename($name['name']);
			  $target_file = $target_dir."/".$attach_name;
				move_uploaded_file($name["tmp_name"], $target_file);
			}
			$ref = escapeString($_POST['ref']);
			$day = explode("/",$_POST['date']);
			$date = $day[2]."-".$day[1]."-".$day[0];
      $name = strtoupper($_POST['name']);
			$names = explode("|",$name);
			$name = escapeString($names[0]);
      $type = escapeString($_POST['type']);
      $position = $_POST['position'];

      $locate = escapeString($_POST['locate']);
			$service = "NULL";
			$badge = "NULL";
			if(isset($_POST['service']) && strpos($type,"6") && $_POST['service'] != null){
				$service =  escapeString($_POST['service']);
			}
			if($_POST['badge'] != null){
				$badge = $_POST['badge'];
			}
			if(strpos($locate,'All') !== false) {
				$c = 0;
				$locate = "";
				$result = executeQuery("SELECT loc_id FROM location WHERE loc_status_id=13");
				while($row = $result->fetch()){
					if($c > 0){
						$locate .= ",".$row['loc_id'];
					} else {
						$locate = $row['loc_id'];
					}
					$c++;
				}
				$locate = "'".$locate."'";
			}
      $quantity = $_POST['quantity'];
      $remark = escapeString($_POST['remark']);
			// echo "INSERT INTO form(form_ref_no,form_date_join,form_attach,form_username,form_type_id,form_post_id,form_loc_id,form_quantity,form_remark,form_badge_no,form_service_no)VALUES($ref,'$date','$attach_name',$name,$type,$position,$locate,$quantity,$remark,$badge,$service)";
			executeQuery("INSERT INTO form(form_ref_no,form_date_join,form_attach,form_username,form_type_id,form_post_id,form_loc_id,form_quantity,form_remark,form_badge_no,form_service_no)VALUES($ref,'$date','$attach_name',$name,$type,$position,$locate,$quantity,$remark,$badge,$service)");
			?>
			<div class="row">
				<div class="col-md-12">
					<table class="table">
			      <thead>
			        <tr class="text-center">
								<th>#</th>
			          <th>Type</th>
			          <th>Name</th>
			          <th>Position</th>
			          <th>Location</th>
			          <th>Badge ID/Service No</th>
			          <th>W.E.F</th>
			          <th>Qty Card</th>
			          <th>Status/Remark</th>
			          <th>&nbsp;</th>
			        </tr>
			      </thead>
			      <tbody>
					<?php
					$count = 1;
					$ref = getRef();
					$result = executeQuery("SELECT * FROM form
										LEFT JOIN post ON post_id=form_post_id
										WHERE form_ref_no='ITD/TSSM/TSA/".$ref."' AND form_status=0");
					if($result->rowCount() > 0) {
						while($row = $result->fetch()){
					?>
					<tr class="text-center">
						<td><?php echo $count++;?></td>
						<td><?php showType($row['form_type_id']);?></td>
						<td class="text-left"><?php echo $row['form_username'];?></td>
						<td><?php echo $row['post_desc_code'];?></td>
						<td><?php echo getLocation($row['form_loc_id']);?></td>
						<td><?php isEmpty($row['form_badge_no']); if($row['form_service_no'] <> NULL && (strpos($row['form_type_id'],"6") || $row['form_type_id'] == 6)){ echo "/".$row['form_service_no'];}?></td>
						<td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
						<td><?php echo $row['form_quantity'];?></td>
						<td><?php echo $row['form_remark'];?></td>
						<td>
							<div class="input-group-prepend">
								<button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown">
									Action
								</button>
								<ul class="dropdown-menu">
									<li class="dropdown-item"><a class="dropdown-item" style="cursor:pointer;" onclick="showModal('lg','edit',<?php echo $row['form_id'];?>)"><i class="far fa-edit"></i> Edit</a></li>
									<?php if($row['form_attach'] <> NULL){?>
										<li class="dropdown-item"><a href="src/images/<?php echo $row['form_attach'];?>" target="_blank" class="dropdown-item"><i class="fas fa-paperclip"></i> Attachment</a></li>
									<?php }?>
									<li class="dropdown-item"><a class="dropdown-item" style="cursor:pointer;" onclick="deleteForm('request',<?php echo $row['form_id'];?>)"><i class="far fa-trash-alt"></i> Remove</a></li>
								</ul>
							</div>
						</td>
					</tr>
					<?php }} else {?>
						<tr class="text-center">
							<td colspan="10">New Request List is Empty</td>
						</tr>
					<?php }?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
			          <th>Type</th>
			          <th>Name</th>
			          <th>Position</th>
			          <th>Location</th>
			          <th>Badge ID/Service No</th>
			          <th>W.E.F</th>
			          <th>Qty Card</th>
			          <th>Status/Remark</th>
			          <th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Remarks</label>
			      <textarea class="form-control" rows="3" id="remark" placeholder="Enter ..."></textarea>
			    </div>
				</div>
			</div>
			<input type="hidden" id="newSubmit" value="<?php echo $count;?>">
			<?php
		} else if($task == "form_edit"){
			$id = $_POST['id'];
			$day = explode("/",$_POST['date']);
			$date = $day[2]."-".$day[1]."-".$day[0];
			$str = "";
			$result = executeQuery("SELECT * FROM form WHERE form_id='$id'");
			$row = $result->fetch();
			$ref = $row['form_ref_no'];
			$page = $_POST['page'];
			if(isset($_FILES["file"])){
				$target_dir = "../src/images";
			  if (!file_exists($target_dir)) {
			    mkdir($target_dir, 0777, true);
			  }
				$name = $_FILES["file"];
				$attach_name = overwrite(basename($name['name']));
			  $file_name = basename($name['name']);
			  $target_file = $target_dir."/".$attach_name;
				move_uploaded_file($name["tmp_name"], $target_file);
				$str = ",form_attach='$attach_name'";
				$url = $target_dir."/".$row['form_attach'];
				unlink($url);
			}
			//$ic = escapeString($_POST['ic']);
			$name = strtoupper($_POST['name']);
			$names = explode("|",$name);
			$name = escapeString($names[0]);
      $type = escapeString($_POST['type']);
      $position = $_POST['position'];
      $locate = escapeString($_POST['locate']);
      $quantity = $_POST['quantity'];
      $remark = escapeString($_POST['remark']);
			$service = "";
			$query = "";
			if(isset($_POST['service']) && strpos($type,"6")){
				$service =  escapeString($_POST['service']);
				$query = ",form_service_no=$service";
			}
			// echo $page;
			executeQuery("UPDATE form SET form_date_join='$date'".$str.",form_username=$name,form_type_id=$type,form_post_id=$position,form_loc_id=$locate,form_quantity=$quantity,form_remark=$remark".$query." WHERE form_id=$id");
			if($page <> "4"){
			?>
			<table class="table">
	      <thead>
	        <tr class="text-center">
						<th>#</th>
	          <th>Type</th>
	          <th>Name</th>
	          <th>Position</th>
	          <th>Location</th>
	          <th>Badge ID/Service No</th>
	          <th>W.E.F</th>
	          <th>Qty Card</th>
	          <th>Status/Remark</th>
	          <th>&nbsp;</th>
	        </tr>
	      </thead>
	      <tbody>
			<?php
			$count = 1;
			$result = executeQuery("SELECT * FROM form
								LEFT JOIN post ON post_id=form_post_id
								WHERE form_ref_no='".$ref."' AND form_status=0");
			if($result->rowCount() > 0) {
				while($row = $result->fetch()){
			?>
			<tr class="text-center">
				<td><?php echo $count++;?></td>
				<td><?php showType($row['form_type_id']);?></td>
				<td class="text-left"><?php echo $row['form_username'];?></td>
				<td><?php echo $row['post_desc_code'];?></td>
				<td><?php echo getLocation($row['form_loc_id']);?></td>
				<td><?php isEmpty($row['form_badge_no']); if($row['form_service_no'] <> NULL && (strpos($row['form_type_id'],"6") || $row['form_type_id'] == 6)){ echo "/".$row['form_service_no'];}?></td>
				<td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
				<td><?php echo $row['form_quantity'];?></td>
				<td><?php echo $row['form_remark'];?></td>
				<td>
					<div class="input-group-prepend">
						<button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown">
							Action
						</button>
						<ul class="dropdown-menu">
							<li class="dropdown-item"><a class="dropdown-item" style="cursor:pointer;" onclick="showModal('lg','edit',<?php echo $row['form_id'];?>)"><i class="far fa-edit"></i> Edit</a></li>
							<?php if($row['form_attach'] <> NULL){?>
								<li class="dropdown-item"><a href="src/images/<?php echo $row['form_attach'];?>" target="_blank" class="dropdown-item"><i class="fas fa-paperclip"></i> Attachment</a></li>
							<?php }?>
							<li class="dropdown-item"><a class="dropdown-item" style="cursor:pointer;" onclick="deleteForm('request',<?php echo $row['form_id'];?>)"><i class="far fa-trash-alt"></i> Remove</a></li>
						</ul>
					</div>
				</td>
			</tr>
			<?php }} else {?>
				<tr class="text-center">
					<td colspan="10">Request List is Empty</td>
				</tr>
			<?php }?>
				</tbody>
				<tfoot>
					<tr class="text-center">
						<th>#</th>
	          <th>Type</th>
	          <th>Name</th>
	          <th>Position</th>
	          <th>Location</th>
	          <th>Badge ID/Service No</th>
	          <th>W.E.F</th>
	          <th>Qty Card</th>
	          <th>Status/Remark</th>
	          <th>&nbsp;</th>
					</tr>
				</tfoot>
			</table>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Remarks</label>
			      <textarea class="form-control" rows="3" id="remark" placeholder="Enter ..."></textarea>
			    </div>
				</div>
			</div>
			<input type="hidden" id="newSubmit" value="<?php echo $count;?>">
			<?php
			} else {
				?>
				<table class="table">
		      <thead>
		        <tr class="text-center">
		          <th>No</th>
		          <th>Type</th>
		          <th>Ref No</th>
		          <th>Name</th>
		          <th>Position</th>
		          <th>Location</th>
		          <th>Badge ID/Service No</th>
		          <th>W.E.F</th>
		          <th>Qty Card</th>
		          <th>Remark</th>
							<th>&nbsp;</th>
		        </tr>
		      </thead>
		      <tbody>
						<?php
		          $count = 1;
							$result = executeQuery("SELECT * FROM form
																			LEFT JOIN post ON form_post_id=post_id
																			WHERE form_ref_no='$ref'");
		          if($result->rowCount() > 0) {
		            while($row = $result->fetch()){
									?>
									<tr class="text-center">
				            <td><?php echo $count++;?></td>
				            <td><?php showType($row['form_type_id']);?></td>
				            <td class="text-left"><?php echo $row['form_ref_no'];?></td>
				            <td class="text-left"><?php echo $row['form_username'];?></td>
				            <td><?php echo $row['post_desc_code'];?></td>
				            <td><?php echo getLocation($row['form_loc_id']);?></td>
				            <td><?php isEmpty($row['form_badge_no']); if($row['form_service_no'] <> NULL && (strpos($row['form_type_id'],"6") || $row['form_type_id'] == 6)){ echo "/".$row['form_service_no'];}?></td>
				            <td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
				            <td><?php echo $row['form_quantity'];?></td>
				            <td><?php echo  $row['form_remark'];?></td>
										<td>
											<?php if($row['form_attach'] <> null){?>
												<a class="btn btn-info btn-sm btn-block" title="View Attachment" href="src/images/<?php echo $row['form_attach'];?>" target="_blank"><i class="fas fa-paperclip"></i></a>
											<?php } ?>
											<a class="btn btn-info btn-sm btn-block" title="Edit Form" onclick="showModal('lg','edit',<?php echo $row['form_id'];?>)"><i class="fas fa-edit"></i></a>
										</td>
									</tr>
						<?php		}
							} else {
								?>
								<tr class="text-center">
			            <td colspan="10">List is Empty</td>
			          </tr>
								<?php
							}
		        ?>
					</tbody>
					<tfoot>
		        <tr class="text-center">
		          <th>No</th>
		          <th>Type</th>
		          <th>Ref No</th>
		          <th>Name</th>
		          <th>Position</th>
		          <th>Location</th>
		          <th>Badge ID/Service No</th>
		          <th>W.E.F</th>
		          <th>Qty Card</th>
		          <th>Remark</th>
							<th>&nbsp;</th>
		        </tr>
		      </tfoot>
				</table>
				<?php
			}
		} else if($task == "approve") {
			$id = $_POST['id'];
			$result = executeQuery("SELECT form_status FROM form WHERE form_id=$id");
			$row = $result->fetch();
			if($row['form_status'] == 3) {
				executeQuery("UPDATE form SET form_status=5 WHERE form_id=$id");
			} else {
				executeQuery("UPDATE form SET form_status=3 WHERE form_id=$id");
			}
		} else if($task == "reject") {
			$id = $_POST['id'];
			$result = executeQuery("SELECT form_status FROM form WHERE form_id=$id");
			$row = $result->fetch();
			if($row['form_status'] == 3) {
				executeQuery("UPDATE form SET form_status=6 WHERE form_id=$id");
			} else {
				executeQuery("UPDATE form SET form_status=4 WHERE form_id=$id");
			}
		} else if($task == "type") {
			$id = $_POST['id'];
			$type	= escapeString($_POST['type']);
			$code	= escapeString($_POST['code']);
			if($id == "null"){
				executeQuery("INSERT INTO type(type_desc,type_desc_code)VALUES($type,$code)");
			} else {
				executeQuery("UPDATE type SET type_desc=$type,type_desc_code=$code WHERE type_id=$id");
			}
			?>
			<div class="row">
				<div class="col-12 text-right">
					<button class="btn btn-info btn-sm" onclick="showModal('md','type')"><i class="fas fa-plus"></i> New</button><hr>
				</div>
      </div>
			<div class="row">
				<div class="col-12">
					<table class="table tabletype">
						<thead>
							<tr class="text-center">
								<th>#</th>
								<th>Type</th>
								<th>Short Code</th>
								<th>Status</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$count = 1;
								$result = executeQuery("SELECT * FROM type ORDER BY type_desc_code");
								if($result->rowCount() > 0) {
									while($row = $result->fetch()){
							?>
								<tr class="text-center">
									<td><?php echo $count++;?></td>
									<td class="text-left"><?php echo $row['type_desc'];?></td>
									<td><?php echo $row['type_desc_code'];?></td>
									<td>
										<div class="icheck-info d-inline">
											<input type="checkbox" id="type_<?php echo $row['type_id'];?>" onclick="updStatus(<?php echo $row['type_id'];?>,'type')" <?php if($row['type_status_id'] == 13) { echo "checked";}?>>
											<label for="type_<?php echo $row['type_id'];?>"></label>
										</div>
									</td>
									<td><button class="btn btn-info btn-sm" onclick="showModal('md','type',<?php echo $row['type_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
								</tr>
							<?php }}?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
								<th>Type</th>
								<th>Short Code</th>
								<th>Status</th>
								<th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<?php
		} else if($task == "position") {
			$id = $_POST['id'];
			$position	= escapeString($_POST['position']);
			$code	= escapeString($_POST['code']);
			$pri = $_POST['privilege'];
			if($id == "null"){
				// echo "INSERT INTO post(post_desc,post_desc_code)VALUES($position,$code)";
				executeQuery("INSERT INTO post(post_desc,post_desc_code,post_privilege)VALUES($position,$code,'$pri')");
			} else {
				executeQuery("UPDATE post SET post_desc=$position,post_desc_code=$code,post_privilege='$pri' WHERE post_id=$id");
			}
			?>
			<div class="row">
				<div class="col-12 text-right">
					<button class="btn btn-info btn-sm" onclick="showModal('xl','position')"><i class="fas fa-plus"></i> New</button><hr>
				</div>
      </div>
			<div class="row">
				<div class="col-12">
					<table class="table tableposition">
						<thead>
							<tr class="text-center">
								<th>#</th>
								<th>Position</th>
								<th>Short Code</th>
								<th>Status</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$count = 1;
								$result = executeQuery("SELECT * FROM post ORDER BY post_desc_code");
								if($result->rowCount() > 0) {
									while($row = $result->fetch()){
							?>
								<tr class="text-center">
									<td><?php echo $count++;?></td>
									<td class="text-left"><?php echo $row['post_desc'];?></td>
									<td><?php echo $row['post_desc_code'];?></td>
									<td>
										<div class="icheck-info d-inline">
											<input type="checkbox" id="post_<?php echo $row['post_id'];?>" onclick="updStatus(<?php echo $row['post_id'];?>,'post')" <?php if($row['post_status_id'] == 13) { echo "checked";}?>>
											<label for="post_<?php echo $row['post_id'];?>"></label>
										</div>
									</td>
									<td><button class="btn btn-info btn-sm" onclick="showModal('xl','position',<?php echo $row['post_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
								</tr>
							<?php }}?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
								<th>Position</th>
								<th>Short Code</th>
								<th>Status</th>
								<th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<?php
		} else if($task == "location") {
			$id = $_POST['id'];
			$location	= escapeString($_POST['location']);
			// $email	= escapeString($_POST['email']);
			$code	= escapeString($_POST['code']);
			$region	= $_POST['region'];
			if($id == "null"){
				executeQuery("INSERT INTO location(loc_desc,loc_region_id,loc_desc_code)VALUES($location,$region,$code)");
			} else {
				executeQuery("UPDATE location SET loc_desc=$location,loc_desc_code=$code,loc_region_id=$region WHERE loc_id=$id");
			}
			?>
			<div class="row">
				<div class="col-12 text-right">
					<button class="btn btn-info btn-sm" onclick="showModal('md','location')"><i class="fas fa-plus"></i> New</button><hr>
				</div>
      </div>
			<div class="row">
				<div class="col-12">
					<table class="table tablelocation">
						<thead>
							<tr class="text-center">
								<th>#</th>
								<th>Region</th>
								<th>Location/Plaza Toll</th>
								<th>Short Code</th>
								<th>Status</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$count = 1;
								$result = executeQuery("SELECT * FROM location
									 											LEFT JOIN region ON loc_region_id=region_id
																				ORDER BY loc_desc_code");
								if($result->rowCount() > 0) {
									while($row = $result->fetch()){
							?>
								<tr class="text-center">
									<td><?php echo $count++;?></td>
									<td><?php echo $row['region_desc'];?></td>
									<td class="text-left"><?php echo $row['loc_desc'];?></td>
									<td><?php echo $row['loc_desc_code'];?></td>
									<td>
										<div class="icheck-info d-inline">
											<input type="checkbox" id="loc_<?php echo $row['loc_id'];?>" onclick="updStatus(<?php echo $row['loc_id'];?>,'loc')" <?php if($row['loc_status_id'] == 13) { echo "checked";}?>>
											<label for="loc_<?php echo $row['loc_id'];?>"></label>
										</div>
									</td>
									<td><button class="btn btn-info btn-sm" onclick="showModal('md','location',<?php echo $row['loc_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
								</tr>
							<?php }}?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
								<th>Region</th>
								<th>Location/Plaza Toll</th>
								<th>Short Code</th>
								<th>Status</th>
								<th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<?php
		} else if($task == "house") {
			$id = $_POST['id'];
			$house	= $_POST['house'];
			$day = explode("-",str_replace(' ', '',$_POST['date']));
			$day1 = explode("/",$day[0]);
			$day2 = explode("/",$day[1]);
			$from = $day1[2]."-".$day1[1]."-".$day1[0];
			$to = $day2[2]."-".$day2[1]."-".$day2[0];
			if(isset($_FILES["file"])){
				$target_dir = "../src/doc";
			  if (!file_exists($target_dir)) {
			    mkdir($target_dir, 0777, true);
			  }
				$name = $_FILES["file"];
				$attach_name = overwrite(basename($name['name']));
			  $file_name = basename($name['name']);
			  $target_file = $target_dir."/".$attach_name;
				move_uploaded_file($name["tmp_name"], $target_file);
			}
			if($id == "null"){
				executeQuery("INSERT INTO house(house_year,house_from,house_to,house_doc)VALUES('$house','$from','$to','$attach_name')");
			} else {
				if(!$attach_name){
					executeQuery("UPDATE house SET house_year='$house',house_from='$from',house_to='$to' WHERE house_id=$id");
				} else {
					executeQuery("UPDATE house SET house_year='$house',house_from='$from',house_to='$to',house_doc='$attach_name' WHERE house_id=$id");
				}
			}
			?>
			<div class="row">
				<div class="col-12 text-right">
					<button class="btn btn-info btn-sm" onclick="showModal('md','house')"><i class="fas fa-plus"></i> New</button><hr>
				</div>
      </div>
			<div class="row">
				<div class="col-12">
					<table class="table tableHouse">
						<thead>
							<tr class="text-center">
								<th>#</th>
								<th>Year</th>
								<th>Date Range</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$count = 1;
								$result = executeQuery("SELECT * FROM house");
								if($result->rowCount() > 0) {
									while($row = $result->fetch()){
							?>
								<tr class="text-center">
									<td><?php echo $count++;?></td>
									<td><?php echo $row['house_year'];?></td>
									<td><?php echo displayDate($row['house_from'],"d M Y")." - ".displayDate($row['house_to'],"d M Y");?></td>
									<td><button class="btn btn-info btn-sm" onclick="showModal('md','house',<?php echo $row['house_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
								</tr>
							<?php }}?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
								<th>Year</th>
								<th>Date Range</th>
								<th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<?php
		} else if($task == "region") {
			$id = $_POST['id'];
			$desc	= $_POST['desc'];
			$mail	= $_POST['mail'];
			if($id == "null"){
				executeQuery("INSERT INTO region(region_desc,region_email)VALUES('$desc','$mail')");
			} else {
				executeQuery("UPDATE region SET region_desc='$desc',region_email='$mail' WHERE region_id=$id");
			}
			?>
			<div class="row">
				<div class="col-12 text-right">
					<button class="btn btn-info btn-sm" onclick="showModal('md','region')"><i class="fas fa-plus"></i> New</button><hr>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<table class="table tableExport">
						<thead>
							<tr class="text-center">
								<th>#</th>
								<th>Region</th>
								<th>Email</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$count = 1;
								$result = executeQuery("SELECT * FROM region");
								if($result->rowCount() > 0) {
									while($row = $result->fetch()){
							?>
								<tr class="text-center">
									<td><?php echo $count++;?></td>
									<td><?php echo $row['region_desc'];?></td>
									<td><?php echo $row['region_email'];?></td>
									<td><button class="btn btn-info btn-sm" onclick="showModal('md','region',<?php echo $row['region_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
								</tr>
							<?php }}?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
								<th>Region</th>
								<th>Email</th>
								<th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<?php
		} else if($task == "oe") {
			$id = $_POST['user'];
			executeQuery("INSERT INTO oe(oe_user_id)VALUES($id)");
			?>
			<div class="row">
				<div class="col-12 text-right">
					<button class="btn btn-info btn-sm" onclick="showModal('md','oe')"><i class="fas fa-plus"></i> New</button><hr>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<table class="table tableExport">
						<thead>
							<tr class="text-center">
								<th>#</th>
								<th>Name</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$count = 1;
								$result = executeQuery("SELECT oe_user_id,employee_name FROM oe
								LEFT JOIN eleave_v4.employee_info ON oe_user_id=user_id");
								if($result->rowCount() > 0) {
									while($row = $result->fetch()){
							?>
								<tr class="text-center">
									<td><?php echo $count++;?></td>
									<td class="text-left"><?php echo $row['employee_name'];?></td>
									<td><button class="btn btn-danger btn-sm" onclick="deleteForm('oe',<?php echo $row['oe_user_id'];?>)"><i class="far fa-trash-alt"></i> Remove</button></td>
								</tr>
							<?php }}?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
								<th>Name</th>
								<th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<?php
		} else if($task == "review") {
			$id = escapeString($_POST['id']);
			$remark = escapeString($_POST['remark']);
			$user = $_SESSION['login']['id'];
			executeQuery("UPDATE reference SET ref_status_id=3,ref_remark=$remark,ref_review_by='$user',ref_review_date=NOW() WHERE ref_code=$id");
			sendMail($id);
		} else if($task == "atm") {
			$id = escapeString($_POST['id']);
			$user = $_SESSION['login']['id'];
			executeQuery("UPDATE reference SET ref_status_id=5,ref_approve_by='$user',ref_approve_date=NOW() WHERE ref_code=$id");
			sendMail($id);
		} else if($task == "badge") {
			$user = $_SESSION["login"]["id"];
			$id = escapeString($_POST['id']);
			$badge = strtoupper(escapeString($_POST['badge']));
			$day = explode("/",$_POST['date']);
			$date = $day[2]."-".$day[1]."-".$day[0];
			$access = $_POST['access'];
			executeQuery("UPDATE form SET form_badge_no=$badge,form_badge_date='$date',form_access=$access,form_handle=$user,form_date=NOW(),form_checked=1 WHERE form_id=$id");
			$result = executeQuery("SELECT form_ref_no FROM form WHERE form_id=$id");
			$row = $result->fetch();
			echo $row['form_ref_no'];
		} else if($task == "update") {
			$id = escapeString($_POST['id']);
			$remark = escapeString($_POST['remark']);
			$status = escapeString($_POST['status']);
			$ref = escapeString($_POST['ref']);
			$user = $_SESSION['login']['id'];
			executeQuery("UPDATE reference SET ref_set_remark=$remark,ref_status_id=8,ref_it_reference=$ref,ref_it_status=$status,ref_set_by='$user',ref_set_date=NOW() WHERE ref_code=$id");
			sendMail($id);
		} else if($task == "check") {
			$id = escapeString($_POST['id']);
			$ref= escapeString($_POST['r_remark']);
			$status = escapeString($_POST['r_status']);
			$user = $_SESSION['login']['id'];
			executeQuery("UPDATE reference SET ref_status_id=9,ref_it_reference=$ref,ref_it_status=$status,ref_check_by='$user',ref_check_date=NOW() WHERE ref_code=$id");
			sendMail($id);
		} else if($task == "verify") {
			$id = escapeString($_POST['id']);
			$user = $_SESSION['login']['id'];
			executeQuery("UPDATE reference SET ref_status_id=10,ref_verify_by='$user',ref_verify_date=NOW() WHERE ref_code=$id");
			sendMail($id);
		} else if($task == "it") {
			$id = escapeString($_POST['id']);
			$user = $_SESSION['login']['id'];
			executeQuery("UPDATE reference SET ref_status_id=13,ref_approved_by='$user',ref_approved_date=NOW() WHERE ref_code=$id");
			sendMail($id);
		} else if($task == "acknowledge") {
			$id = escapeString($_POST['id']);
			$user = $_SESSION['login']['id'];
			$result = executeQuery("SELECT form_id,form_badge_no,form_type_id FROM form WHERE form_ref_no=$id");
			while($row = $result->fetch()){
				$badge = $row['form_badge_no'];
				$formID = $row['form_id'];
				$type = explode(",",$row['form_type_id']);
				$results = executeQuery("SELECT form_id from form WHERE form_badge_no='$badge'");
				if($results->rowCount() > 1){
					if(in_array(3,$type) || in_array(5,$type)){
						executeQuery("UPDATE form SET form_status=0 WHERE form_badge_no='$badge'");
					}
				}
				executeQuery("UPDATE form SET form_status=1 WHERE form_id=$formID");
			}
			executeQuery("UPDATE reference SET ref_acknowledge_by='$user',ref_acknowledge_date=NOW() WHERE ref_code=$id");
		}
	} else if($function == "delete"){
		$task = $_POST['task'];
		if($task == "request") {
			$ref = $_POST['ref'];
			$id = $_POST['id'];
			$result = executeQuery("SELECT * FROM form WHERE form_id='$id'");
			$row = $result->fetch();
			if($row['form_attach'] <> null){
				$target_dir = "../src/images";
				$url = $target_dir."/".$row['form_attach'];
				unlink($url);
			}
			executeQuery("DELETE FROM form WHERE form_id=".$id);
			?>
			<div class="row">
				<div class="col-md-12">
					<table class="table">
			      <thead>
			        <tr class="text-center">
								<th>#</th>
			          <th>Type</th>
			          <th>Name</th>
			          <th>Position</th>
			          <th>Location</th>
			          <th>Badge ID</th>
			          <th>W.E.F</th>
			          <th>Qty Card</th>
			          <th>Status/Remark</th>
			          <th>&nbsp;</th>
			        </tr>
			      </thead>
			      <tbody>
					<?php
					$count = 1;
					$result = executeQuery("SELECT * FROM form
										LEFT JOIN post ON post_id=form_post_id
										WHERE form_ref_no='".$ref."' AND form_status=0");
					if($result->rowCount() > 0) {
						while($row = $result->fetch()){
					?>
					<tr class="text-center">
						<td><?php echo $count++;?></td>
						<td><?php showType($row['form_type_id']);?></td>
						<td class="text-left"><?php echo $row['form_username'];?></td>
						<td><?php echo $row['post_desc_code'];?></td>
						<td><?php echo getLocation($row['form_loc_id']);?></td>
						<td><?php isEmpty($row['form_badge_no']);?></td>
						<td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
						<td><?php echo $row['form_quantity'];?></td>
						<td><?php echo $row['form_remark'];?></td>
						<td>
							<div class="input-group-prepend">
								<button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown">
									Action
								</button>
								<ul class="dropdown-menu">
									<li class="dropdown-item"><a class="dropdown-item" style="cursor:pointer;" onclick="showModal('lg','edit',<?php echo $row['form_id'];?>)"><i class="far fa-edit"></i> Edit</a></li>
									<?php if($row['form_attach'] <> NULL){?>
										<li class="dropdown-item"><a href="src/images/<?php echo $row['form_attach'];?>" target="_blank" class="dropdown-item"><i class="fas fa-paperclip"></i> Attachment</a></li>
									<?php }?>
									<li class="dropdown-item"><a class="dropdown-item" style="cursor:pointer;" onclick="deleteForm('request',<?php echo $row['form_id'];?>)"><i class="far fa-trash-alt"></i> Remove</a></li>
								</ul>
							</div>
						</td>
					</tr>
					<?php }} else {?>
						<tr class="text-center">
							<td colspan="10">Request List is Empty</td>
						</tr>
					<?php }?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
			          <th>Type</th>
			          <th>Name</th>
			          <th>Position</th>
			          <th>Location</th>
			          <th>Badge ID</th>
			          <th>W.E.F</th>
			          <th>Qty Card</th>
			          <th>Status/Remark</th>
			          <th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
			      <label for="exampleInputEmail1">Remarks</label>
			      <textarea class="form-control" rows="3" id="remark" placeholder="Enter ..."></textarea>
			    </div>
				</div>
			</div>
			<input type="hidden" id="newSubmit" value="<?php echo $count;?>">
			<?php
		}else if($task == "oe") {
			$id = $_POST['id'];
			executeQuery("DELETE FROM oe WHERE oe_user_id=".$id);
			?>
			<div class="row">
				<div class="col-12 text-right">
					<button class="btn btn-info btn-sm" onclick="showModal('md','oe')"><i class="fas fa-plus"></i> New</button><hr>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<table class="table tableExport">
						<thead>
							<tr class="text-center">
								<th>#</th>
								<th>Name</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$count = 1;
								$result = executeQuery("SELECT oe_user_id,employee_name FROM oe
								LEFT JOIN eleave_v4.employee_info ON oe_user_id=user_id");
								if($result->rowCount() > 0) {
									while($row = $result->fetch()){
							?>
								<tr class="text-center">
									<td><?php echo $count++;?></td>
									<td class="text-left"><?php echo $row['employee_name'];?></td>
									<td><button class="btn btn-danger btn-sm" onclick="deleteForm('oe',<?php echo $row['oe_user_id'];?>)"><i class="far fa-trash-alt"></i> Remove</button></td>
								</tr>
							<?php }}?>
						</tbody>
						<tfoot>
							<tr class="text-center">
								<th>#</th>
								<th>Name</th>
								<th>&nbsp;</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<?php
		}
	} else if($function == "new"){
		$ref = escapeString($_POST['ref']);
		$remark = escapeString($_POST['remark']);
		$user = $_SESSION['login']['id'];
		executeQuery("INSERT INTO reference(ref_code,ref_date,ref_remark,ref_request_by)VALUES($ref,NOW(),$remark,$user)");
		sendMail($ref);
	} else if($function == "type"){
		$name = explode("|",$_POST['name']);
		subContent($name[0],$name[1]);
	} else if($function == "search"){
		$count = 1;
		$day = explode("-",str_replace(' ', '',$_POST['date']));
		$day1 = explode("/",$day[0]);
		$day2 = explode("/",$day[1]);
		$from = $day1[2]."-".$day1[1]."-".$day1[0];
		$to = $day2[2]."-".$day2[1]."-".$day2[0];
		$reference = $_POST['reference'];
		$requestBy = $_POST['requestBy'];
		$type = $_POST['type'];
		$position = $_POST['position'];
		$location = $_POST['location'];
		?>
		<table class="table table-bordered" id="searchTable">
			<?php
			if($type != 0 || $position != 0 || $location != "0"){
				$query = "SELECT * FROM form LEFT JOIN post ON post_id=form_post_id WHERE form_status=1";
				if($type != 0){
					$query .= " AND form_type_id LIKE '%$type%'";
				}
				if($position != 0){
					$query .= " AND form_post_id='$position'";
				}
				if($location != "0"){
					if($location == "All"){
						$result = executeQuery("SELECT loc_id FROM location WHERE loc_status_id=13");
						$c = 0;
						while($row = $result->fetch()){
							if($c > 0){
								$loc .= ",".$row['loc_id'];
							} else {
								$loc = $row['loc_id'];
							}
							$c++;
						}
						$query .= " AND form_loc_id IN($loc)";
					} else {
						$query .= " AND form_loc_id LIKE '%$location%'";
					}
				}
				?>
					<thead>
						<tr class="text-center">
							<th>#</th>
							<th>Name</th>
							<th>Type</th>
							<th>Position</th>
							<th>Location</th>
							<th>Badge ID</th>
							<th>Reference No</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$result = executeQuery($query);
						while($row = $result->fetch()){
						?>
						<tr class="text-center">
							<td><?php echo $count++;?></td>
							<td class="text-left"><?php echo $row['form_username'];?></td>
							<td><?php showType($row['form_type_id']);?></td>
							<td><?php echo $row['post_desc_code'];?></td>
							<td><?php echo getLocation($row['form_loc_id']);?></td>
							<td><?php isEmpty($row['form_badge_no']);?></td>
							<td><a style="cursor:pointer;color:blue;" onclick="showModal('xl','report','<?php echo $row['form_ref_no'];?>')"><?php echo $row['form_ref_no'];?></a></td>
						</tr>
						<?php }?>
					</tbody>
					<tfoot>
						<tr class="text-center">
							<th>#</th>
							<th>Name</th>
							<th>Type</th>
							<th>Position</th>
							<th>Location</th>
							<th>Badge ID</th>
							<th>Reference No</th>
						</tr>
					</tfoot>
				</table>
				<?php
			} else {
				$today = date("y-m-d");
				$query = "SELECT * FROM reference WHERE ref_acknowledge_by IS NOT NULL";
				if($from != $to && $from != $today){
					$query .= " AND (ref_date BETWEEN '$from' AND '$to')";
				}
				if($reference != ""){
					$query .= " AND ref_code LIKE '%$reference%'";
				}
				if($requestBy != 0){
					$query .= " AND ref_request_by='$requestBy'";
				}
				?>
					<thead>
						<tr class="text-center">
							<th>#</th>
							<th>Reference</th>
							<th>Request Date</th>
							<th>Request By</th>
							<th>&nbsp;</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$result = executeQuery($query);
						while($row = $result->fetch()){
						?>
						<tr class="text-center">
							<td><?php echo $count++;?></td>
							<td class="text-left"><?php echo $row['ref_code'];?></td>
							<td><?php echo displayDate($row['ref_date'],"d M Y");?></td>
							<td class="text-left"><?php echo getUsername($row['ref_request_by']);?></td>
							<td><button type="button" class="btn btn-sm bg-gradient-info" onclick="showModal('xl','report','<?php echo $row['ref_code'];?>')"><i class="far fa-file-pdf"></i> Report</button></td>
						</tr>
						<?php }?>
					</tbody>
					<tfoot>
						<tr class="text-center">
							<th>#</th>
							<th>Reference</th>
							<th>Request Date</th>
							<th>Request By</th>
							<th>&nbsp;</th>
						</tr>
					</tfoot>
				</table>
				<?php
			}
			// echo $query;
	} else if($function == "status"){
		$id = $_POST['id'];
		$task = $_POST['task'];
		$check = $_POST['check'];
		$query = "";
		if($task == "type"){
			$query = "UPDATE type SET type_status_id=$check WHERE type_id=$id";
		} else if($task == "post"){
			$query = "UPDATE post SET post_status_id=$check WHERE post_id=$id";
		} else if($task == "loc"){
			$query = "UPDATE location SET loc_status_id=$check WHERE loc_id=$id";
		}
		executeQuery($query);
	} else if($function == "user"){
		$id = $_POST['id'];
		// $query = "SELECT *,(SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.supervisor_id) AS supervisorName,
	  //         (SELECT supervisor_name FROM eleave_v4.supervisor WHERE supervisor.supervisor_id=employee.immediate_supid) AS immediateName,
		// 		    (SELECT grp_name FROM eleave_v4.group_comp where id=employee_grpcompany)AS comp,
	  //         (SELECT s.job_grade FROM eleave_v4.status s INNER JOIN eleave_v4.entitlement e ON s.entitle_id=e.id WHERE s.employee_id=employee.employee_id) AS grade FROM eleave_v4.user
	  //         INNER JOIN eleave_v4.employee ON user.id=employee.user_id
		// 				INNER JOIN eleave_v4.company ON employee.employee_company=company.id
		// 			  WHERE user.id='$id'";
		$row = employee_detail($id,"test");
		// $result = executeQuery($query);
		// $row = $result->fetch();
		// print_r($row);die();
		?>
		<div class="col-md-4">
	    <div class="card card-info card-outline">
	      <div class="card-body box-profile">
	        <h3 class="profile-username text-center"><?php echo $row['employee_name'];?></h3>
	        <p class="text-muted text-center"><?php echo $row['employee_position'];?></p>
	        <ul class="list-group list-group-unbordered mb-3">
	          <li class="list-group-item">
	            <b>Employee`s No:</b> <label class="float-right" style="color:blue;"><?php echo $row['employee_ic_no'];?></label>
	          </li>
	          <li class="list-group-item">
	            <b>Job Grade:</b> <label class="float-right" style="color:blue;"><?php echo $row['grade'];?></label>
	          </li>
	          <li class="list-group-item">
	            <b>Date Joined:</b> <label class="float-right" style="color:blue;"><?php echo displayDate($row['employee_datejoined'],"d M Y");?></label>
	          </li>
						<li class="list-group-item">
	            <b>Immediate Superior:</b> <label class="float-right" style="color:blue;"><?php echo $row['immediateName'];?></label>
	          </li>
						<li class="list-group-item">
	            <b>Superior:</b> <label class="float-right" style="color:blue;"><?php echo $row['supervisorName'];?></label>
	          </li>
	        </ul>
	      </div>
	    </div>
	  </div>
	  <div class="col-md-8">
	    <div class="card card-info card-outline">
	      <div class="card-header">
	        <h3 class="card-title"><i class="far fa-user"></i> User Access</h3>
	        <div class="card-tools">
	          <button type="button" class="btn btn-sm btn-info" data-card-widget="collapse">
	            <i class="fas fa-minus"></i>
	          </button>
	        </div>
	      </div>
	      <div class="card-body" id="userAccess">
					<input type="hidden" id="userID" value="<?php echo $_POST['id'];?>">
					<div class="row">
						<div class="col-12"><label>Task:</label></div>
					</div>
					<div class="row">
						<div class="col-12"><label>ATM</label></div>
					</div>
					<?php
						$result = executeQuery("SELECT access_task_id,access_loc_id FROM access WHERE access_user_id=$id");
						$row = $result->fetch();
						$task = explode(",",$row['access_task_id']);
						$location = explode(",",$row['access_loc_id']);
						$result = executeQuery("SELECT task_id,task_desc FROM task WHERE task_depart='ATM'");
						?><div class="row"><?php
						while($row = $result->fetch()){
						?>
	  				<div class="col-md-3">
							<div class="icheck-info d-inline">
                <input type="checkbox" name="access" id="task_<?php echo $row['task_id'];?>" value="<?php echo $row['task_id'];?>" <?php if(in_array($row['task_id'],$task)){echo "checked";}?>>
                <label for="task_<?php echo $row['task_id'];?>"><?php echo $row['task_desc'];?></label>
              </div>
						</div>
					<?php }?>
				</div>
				<?php if(administrator($_SESSION["login"]["id"]) == "IT"){?>
				<hr>
				<div class="row">
					<div class="col-12"><label>IT</label></div>
				</div>
				<?php
					$result = executeQuery("SELECT access_task_id FROM access WHERE access_user_id=".$_POST['id']);
					$row = $result->fetch();
					$task = explode(",",$row['access_task_id']);
					$count = 0;
					$result = executeQuery("SELECT task_id,task_desc FROM task WHERE task_depart='IT'");
					?><div class="row">
						<?php while($row = $result->fetch()){	?>
					<div class="col-md-3">
						<div class="icheck-info d-inline">
							<input type="checkbox" name="access" id="task_<?php echo $row['task_id'];?>" value="<?php echo $row['task_id'];?>" <?php if(in_array($row['task_id'],$task)){echo "checked";}?>>
							<label for="task_<?php echo $row['task_id'];?>"><?php echo $row['task_desc'];?></label>
						</div>
					</div>
			<?php }?></div><hr>
						<div class="row">
							<div class="col-12"><label>Manage Location:</label></div>
						</div>
						<?php
							$result = executeQuery("SELECT * FROM region");
							while($row = $result->fetch()){
								$id = $row['region_id'];
						?>
							<div class="row">
								<div class="col-12"><label><?php echo $row['region_desc'];?></label></div>
							</div>
							<div class="row">
								<?php
								$results = executeQuery("SELECT * FROM location WHERE loc_region_id='$id'");
								while($rows = $results->fetch()){
								?>
									<div class="col-md-3">
										<div class="icheck-info d-inline">
											<input type="checkbox" name="loc" id="loc_<?php echo $rows['loc_id'];?>" value="<?php echo $rows['loc_id'];?>" <?php if(in_array($rows['loc_id'],$location)){echo "checked";}?>>
											<label for="loc_<?php echo $rows['loc_id'];?>"><?php echo $rows['loc_desc'];?></label>
										</div>
									</div>
								<?php }?>
							</div>
							<hr>
						<?php }}?>
					</div>
				<div class="card-footer">
					<div class="row">
			      <div class="col-12 text-right">
			        <button class="btn btn-info btn-sm" onclick="submitForm('access')"><i class="far fa-envelope"></i> Save</button>
			      </div>
			    </div>
				</div>
	    </div>
	  </div>
		<?php
	} else if($function == "access") {
		$user = $_POST['user'];
		$task = $_POST['task'];
		$location = $_POST['location'];
		$result = executeQuery("SELECT access_id FROM access WHERE access_user_id=$user");
		if($result->rowCount() > 0){
			executeQuery("UPDATE access SET access_task_id='$task',access_loc_id='$location' WHERE access_user_id=$user");
		} else {
			executeQuery("INSERT INTO access(access_user_id,access_task_id,access_loc_id)VALUES($user,'$task','$location')");
		}
		if($_SESSION["login"]["id"] == $user){
			$_SESSION["login"]["access"] = $task;
		}
	} else if($function == "add") {
		$id = $_POST['id'];
		$task = $_POST['task'];
		$result = executeQuery("SELECT * FROM form WHERE form_id IN($task)");
		while($row = $result->fetch()){
			$query = "INSERT INTO form(form_ref_no,form_date_join,form_username,form_type_id,form_post_id,form_loc_id,form_badge_no,form_status,form_date)
			VALUES('$id','".$row['form_date_join']."',".escapeString($row['form_username']).",5,'".$row['form_post_id']."',
			'".$row['form_loc_id']."','".$row['form_badge_no']."',0,'".$row['form_date']."')";
			executeQuery($query);
		}
	} else if($function == "remove") {
		$id = $_POST['id'];
		$task = $_POST['task'];
		executeQuery("DELETE FROM form WHERE form_id IN($task)");
	} else if($function == "clean") {
		$id = $_POST['id'];
		// $task = $_POST['task'];
		$user = $_SESSION['login']['id'];
		$remark = escapeString($_POST['remark']);
		// $result = executeQuery("SELECT * FROM form WHERE form_id IN($task)");
		// while($row = $result->fetch()){
		// 	$query = "INSERT INTO form(form_ref_no,form_date_join,form_username,form_type_id,form_post_id,form_loc_id,form_badge_no,form_status,form_date)
		// 	VALUES('$id','".$row['form_date_join']."',".escapeString($row['form_username']).",5,'".$row['form_post_id']."',
		// 	'".$row['form_loc_id']."','".$row['form_badge_no']."',0,'".$row['form_date']."')";
		// 	executeQuery($query);
		// }
		executeQuery("INSERT INTO reference(ref_code,ref_date,ref_remark,ref_request_by)VALUES('$id',NOW(),$remark,$user)");
	} else if($function == "withdraw") {
		$id = escapeString($_POST['id']);
		executeQuery("UPDATE reference SET ref_status_id=4 WHERE ref_code=$id");
	} else if($function == "badge") {
		$id = escapeString($_POST['id']);
		$result = executeQuery("SELECT form_id FROM form WHERE form_badge_no=$id");
		echo $result->rowCount();
	} else if($function == "update_button") {
		$form = $_POST['form'];
		$check = $_POST['check'];
		if($check == "true"){
				$check = "1";
		} else {
			$check = "0";
		}
		executeQuery("UPDATE form SET form_checked=$check WHERE form_id=$form");
	} else if($function == "active_list") {
		$id = $_POST['id'];
		active_list($id);
	} else if($function == "inactive_list") {
		$id = $_POST['id'];
		inactive_list($id);
	} else if($function == "email") {
		$id = $_POST['id'];
		if(!$id){
			$query = "SELECT house_from,house_to,house_doc FROM house ORDER BY house_id DESC LIMIT 1";
		} else {
			$query = "SELECT house_from,house_to,house_doc FROM house WHERE house_id=".$id;
		}
		$result = executeQuery($query);
		$row = $result->fetch();
		$from = displayDate($row['house_from'],"d M Y");
		$to = displayDate($row['house_to'],"d M Y");
		$doc = $row['house_doc'];
		$cc = 'zahidi.ali@mtdgroup.com.my,sahrul.saleh@mtdgroup.com.my,ismaliza.ibrahim@mtdgroup.com.my';
		$header = "From: USER ID for TOLL SYSTEM \n";
		$header .= "MIME-Version: 1.0\r\n" . "Content-type: text/html; charset=UTF-8 \r\n";
		$header .= "Cc: ".$cc;
		$subject = "Yearly Housekeeping on TCS User List, Access & TnG-AC";
		$message_header = '<html>
		<head>
			<title>Yearly Housekeeping on TCS User List, Access & TnG-AC</title>
		</head>
		<body>';
		$message_footer = '----------------------------------------------------------------------------------<br>
				This is an auto notification from System. Please do not reply.
			</body>
		</html>';



		// $result = executeQuery("SELECT access_user_id FROM access WHERE access_task_id LIKE '%1%'");
		// while($row = $result->fetch()){
			// $user = $row['access_user_id'];
			// $res = executeQuery("SELECT employee_name,employee_email FROM employee WHERE user_id=$user","eleave_v4");
			// $ro = $res->fetch();
			// $email = $ro['employee_email'];
			$message = '<p><b>Dear ATM Team & IT- TDSS & Maintenance Team;</b></p>
			<p>Please be informed enclosed is TCS User List, TCS Access List & TnG-AC for our Yearly Preventive Maintenance exercise is scheduled from <b>'.$from.'</b> to <b>'.$to.'</b>.</p>
			<p><a href="http://apps.mtdgroup.com.my/badge/src/doc/'.$doc.'">Yearly Preventive Maintenance</a></p>
			<p>Due to that we need ATM to  review, revise the list of users  under your group level  (and advise us accordingly (Name/Group Level/Authorized Plaza, Privileges and the STATUS of the ID)</p>
      <p>Kindly  re-validate too the TnG-AC list  for any unauthorised  TnG-Access Card.</p>
			<p>For  any changes on list (Privileges) still need to feedback and revert by email to us for our further action.</p>
			<p>Kindly circulate it to all plaza’s representative.</p>

			<p>Please login to system <a href="http://apps.mtdgroup.com.my/badge/">http://apps.mtdgroup.com.my/badge/</a>.</p>
			<p>Regards.</p>';
			$message = "<b>Dear ATM Team & IT- TDSS & Maintenance Team;</b>
				<p>Please be informed enclosed is TCS-User List, TCS-Access/Privileges List & TnG-AC ServiceCardWhite List for our Yearly Preventive Maintenance exercise  scheduled from <b>".$from."</b> to <b>".$to."</b>.</p>

				<p><a href='http://apps.mtdgroup.com.my/badge/src/doc/".$doc."'>Yearly Preventive Maintenance</a></p>
				<p>Due to that we need you to review, revise the list of users under your group level (and advise us accordingly (Name/Group Level/Authorized Plaza, Privileges and the STATUS of the ID).</p>
				<p>Kindly re-validate too the TnG-AC list for any unauthorised TnG-Access Card.</p>
				<p>For any housekeeping on StaffParameter and TnG-AC and  please login to system <a href='http://apps.mtdgroup.com.my/badge/'>apps.mtdgroup.com.my/badge</a> ; any changes shall be request by or before ".$to."</p>
				<p>For any changes on list  (TCS Acess List -Privileges)  need to feedback  and revert by email to us by or before  ".$to." for our further action.</p>
				<p>NOTE:</p>
				<p>1. Kindly circulate it to all plaza’s representative.</p>
				<p>2. This is an auto notification from System. Please do not reply.</p>";
			$body =  $message_header.$message.$message_footer;
			$email = "syamsinar.shamsuddin@mtdgroup.com.my,rohaizan.othman@mtdgroup.com.my,norbisarman.arahman@mtdgroup.com.my,hafit.ismail@mtdgroup.com.my,suriyani.sabtu@mtdgroup.com.my";
			mail($email,$subject,$body,$header);
		// }
	}
}
?>
