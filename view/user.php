<div class="row">
  <div class="col-md-5">
    <div class="form-group">
      <label>User List</label>
      <select class="form-control select2" id="userlist" onchange="getAccess()">
        <option value="0">-- Please Select --</option>
        <?php
          if(administrator($_SESSION["login"]["id"]) == "IT"){
            $group = "dept_desc='GROUP IT & TECHNICAL SUPPORT DEPARTMENT'";
          } else {
            $group = "dept_desc='OPERATION DIVISION'";
          }
          // $group = "dept_desc IN('OPERATION DIVISION','GROUP IT & TECHNICAL SUPPORT DEPARTMENT')";
          $result = executeQuery("SELECT user_id,employee_name FROM eleave_v4.employee_info
                    WHERE ".$group." AND status='Active'
                    ORDER BY employee_name");
          while($row = $result->fetch()){
        ?>
          <option value="<?php echo $row['user_id'];?>"><?php echo $row['employee_name'];?></option>
        <?php }?>
      </select>
    </div>
  </div>
</div>
<div class="row" id="user"></div>
<div class="row">
  <div class="col-md-12">
    <div class="card card-info card-outline">
      <div class="card-body box-profile">
        <table class="table tableExport table-striped">
          <thead>
            <tr class="text-center">
              <th>#</th>
              <th>Name</th>
              <th>Task</th>
              <th>Location</th>
              <th width="10%">&nbsp;</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $count = 1;
              $query = "SELECT access_id,user_id,employee_name,access_task_id,access_loc_id FROM access
                        LEFT JOIN eleave_v4.employee_info ON access_user_id=user_id";
              if(administrator($_SESSION["login"]["id"]) != "IT"){
                $query .= " WHERE dept_desc='OPERATION DIVISION'";
              }
              $query .= " ORDER BY employee_name ASC";
              $result = executeQuery($query);
              while($row = $result->fetch()){
            ?>
              <tr class="text-center">
                <td><?php echo $count++;?></td>
                <td class="text-left"><?php echo $row['employee_name'];?></td>
                <td class="text-left"><?php echo getTask($row['access_task_id']);?></td>
                <td class="text-left"><?php echo getLocation($row['access_loc_id']);?></td>
                <td><button class="btn btn-info btn-sm" onclick="getAccess(<?php echo $row['user_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
              </tr>
            <?php }?>
          </tbody>
          <tfoot>
            <tr class="text-center">
              <tr class="text-center">
                <th>#</th>
                <th>Name</th>
                <th>Task</th>
                <th>Location</th>
                <th>&nbsp;</th>
              </tr>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
