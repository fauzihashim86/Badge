<?php
$result = executeQuery("SELECT * FROM reference WHERE ref_status_id!=4 AND ref_code LIKE '%PM".date("Y")."%'");
if($result->rowCount() < countHouse() && house()) {
$ref = "ITD/TSSM/TSA/".getRef("year");
?>
<div class="row">
  <div class="col-md-12">
    Ref No : <label><?php echo $ref;?></label><br>
    Preventive Maintenance List : <label>
    <?php
    $date = date("Y-m-d");
    $result = executeQuery("SELECT house_doc FROM house WHERE '$date' BETWEEN house_from AND house_to");
    $row = $result->fetch();
    if($row['house_doc'] != ""){
    ?>
      <a href="src/doc/<?php echo $row['house_doc'];?>" target="_blank"><i class="fa fa-file-download"></i></a>
    <?php } else {?>
      N/A
    <?php }?>
    </label>
    <input type="hidden" id="new_ref" value="<?php echo $ref;?>">
  </div>
</div>
<div class="row">
  <div class="col-md-12">
    <div class="card card-success card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="far fa-id-badge"></i> Active List</h3>
      </div>
      <div class="card-body table-responsive">
        <div class="row">
          <div class="col-md-12" id="active-list">
            <?php active_list($ref);?>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <div class="col-md-12 text-right"><br>
          <button class="btn btn-info btn-sm" onclick="submitForm('add')"><i class="fas fa-arrow-down"></i> Add to list</button>
        </div>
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
</div>
<div class="row">
  <div class="col-md-12">
    <div class="card card-danger card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="far fa-id-badge"></i> Inactive List</h3>
      </div>
      <div class="card-body table-responsive">
        <div class="row">
          <div class="col-md-12" id="inactive-list">
            <?php inactive_list($ref);?>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <div class="col-md-12 text-right"><br>
          <button class="btn btn-danger btn-sm" onclick="submitForm('remove')"><i class="fas fa-arrow-up"></i> Remove from list</button>
        </div>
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
</div>
<div class="row">
  <div class="col-md-12">
    <div class="form-group">
      <label for="exampleInputEmail1">Remarks</label>
      <textarea class="form-control" rows="4" id="remark" placeholder="Enter ..."></textarea>
    </div>
  </div>
  <div class="col-md-12 text-right">
    <button class="btn btn-info btn-sm" onclick="submitForm('clean')"><i class="far fa-paper-plane"></i> Submit</button>
  </div>
</div>
<div class="row">
  <div class="col-md-12">&nbsp;</div>
</div>
<?php } else {?>
  <div class="error-page">
    <h2 class="headline text-danger"><i class="fas fa-lock"></i></h2>
    <div class="error-content">
      <h3><i class="fas fa-lock text-danger"></i> Oops! Function has been lock.</h3>
      <p>
        Due to end of schedule for preventive maintenance or it been submited.<br>
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Preventive Maintenance Schedule</h3>
          </div>
          <div class="card-body">
            <table class="table table-sm">
              <thead>
                <tr class="text-center">
                  <th style="width: 10px">#</th>
                  <th>Date Range</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $c = 1;
                  $year = date("Y");
                  $result = executeQuery("SELECT * FROM house WHERE house_year=".$year);
                  while($row = $result->fetch()){
                ?>
                <tr class="text-center">
                  <td><?php echo $c++;?></td>
                  <td><?php echo displayDate($row['house_from'],"d M Y")." to ".displayDate($row['house_to'],"d M Y");?></td>
                </tr>
                <?php }?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Preventive Maintenance</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-sm">
              <thead>
                <tr class="text-center">
                  <th style="width: 10px">#</th>
                  <th>Request Date</th>
                  <th>Reference Number</th>
                  <th width="30%">Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $c = 1;
                  $year = date("Y");
                  $pm = "PM".$year;
                  $result = executeQuery("SELECT * FROM reference WHERE ref_code LIKE '%$pm%'");
                  if($result->rowCount()>0){
                  while($row = $result->fetch()){
                  ?>
                  <tr class="text-center">
                    <td><?php echo $c++;?></td>
                    <td><?php echo displayDate($row['ref_date'],"d M Y");?></td>
                    <td><a href="#" style="cursor:pointer;" onclick="showModal('xl','view','<?php echo $row['ref_code'];?>')"><?php echo $row['ref_code'];?></a></td>
                    <td class="text-left"><?php getStatus($row['ref_status_id'],$row['ref_acknowledge_by'],$row['ref_code']);?></td>
                  </tr>
                <?php }} else {?>
                  <tr class="text-center">
                    <td colspan="4">No Data Available</td>
                  </tr>
                <?php }?>
              </tbody>
            </table>
          </div>
        </div>
        Meanwhile, you may <a href="./">return to dashboard</a>.
      </p>
      </form>
    </div>
  </div>
<?php }?>
