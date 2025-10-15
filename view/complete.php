<div class="card card-info card-outline">
  <div class="card-header">
    <h3 class="card-title">
      <?php if(isset($_GET['task'])){
        echo "<i class=\"fas fa-list\"></i> ".$title;
      } else {?>
        <i class="fas fa-book"></i> Report
      <?php }?>
    </h3>
    <div class="card-tools">
      <button type="button" class="btn btn-sm btn-info" data-card-widget="collapse">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  </div>
  <div class="card-body">
    <?php if(!isset($_GET['task'])){?>
    <div class="row">
      <div class="col-md-6 form-group">
        <label>Select Date Range:</label>
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">
              <i class="far fa-calendar-alt"></i>
            </span>
          </div>
          <input type="text" class="form-control float-right daterange" id="reportDate">
        </div>
      </div>
      <div class="col-md-6 form-group">
        <label>Reference Number:</label>
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">
              <i class="far fa-file-alt"></i>
            </span>
          </div>
          <input type="text" class="form-control float-right" id="reference">
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <div class="form-group" id="type">
          <label for="exampleInputEmail1">Request By :</label>
          <select class="form-control" data-placeholder="Please Select" style="width: 100%;" id="requestBy">
            <option value="0">Please Select</option>
            <?php
              $result = executeQuery("SELECT DISTINCT(ref_request_by) AS user_id FROM reference WHERE ref_request_by IS NOT NULL");
              while($row = $result->fetch()){
            ?>
              <option value="<?php echo $row['user_id'];?>"><?php echo getUsername($row['user_id']);?></option>
            <?php }?>
          </select>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group" id="type">
          <label for="exampleInputEmail1">Type :</label>
          <select class="form-control" data-placeholder="Please Select" style="width: 100%;" id="reportType">
            <option value="0">Please Select</option>
            <?php type();?>
          </select>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label for="exampleInputEmail1">Position :</label>
          <select class="form-control" id="reportPosition">
            <option value="0">-- Please Select --</option>
            <?php position();?>
          </select>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label for="exampleInputEmail1">Location :</label>
          <select class="form-control" data-placeholder="Please Select" style="width: 100%;" id="reportLocation">
            <option value="0">Please Select</option>
            <?php location();?>
          </select>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12 text-right">
        <button class="btn btn-info btn-sm" onclick="submitForm('search')"><i class="fas fa-search"></i> Search</button>
      </div>
    </div>
    <hr>
  <?php }?>
    <div class="row table-responsive" id="reportBody">
      <?php
      if(isset($_GET['task'])){
        $task = $_GET['task'];
        $query = "SELECT * FROM reference WHERE ref_status_id";
        if($task == "withdraw"){
          $query .= " IN(4)";
      ?>
      <table id="tableComplete" class="table table-bordered">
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
            $count = 1;
            $result = executeQuery($query);
              while($row = $result->fetch()){
              ?>
              <tr class="text-center">
                <td><?php echo $count++;?></td>
                <td class="text-left"><?php echo $row['ref_code'];?></td>
                <td><?php echo displayDate($row['ref_date'],"d M Y h:i A");?></td>
                <td class="text-left"><?php echo getUsername($row['ref_request_by']);?></td>
                <td>
                  <?php if($task == "withdraw"){?>
                    <button type="button" class="btn btn-sm bg-gradient-info" onclick="showModal('xl','view','<?php echo $row['ref_code'];?>')"><i class="far fa-eye"></i> View Detail</button></td>
                  <?php } else {?>
                    <button type="button" class="btn btn-sm bg-gradient-info" onclick="showModal('xl','report','<?php echo $row['ref_code'];?>')"><i class="far fa-file-pdf"></i> Report</button></td>
                  <?php }?>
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
    <?php } else {
      if($task == "active"){
        $query = "SELECT * FROM form
                  LEFT JOIN post ON post_id=form_post_id
                  WHERE form_status=1 AND form_type_id LIKE '%1%'";
      } else if($task == "inactive"){
        $query = "SELECT * FROM form
                  LEFT JOIN post ON post_id=form_post_id
                  WHERE form_status=1 AND form_type_id LIKE '%5%'";
      }
      ?>
      <div class="row">
  			<div class="col-md-12">
          <table id="tableComplete" class="table table-bordered">
            <thead>
              <tr class="text-center">
                <th>#</th>
                <th>Ref No</th>
                <th>Type</th>
                <th>Name</th>
                <th>Position</th>
                <th>Location</th>
                <th>Badge ID</th>
                <th>W.E.F</th>
                <th>Qty Card</th>
                <th>Remark</th>
                <th>&nbsp;</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $count = 1;
                $result = executeQuery($query);
                if($result->rowCount() > 0) {
                  while($row = $result->fetch()){
              ?>
                <tr class="text-center">
                  <td><?php echo $count++;?></td>
                  <td><?php echo $row['form_ref_no'];?></td>
                  <td><?php showType($row['form_type_id']);?></td>
                  <td class="text-left"><?php echo $row['form_username'];?></td>
                  <td><?php echo $row['post_desc_code'];?></td>
                  <td><?php echo getLocation($row['form_loc_id']);?></td>
                  <td><?php isEmpty($row['form_badge_no']);?></td>
                  <td><?php echo displayDate($row['form_date_join'],"d M Y");?></td>
                  <td><?php echo $row['form_quantity'];?></td>
                  <td><?php echo $row['form_remark'];?></td>
                  <td>
                    <button type="button" title="Report" class="btn btn-sm bg-gradient-info" onclick="showModal('xl','report','<?php echo $row['form_ref_no'];?>')"><i class="far fa-file-pdf"></i></button>
                  </td>
                </tr>
              <?php }}?>
            </tbody>
            <tfoot>
              <tr class="text-center">
                <th>#</th>
                <th>Ref No</th>
                <th>Type</th>
                <th>Name</th>
                <th>Position</th>
                <th>Location</th>
                <th>Badge ID</th>
                <th>W.E.F</th>
                <th>Qty Card</th>
                <th>Remark</th>
                <th>&nbsp;</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
      <?php
    }
    ?>
    <?php }?>
    </div>
  </div>
</div>
