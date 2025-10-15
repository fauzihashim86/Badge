<?php $row = employee_detail($_SESSION["login"]["username"]);?>
<div class="row">
  <div class="col-md-3">
    <div class="card card-info card-outline">
      <div class="card-body box-profile">
        <!-- <div class="text-center">
          <img class="profile-user-img img-fluid img-circle" src="../../dist/img/user4-128x128.jpg">
        </div> -->
        <h3 class="profile-username text-center"><?php echo $row['employee_name'];?></h3>
        <p class="text-muted text-center"><?php echo $row['employee_position'];?></p>
        <ul class="list-group list-group-unbordered mb-3">
          <li class="list-group-item">
            <b>Employee`s No:</b> <label class="float-right" style="color:blue;"><?php echo $row['employee_ic_no'];?></label>
          </li>
          <li class="list-group-item">
            <b>Email:</b> <label class="float-right" style="color:blue;"><?php echo $row['employee_email'];?></label>
          </li>
          <li class="list-group-item">
            <b>Job Grade:</b> <label class="float-right" style="color:blue;"><?php echo $row['grade'];?></label>
          </li>
          <li class="list-group-item">
            <b>Date Joined:</b> <label class="float-right" style="color:blue;"><?php echo displayDate($row['employee_datejoined'],"d M Y");?></label>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-9">
    <div class="card card-info card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="far fa-user"></i> User Profile</h3>
        <!-- <div class="card-tools">
          <button type="button" class="btn btn-sm btn-info" data-card-widget="collapse">
            <i class="fas fa-minus"></i>
          </button>
        </div> -->
      </div>
      <div class="card-body">
        <strong><i class="fas fa-cubes mr-1"></i> Department</strong>
        <p class="text-muted"><?php echo $row['description'];?></p>
        <hr>
        <strong><i class="fas fa-building mr-1"></i> Company</strong>
        <p class="text-muted"><?php echo $row['comp'];?></p>
        <hr>
        <strong><i class="fas fa-user-friends mr-1"></i> Immediate Superior</strong>
        <p class="text-muted"><?php echo $row['immediateName'];?></p>
        <hr>
        <strong><i class="fas fa-user-friends mr-1"></i> Superior</strong>
        <p class="text-muted"><?php echo $row['supervisorName'];?></p>
        <hr>
        <strong><i class="fas fa-shield-alt mr-1"></i> Access/Task</strong>
        <p class="text-muted">
          <?php
          $access = $_SESSION['login']['access'];
          $result = executeQuery("SELECT * FROM task WHERE task_id IN($access)");
          if($result->rowCount() > 0){
            ?><ul><?php
            while($row = $result->fetch()){
              ?><li class="nav-item"><?php echo $row['task_desc'];?></li><?php
            }
            ?></ul><?php
          }
          ?>
        </p>
        <?php if($_SESSION['login']['location'] <> null){?>
        <hr>
        <strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong>
        <p class="text-muted">
          <?php
          $location = $_SESSION['login']['location'];
          $result = executeQuery("SELECT * FROM region WHERE region_id IN(SELECT DISTINCT(loc_region_id) FROM location WHERE loc_id IN($location))");// LEFT JOIN location ON loc_region_id=region_id WHERE loc_id IN($location)");
          if($result->rowCount() > 0){
            ?><ol><?php
            while($row = $result->fetch()){
              $region = $row['region_id'];
              ?>
              <li class="nav-item"><?php echo $row['region_desc'];?></li>
              <ul>
                <?php
                  $results = executeQuery("SELECT * FROM location WHERE loc_id IN($location) AND loc_region_id=$region");
                  while($rows = $results->fetch()){
                ?>
                  <li><?php echo $rows['loc_desc'];?></li>
                <?php }?>
              </ul>
              <?php
            }
            ?></ol><?php
          }
          ?>
        </p>
      <?php }?>
      </div>
    </div>
  </div>
</div>
