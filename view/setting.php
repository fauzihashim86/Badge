<div class="row">
  <div class="col-md-12">
    <div class="card card-info card-outline card-outline-tabs">
      <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs">
          <?php if(administrator($_SESSION["login"]["id"]) == "IT"){?>
            <li class="nav-item"><a class="nav-link <?php if(administrator($_SESSION["login"]["id"]) == "IT"){?>active<?php }?>" href="#tabs-type" data-toggle="tab">Type</a></li>
            <li class="nav-item"><a class="nav-link" href="#tabs-position" data-toggle="tab">Position</a></li>
            <li class="nav-item"><a class="nav-link" href="#tabs-region" data-toggle="tab">Region</a></li>
            <li class="nav-item"><a class="nav-link" href="#tabs-location" data-toggle="tab">Toll Plaza</a></li>
            <li class="nav-item"><a class="nav-link" href="#tabs-house" data-toggle="tab">Housekeeping</a></li>
          <?php } if(administrator($_SESSION["login"]["id"]) == "ATM"){?>
            <li class="nav-item"><a class="nav-link <?php if(administrator($_SESSION["login"]["id"]) == "ATM"){?>active<?php }?>" href="#tabs-oe" data-toggle="tab">Operation Executive</a></li>
          <?php }?>
        </ul>
      </div>
      <div class="card-body">
        <div class="tab-content">
          <div class="tab-pane <?php if(administrator($_SESSION["login"]["id"]) == "IT"){?>active<?php }?>" id="tabs-type">
            <div class="row">
              <div class="col-12 text-right">
                <button class="btn btn-info btn-sm" onclick="showModal('md','type')"><i class="fas fa-plus"></i> New</button><hr>
              </div>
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
          </div>
          <div class="tab-pane" id="tabs-position">
            <div class="row">
              <div class="col-12 text-right">
                <button class="btn btn-info btn-sm" onclick="showModal('xl','position')"><i class="fas fa-plus"></i> New</button><hr>
              </div>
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
          </div>
          <div class="tab-pane" id="tabs-region">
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
          </div>
          <div class="tab-pane" id="tabs-location">
            <div class="row">
              <div class="col-12 text-right">
                <button class="btn btn-info btn-sm" onclick="showModal('md','location')"><i class="fas fa-plus"></i> New</button><hr>
              </div>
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
          </div>
          <div class="tab-pane" id="tabs-house">
            <div class="row">
              <div class="col-12 text-right">
                <button class="btn btn-info btn-sm" onclick="showModal('md','house')"><i class="fas fa-plus"></i> New</button><hr>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <table class="table tableExport">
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
          </div>
          <div class="tab-pane <?php if(administrator($_SESSION["login"]["id"]) == "ATM"){?>active<?php }?>" id="tabs-oe">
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
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
