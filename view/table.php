<div class="row">
  <div class="col-12">
  <div class="card card-info card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
      <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
        <li class="nav-item">
          <a class="nav-link active" id="custom-tabs-four-home-tab" data-toggle="pill" href="#tabs-type" role="tab" aria-controls="custom-tabs-four-home" aria-selected="true">Type</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="custom-tabs-four-profile-tab" data-toggle="pill" href="#tabs-position" role="tab" aria-controls="custom-tabs-four-profile" aria-selected="false">Position</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="custom-tabs-four-messages-tab" data-toggle="pill" href="#tabs-location" role="tab" aria-controls="custom-tabs-four-messages" aria-selected="false">Location/Toll Plaza</a>
        </li>
      </ul>
    </div>
    <div class="card-body">
      <div class="tab-content" id="custom-tabs-four-tabContent">
        <div class="tab-pane fade show active" id="tabs-type" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">
          <div class="row">
            <button class="btn btn-info btn-sm" onclick="showModal('md','type')"><i class="fas fa-plus"></i> New</button>
          </div>
          <div class="row">
            <div class="col-12">
              <table class="table tableExport">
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
                        <div class="icheck-primary d-inline">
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
        </div>
        <div class="tab-pane fade" id="tabs-position" role="tabpanel" aria-labelledby="custom-tabs-four-profile-tab">
          <div class="row">
            <button class="btn btn-info btn-sm" onclick="showModal('md','position')"><i class="fas fa-plus"></i> New</button>
          </div>
          <div class="row">
            <div class="col-12">
              <table class="table tableExport">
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
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="post_<?php echo $row['post_id'];?>" onclick="updStatus(<?php echo $row['post_id'];?>,'post')" <?php if($row['post_status_id'] == 13) { echo "checked";}?>>
                          <label for="post_<?php echo $row['post_id'];?>"></label>
                        </div>
                      </td>
                      <td><button class="btn btn-info btn-sm" onclick="showModal('md','position',<?php echo $row['post_id'];?>)"><i class="far fa-edit"></i> Edit</button></td>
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
        </div>
        <div class="tab-pane fade" id="tabs-location" role="tabpanel" aria-labelledby="custom-tabs-four-messages-tab">
          <div class="row">
            <button class="btn btn-info btn-sm" onclick="showModal('md','location')"><i class="fas fa-plus"></i> New</button>
          </div>
          <div class="row">
            <div class="col-12">
              <table class="table tableExport">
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
                        <div class="icheck-primary d-inline">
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
        </div>
      </div>
    </div>
    </div>
  </div>
</div>
