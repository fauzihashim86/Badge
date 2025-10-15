<?php if(access(1) == "true"){?>
<div class="card card-info card-outline">
  <div class="card-header">
    <h3 class="card-title"><i class="far fa-id-badge"></i> New Request (REF NO: <b>ITD/TSSM/TSA/<?php echo getRef();?></b>)</h3>
    <div class="card-tools">
      <div class="btn-group">
        <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown" data-offset="-52">
          <i class="fas fa-bars"></i>
        </button>
        <div class="dropdown-menu" role="menu">
          <a style="cursor:pointer;" onclick="showModal('lg','new')" class="dropdown-item"><i class="fas fa-plus"></i> New Request</a>
        </div>
      </div>
      <button type="button" class="btn btn-sm btn-info" data-card-widget="collapse">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  </div>
  <input type="hidden" id="new_ref" value="ITD/TSSM/TSA/<?php echo getRef();?>">
  <div class="card-body table-responsive" id="table-content">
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
              <th>Remark</th>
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
              <th>Remark</th>
              <th>&nbsp;</th>
            </tr>
          </tfoot>
        </table>
        <input type="hidden" id="newSubmit" value="<?php echo $count;?>">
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
  </div>
  <div class="card-footer">
    <div class="row">
      <div class="col-12 text-right">
        <button class="btn btn-info btn-sm" onclick="submitForm('new')"><i class="far fa-paper-plane"></i> Submit</button>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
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
<?php } else {
  require_once "403.php";
}?>
