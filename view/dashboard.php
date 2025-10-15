<?php
$access = explode(",",$_SESSION["login"]["access"]);
$array = array();
if(in_array(2,$access)){
  array_push($array,1);
}
if(in_array(3,$access)){
  array_push($array,3);
}
if(in_array(4,$access)){
  array_push($array,5);
}
if(in_array(5,$access)){
  array_push($array,8);
}
if(in_array(6,$access)){
  array_push($array,9);
}
if(in_array(7,$access)){
  array_push($array,10);
}
if(in_array(8,$access)){
  array_push($array,13);
}
?>
<div class="card card-info card-outline">
  <!-- <div class="card-tools text-right">
    <button type="button" class="btn btn-sm" data-card-widget="collapse">
      <i class="fas fa-minus"></i>
    </button>
  </div> -->
  <div class="card-body">
    <div class="row">
      <div class="col-md-12">
        <p><h3>Welcome Back,</h3></p><p><h2 style="color:blue;font-weight:bold;"><?php echo $_SESSION["login"]["name"];?></h2></p>
      </div>
    </div>
    <?php
    $sta = implode(",",$array);
    if(!$sta) {
      $counter = 0;
    } else {
      $result = executeQuery("SELECT ref_id FROM reference WHERE ref_status_id IN(".$sta.") AND ref_acknowledge_by IS NULL");
      $counter = $result->rowCount();
    }
    if($counter > 0){
    ?>
    <div class="row">
      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3" style="box-shadow: 2px 2px gray;">
          <span class="info-box-icon bg-danger elevation-1"><?php echo $counter;?></span>
          <div class="info-box-content">
            <span class="info-box-text">PENDING APPROVAL</span>
            <span class="info-box-number">
              <small><a href="./?id=4&task=approval">More info <i class="fas fa-arrow-circle-right"></i></a></small>
            </span>
          </div>
        </div>
      </div>
    </div>
  <?php }?>
  </div>
  <div class="card-footer text-center">
    <div class="row">
      <?php if(access(4) == "true"){?>
        <div class="col-sm-3 col-6">
          <div class="description-block border-right">
            <span class="description-percentage text-primary"><b><?php dashboard("new");?></b></span>
            <h5 class="description-header">ON-GOING REQUEST(S)</h5>
            <span><a href="./?id=4">More info <i class="fas fa-arrow-circle-right"></i></a></span>
          </div>
        </div>
      <div class="col-sm-3 col-6">
        <div class="description-block border-right">
          <span class="description-percentage text-secondary"><b><?php dashboard("draw");?></b></span>
          <h5 class="description-header">WITHDRAW</h5>
          <span><a href="./?id=5&task=withdraw">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
      <div class="col-sm-3 col-6">
        <div class="description-block border-right">
          <span class="description-percentage text-success"><b><?php dashboard("active");?></b></span>
          <h5 class="description-header">ACTIVE</h5>
          <span><a href="./?id=5&task=active">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
      <div class="col-sm-3 col-6">
        <div class="description-block">
          <span class="description-percentage text-danger"><b><?php dashboard("inactive");?></b></span>
          <h5 class="description-header">INACTIVE</h5>
          <span><a href="./?id=5&task=inactive">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
    <?php } else {?>
      <div class="col-sm-4 col-6">
        <div class="description-block border-right">
          <span class="description-percentage text-secondary"><b><?php dashboard("draw");?></b></span>
          <h5 class="description-header">WITHDRAW</h5>
          <span><a href="./?id=5&task=withdraw">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
      <div class="col-sm-4 col-6">
        <div class="description-block border-right">
          <span class="description-percentage text-success"><b><?php dashboard("active");?></b></span>
          <h5 class="description-header">ACTIVE</h5>
          <span><a href="./?id=5&task=active">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
      <div class="col-sm-4 col-6">
        <div class="description-block">
          <span class="description-percentage text-danger"><b><?php dashboard("inactive");?></b></span>
          <h5 class="description-header">INACTIVE</h5>
          <span><a href="./?id=5&task=inactive">More info <i class="fas fa-arrow-circle-right"></i></a></span>
        </div>
      </div>
    <?php }?>
    </div>
  </div>
</div>
