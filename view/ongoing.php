<div class="card card-info card-outline">
  <div class="card-header">
    <h3 class="card-title"><i class="far fa-id-badge"></i> On-going Request</h3>
    <div class="card-tools">
      <button type="button" class="btn btn-sm btn-info" data-card-widget="collapse">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  </div>
  <div class="card-body p-0" id="table-content">
    <div class="row">
      <div class="col-12 table-responsive">
        <table class="table">
          <thead>
            <tr class="text-center">
              <th>No</th>
              <th>Ref No</th>
              <th>Request By</th>
              <th>Date Request</th>
              <th>W.E.F</th>
              <th>Remarks</th>
              <th>&nbsp;</th>
              <th width="17%">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $count = 1;
              $query = "SELECT ref_code,ref_request_by,ref_date,ref_remark,ref_status_id,ref_acknowledge_by FROM reference WHERE ref_status_id";
              if(isset($_GET['task'])){
                $task = $_GET['task'];
                if($task == "approval"){
                  $result = executeQuery("SELECT task_status_id FROM task WHERE task_id IN(".$_SESSION['login']['access'].") AND task_status_id IS NOT NULL");
                  $c = 0;
                  $status = "";
                  while($row = $result->fetch()){
                    if($c > 0){
                      $status .= ",".$row['task_status_id'];
                    } else {
                      $status .= $row['task_status_id'];
                    }
                    $c++;
                  }
                  $query .= " IN($status) AND ref_acknowledge_by IS NULL";
                } else {
                  $query .= " NOT IN(4) AND ref_acknowledge_by IS NULL";
                }
              } else {
                $query .= " NOT IN(4) AND ref_acknowledge_by IS NULL";
              }
              $result = executeQuery($query);
              if($result->rowCount() > 0) {
                while($row = $result->fetch()){
            ?>
              <tr class="text-center">
                <td><?php echo $count++;?></td>
                <td class="text-left"><?php echo $row['ref_code'];?></td>
                <td class="text-left"><?php echo getUsername($row['ref_request_by']);?></td>
                <td><?php echo displayDate($row['ref_date'],"d M Y h:i A");?></td>
                <td><?php echo displayDate(countDate(displayDate($row['ref_date'],"Y-m-d")),"d M Y");?></td>
                <td>
                  <?php if($row['ref_remark'] != null){?>
                    <a style="cursor:pointer;" data-toggle="tooltip" rel="tooltip" title="" class="example" data-original-title="<?php echo $row['ref_remark'];?>"><i class="far fa-comment-alt"></i></a>
                  <?php }?>
                </td>
                <td class="text-left"><?php getStatus($row['ref_status_id'],$row['ref_acknowledge_by'],$row['ref_code']);?></td>
                <td class="text-right">
                  <button type="button" class="btn btn-info btn-sm mb-1" onclick="showModal('xl','view','<?php echo $row['ref_code'];?>')"><i class="far fa-eye"></i> View Detail</button>
                  <?php if(access(2,"task") == "true" && $row['ref_status_id'] == 1){?>
                    <button type="button" class="btn btn-info btn-sm mb-2" onclick="showModal('xl','review','<?php echo $row['ref_code'];?>')">Review & Update</button>
                    <button type="button" class="btn btn-info btn-sm" onclick="withdraw('<?php echo $row['ref_code'];?>')">Withdraw</button>
                  <?php } if(access(3,"task") == "true" && $row['ref_status_id'] == 3){?>
                    <button type="button" class="btn btn-info btn-sm mb-2" onclick="showModal('xl','atm','<?php echo $row['ref_code'];?>')">Approve Request</button>
                    <button type="button" class="btn btn-info btn-sm" onclick="withdraw('<?php echo $row['ref_code'];?>')">Withdraw</button>
                  <?php } if(access(4,"task") == "true" && $row['ref_status_id'] == 5){?>
                    <button type="button" class="btn btn-info btn-sm" onclick="showModal('xl','update','<?php echo $row['ref_code'];?>')">Update Request</button>
                  <?php } if(access(5,"task") == "true" && $row['ref_status_id'] == 8){?>
                    <button type="button" class="btn btn-info btn-sm" onclick="showModal('xl','check','<?php echo $row['ref_code'];?>')">Check Request</button>
                  <?php } if(access(6,"task") == "true" && $row['ref_status_id'] == 9){?>
                    <button type="button" class="btn btn-info btn-sm" onclick="showModal('xl','verify','<?php echo $row['ref_code'];?>')">Verify Request</button>
                  <?php } if(access(7,"task") == "true" && $row['ref_status_id'] == 10){?>
                    <button type="button" class="btn btn-info btn-sm" onclick="showModal('xl','it','<?php echo $row['ref_code'];?>')">Approve Request</button>
                  <?php } if(access(8,"task") == "true" && $row['ref_status_id'] == 13){?>
                    <button type="button" class="btn btn-info btn-sm" onclick="showModal('xl','acknowledge','<?php echo $row['ref_code'];?>')">Acknowledge Request</button>
                  <?php } ?>
                </td>
              </tr>
            <?php }} else {?>
              <tr class="text-center">
                <td colspan="6">No item in this list<td>
              </tr>
            <?php }?>
          </tbody>
          <tfoot>
            <tr class="text-center">
              <th>No</th>
              <th>Ref No</th>
              <th>Request By</th>
              <th>Date Request</th>
              <th>W.E.F</th>
              <th>Remarks</th>
              <th>&nbsp;</th>
              <th>Action</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  <!-- <div class="card-body">
    <div class="row">
      <div class="col-md-12" id="form">ff
      </div>
    </div>
  </div> -->
  <div class="card-footer">
    <div class="row">
      <div class="col-12">
        <p class="text-sm"><small>Type [
          <?php
          $count = 0;
          $str = "";
          $result = executeQuery("SELECT type_desc,type_desc_code FROM type");
          while($row = $result->fetch()) {
            if($count == 0) {
              $str .= "<b>".$row['type_desc_code']."</b> : ".$row['type_desc'];
            } else {
              $str .= " | <b>".$row['type_desc_code']."</b> : ".$row['type_desc'];
            }
            $count++;
          }
          echo $str."]</small>";
          ?>
        </p>
        <p class="text-sm"><small>Position [
          <?php
          $count = 0;
          $str = "";
          $result = executeQuery("SELECT post_desc,post_desc_code FROM post");
          while($row = $result->fetch()) {
            if($count == 0) {
              $str .= "<b>".$row['post_desc_code']."</b> : ".$row['post_desc'];
            } else {
              $str .= " | <b>".$row['post_desc_code']."</b> : ".$row['post_desc'];
            }
            $count++;
          }
          echo $str."]</small>";
          ?>
        </p>
        <p class="text-sm"><small>Location [
          <?php
          $count = 0;
          $str = "";
          $result = executeQuery("SELECT loc_desc,loc_desc_code FROM location");
          while($row = $result->fetch()) {
            if($count == 0) {
              $str .= "<b>".$row['loc_desc_code']."</b> : ".$row['loc_desc'];
            } else {
              $str .= " | <b>".$row['loc_desc_code']."</b> : ".$row['loc_desc'];
            }
            $count++;
          }
          echo $str."]</small>";
          ?>
        </p>
      </div>
    </div>
  </div>
</div>
