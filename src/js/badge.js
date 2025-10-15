$('.select2').select2();
$('.tableExport').DataTable();
window.onscroll = function(){
  pageOffset = window.pageYOffset;
  if(pageOffset >= 200){
    $('#back-to-top').show();
  } else {
    $('#back-to-top').hide();
  }
};
function lockscreen(){
  $.ajax({
  type: "POST",
   url: "include/function.php",
   data: {
     func: "lock"
   },
   success: function(data) {
     location.reload();
   }
 });
}
function formatRepo (repo) {
  if (repo.loading) {
    return repo.text;
  }

  var $container = $(
    "<div class='select2-result-repository clearfix'>" +
      "<div class='select2-result-repository__avatar'><img src='" + repo.owner.avatar_url + "' /></div>" +
      "<div class='select2-result-repository__meta'>" +
        "<div class='select2-result-repository__title'></div>" +
        "<div class='select2-result-repository__description'></div>" +
        "<div class='select2-result-repository__statistics'>" +
          "<div class='select2-result-repository__forks'><i class='fa fa-flash'></i> </div>" +
          "<div class='select2-result-repository__stargazers'><i class='fa fa-star'></i> </div>" +
          "<div class='select2-result-repository__watchers'><i class='fa fa-eye'></i> </div>" +
        "</div>" +
      "</div>" +
    "</div>"
  );

  $container.find(".select2-result-repository__title").text(repo.full_name);

  return $container;
}
function formatRepoSelection (repo) {
  return repo.full_name;
}
function updBtn(form){
  badgeExist =  [];
  $.each($("input[name='checker']:checked"), function(){
    badgeExist.push($(this).val());
  });
  check = $("#checker_"+form).is(':checked');
  counter = $("#counter").val();
  tab = badgeExist.length;
  if(tab == counter){
    $("#updBtn").prop('disabled', false);
  } else {
    $("#updBtn").prop('disabled', true);
  }
  $.ajax({
  type: "POST",
   url: "include/function.php",
   data: {
     func: "update_button",
     form: form,
     check: check
   },
   success: function(data) {
     // console.log(data);
   }
 });
}
function showModal(size=null,task=null,id=null){
  $("#modal-"+size).modal("show");
  fd = new FormData();
  fd.append('func',"modal");
  fd.append('task',task);
  title = "";
  footer = "";
  if(task == "new") {
    title = "<i class='far fa-id-badge'></i> New Request";
    $("#modal-"+size+" .modal-body").html("<center><i class=\"fas fa-2x fa-sync-alt fa-spin\"></i></center>");
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('form_new')\"><i class=\"fas fa-plus\"></i> Add New</button>";
  } else if(task == "edit") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Edit Request";
    $("#modal-"+size+" .modal-body").html("<center><i class=\"fas fa-2x fa-sync-alt fa-spin\"></i></center>");
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('form_edit')\"><i class=\"fas fa-envelope\"></i> Save</button>";
  } else if(task == "review") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Review Request";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('review')\"><i class=\"far fa-paper-plane\"></i> Submit Review</button>";
  } else if(task == "atm") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Pending Approval";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('atm')\"><i class=\"fas fa-check\"></i> Approved</button>";
  } else if(task == "update") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Update Request";
    footer = footer+"<button type=\"button\" id=\"updBtn\" class=\"btn btn-info\" onclick=\"saved('update')\" disabled><i class=\"fas fa-check\"></i> Update Request</button>";
  } else if(task == "check") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Check Request";
    footer = footer+"<button type=\"button\" id=\"updBtn\" class=\"btn btn-info\" onclick=\"saved('check')\" disabled><i class=\"fas fa-check\"></i> Check Request</button>";
  } else if(task == "verify") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Verify Request";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('verify')\"><i class=\"fas fa-check\"></i> Verify Request</button>";
  } else if(task == "it") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Approve Request";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('it')\"><i class=\"fas fa-check\"></i> Approve Request</button>";
  } else if(task == "acknowledge") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Acknowledge Request";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('acknowledge')\"><i class=\"fas fa-check\"></i> Acknowledge</button>";
  } else if(task == "report") {
    title = "Ref No : <b>"+id+"</b>";
  } else if(task == "type") {
    fd.append('id',id);
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('type')\"><i class=\"fas fa-envelope\"></i> Save</button>";
    title = "<i class='fas fa-text-width'></i> Type";
  } else if(task == "position") {
    fd.append('id',id);
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('position')\"><i class=\"fas fa-envelope\"></i> Save</button>";
    title = "<i class='fas fa-user-plus'></i> Position";
  } else if(task == "location") {
    fd.append('id',id);
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" onclick=\"saved('location')\"><i class=\"fas fa-envelope\"></i> Save</button>";
    title = "<i class='fas fa-map-marker-alt'></i> Location/Toll Plaza";
  } else if(task == "view") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> REF NO: <b>"+id+"</b>";
  } else if(task == "badge") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Update Request</b>";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" id=\"save\" onclick=\"saved('badge')\"><i class=\"fas fa-envelope\"></i> Update</button>";
  } else if(task == "badges") {
    fd.append('id',id);
    title = "<i class='far fa-id-badge'></i> Add Badge No</b>";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" id=\"save\" onclick=\"saved('badge')\"><i class=\"fas fa-envelope\"></i> Save</button>";
  } else if(task == "house") {
    fd.append('id',id);
    title = "<i class='fas fa-broom'></i> Housekeeping</b>";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" id=\"save\" onclick=\"saved('house')\"><i class=\"fas fa-envelope\"></i> Save</button>";
  } else if(task == "oe") {
    fd.append('id',id);
    title = "<i class='fas fa-user'></i> Operation Executive</b>";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" id=\"save\" onclick=\"saved('oe')\"><i class=\"fas fa-plus\"></i> Add to List</button>";
  } else if(task == "region") {
    fd.append('id',id);
    title = "<i class='far fa-map'></i> Region</b>";
    footer = footer+"<button type=\"button\" class=\"btn btn-info\" id=\"save\" onclick=\"saved('region')\"><i class=\"fas fa-envelope\"></i> Save</button>";
  }
  if(task == "badge"){
    footer = footer+"<button type=\"button\" class=\"btn btn-danger\" onclick=\"hideModal('md')\"><i class=\"fas fa-times\"></i> Close</button>";
  } else {
    footer = footer+"<button type=\"button\" class=\"btn btn-danger\" data-dismiss=\"modal\"><i class=\"fas fa-times\"></i> Close</button>";
  }

  $("#modal-"+size+" .modal-title").html(title);
  $("#modal-"+size+" .modal-footer").html(footer);
  if(task == "report") {
    $("#modal-"+size+" .modal-body").html("<iframe src='form_view.php?id="+id+"' width='100%' height='500' style='margin:0px; padding:0px;' allowfullscreen webkitallowfullscreen></iframe>");
  } else {
    $.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
        $("#modal-"+size+" .modal-body").html(data);
        if(task == "oe"){
          $('.select2').select2();
        }
        if(task == "new" || task == "edit") {
          $('.select2').select2();
          if(navigator.userAgent.indexOf("Firefox") != -1){
            $("#new_name").select2({
              dropdownParent: $("#modal-"+size),
              ajax: {
                 type: "POST",
                  dataType: "json",
                  url: "include/function.php",
                  delay: 250,
                  data: function (params) {
                    return {
                        q: params.term
                    };
                  },
                  processResults: function (data, page) {
                    return {
                        results: data
                    };
                  },
                  cache: true
                },
                minimumInputLength: 3,
                allowClear: false,
                templateResult: formatSubAdmin,
                tags: true,
                insertTag: function(data, tag){
                    tag.text = "Add: " + tag.text.toUpperCase();
                    tag.location = "N/A";
                    tag.position = "N/A";
                    tag.badge = "N/A";
                    data.push(tag);
                }
            });
          } else {
            $("#new_name").select2({
              ajax: {
                 type: "POST",
                  dataType: "json",
                  url: "include/function.php",
                  delay: 250,
                  data: function (params) {
                    return {
                        q: params.term
                    };
                  },
                  processResults: function (data, page) {
                    return {
                        results: data
                    };
                  },
                  cache: true
                },
                minimumInputLength: 3,
                allowClear: false,
                templateResult: formatSubAdmin,
                tags: true,
                insertTag: function(data, tag){
                    tag.text = "Add: " + tag.text.toUpperCase();
                    tag.location = "N/A";
                    tag.position = "N/A";
                    tag.badge = "N/A";
                    data.push(tag);
                }
            });
          }
        }
        $('.displayDate').datepicker({
          autoclose: true,
          maxDate: 5
        });
        $('.daterange').daterangepicker({
          locale: {
            format: 'DD/MM/YYYY'
          }
        });
        if(task == "update"){
          checkValid();
        }
      }
    });
  }
}
function hideModal(size){
  $("#modal-"+size).modal("hide");
}
function saved(form){
  fd = new FormData();
  fd.append('func',"save");
  fd.append('task',form);
  task = true;
  if(form == "form_new"){
    date = $('#new_date').val();
    name = $('#new_name').val();
    if(name == 0){
      name = $('#new_name').text().toUpperCase();
    }
    type = $('#new_type').val();
    position = $('#new_position').val();
    locate = $('#new_location').val();
    quantity = $('#new_quantity').val();
    remark = $('#new_remark').val();
    badge = $('#badge').val();
    files = $('#attachment').val();
    if(type.indexOf("6") != -1){
      service = $("#new_service").val();
      fd.append('service',service);
    }
    if(!date || !name || type == 0 || position == 0 || locate == 0 || !files || (type.indexOf("6") != -1 && !service)) {
      fail("Please complete all required field");
      task = false;
    } else {
      if($('#attachment').val()!=''){
        if($("#attachment")[0].files[0].size > 5000705){
      		fail("File size exceed 5MB");
      	} else {
          switch($('#attachment').val().substring($('#attachment').val().lastIndexOf('.') + 1).toLowerCase()){
      			case 'jpg': case 'pdf':case 'png': case 'jpeg':
              fd.append('file',$('#attachment')[0].files[0]);
            break;
      			default:
      				fail("Please upload PDF,JPG,JPEG and PNG formats");
              task = false;
      			break;
          }
        }
      }
      fd.append('ref',$('#new_ref').val());
      fd.append('date',date);
      fd.append('name',name);
      fd.append('type',type);
      fd.append('position',position);
      fd.append('locate',locate);
      fd.append('quantity',quantity);
      fd.append('remark',remark);
      fd.append('badge',badge);
    }
  } else if(form == "form_edit"){
    date = $('#new_date').val();
    name = $('#new_name').val();
    type = $('#new_type').val();
    position = $('#new_position').val();
    locate = $('#new_location').val();
    quantity = $('#new_quantity').val();
    remark = $('#new_remark').val();
    files = $('#attachment').val();
    page = $("#page").val();
    if(type.indexOf("6") != -1){
      service = $("#new_service").val();
      fd.append('service',service);
    }
    if(!date || !name || type == 0 || position == 0 || locate == 0 && (!files || $('#attach').val() != 1)) {
      fail("Please complete all required field");
      task = false;
    } else {
      if($('#attachment').val()!=''){
        if($("#attachment")[0].files[0].size > 5000705){
      		fail("File size exceed 5MB");
      	} else {
          switch($('#attachment').val().substring($('#attachment').val().lastIndexOf('.') + 1).toLowerCase()){
      			case 'jpg': case 'pdf':case 'png': case 'jpeg':
              fd.append('file',$('#attachment')[0].files[0]);
            break;
      			default:
      				fail("Please upload PDF,JPG,JPEG and PNG formats");
              task = false;
      			break;
          }
        }
      }
      fd.append('id',$('#form_id').val());
      fd.append('date',date);
      fd.append('name',name);
      fd.append('type',type);
      fd.append('position',position);
      fd.append('locate',locate);
      fd.append('quantity',quantity);
      fd.append('remark',remark);
      fd.append('page',page);
    }
  } else if(form == "approve") {
    fd.append('id',$('#form_id').val());
  } else if(form == "reject") {
    fd.append('id',$('#form_id').val());
  } else if(form == "type"){
    fd.append('id',$('#type_id').val());
    if(!$('#type').val() || !$('#code').val()){
      fail("Field can't be empty!");
      task = false;
    } else {
      fd.append('type',$('#type').val());
      fd.append('code',$('#code').val());
    }
  } else if(form == "position"){
    fd.append('id',$('#post_id').val());
    if(!$('#post').val() || !$('#code').val()){
      fail("Field can't be empty!");
      task = false;
    } else {
      var slo =  [];
      $.each($("input[name='privilege']:checked"), function(){
        slo.push($(this).val());
      });
      fd.append('position',$('#post').val());
      fd.append('code',$('#code').val());
      fd.append('privilege',slo);
    }
  } else if(form == "location"){
    fd.append('id',$('#loc_id').val());
    if(!$('#loc').val() || !$('#code').val()){
      fail("Field can't be empty!");
      task = false;
    } else {
      fd.append('location',$('#loc').val());
      fd.append('code',$('#code').val());
      fd.append('region',$('#region').val());
    }
  } else if(form == "review"){
    if(confirm("Submit Your Review?")){
      fd.append('id',$('#code').val());
      fd.append('remark',$('#remark').val());
    } else {
      task = false;
    }
  } else if(form == "atm"){
    if(confirm("Submit Your Approval?")){
      fd.append('id',$('#code').val());
    } else {
      task = false;
    }
  } else if(form == "update"){
    badgeExist =  [];
    $.each($("input[name='badgeExist']:checked"), function(){
      badgeExist.push($(this).val());
    });
    if(badgeExist.length > 0){
      task = false;
      fail("Please set all badge no");
    } else {
      if(confirm("Update Request?")){
        fd.append('id',$('#code').val());
        fd.append('status',$('#ref_status').val());
        fd.append('ref',$('#ref_remark').val());
        fd.append('remark',$('#remark').val());
      } else {
        task = false;
      }
    }
  } else if(form == "badge"){
    id = $("#form_id").val();
    badge = $("#badge").val();
    date = $("#date_set").val();
    access = $("#access").val();
    if(!badge || !date) {
      task = false;
      fail("All field is required");
    } else {
      fd.append('id',id);
      fd.append('badge',badge);
      fd.append('date',date);
      fd.append('access',access);
    }
  } else if(form == "check"){
    code = $('#code').val();
    msg = "Reference No: "+code+"\nDisclaimer:\n I have check all details for request with reference no above,\n request will be submit for verification.";
    if(confirm(msg)){
      fd.append('id',$('#code').val());
      fd.append('r_remark',$('#ref_remark').val());
      fd.append('r_status',$('#ref_status').val());
    } else {
      task = false;
    }
  } else if(form == "verify"){
    if(confirm("Confirm your verification?")){
      fd.append('id',$('#code').val());
    } else {
      task = false;
    }
  } else if(form == "it"){
    if(confirm("Approved Request?")){
      fd.append('id',$('#code').val());
    } else {
      task = false;
    }
  } else if(form == "acknowledge"){
    if(confirm("Acknowledge Request?")){
      fd.append('id',$('#code').val());
    } else {
      task = false;
    }
  } else if(form == "house"){
    if(!$('#attachment').val() && $('#attach').val() == 0){
      task = false;
      fail("Please upload ZIP,RAR,DOC,DOCX,XlS and XLSX formats");
    } else {
      if($('#attachment').val() != ''){
        if($("#attachment")[0].files[0].size > 5000705){
          fail("File size exceed 5MB");
        } else {
          switch($('#attachment').val().substring($('#attachment').val().lastIndexOf('.') + 1).toLowerCase()){
            case 'pdf': case 'doc':case 'docx': case 'xls': case 'xlsx': case 'rar': case 'zip':
              fd.append('file',$('#attachment')[0].files[0]);
            break;
            default:
              fail("Please upload PDF,DOC,DOCX,XLS and XLSX formats");
              task = false;
            break;
          }
        }
      }
      fd.append('id',$('#house_id').val());
      fd.append('house',$('#house_year').val());
      fd.append('date',$('#house_date').val());
    }
  } else if(form == "oe"){
    if($('#userlist').val() == 0){
      fail("Please select");
      task = false;
    } else {
      fd.append('user',$('#userlist').val());
    }
  } else if(form == "region"){
    desc = $('#region_desc').val();
    mail = $('#region_email').val();
    if(!desc || (!mail || !validateEmail(mail))){
      fail("Field can't be empty!");
      task = false;
    } else {
      fd.append('id',$('#region_id').val());
      fd.append('desc',desc);
      fd.append('mail',mail);
    }
  }
  if(task == true) {
    $.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
        success();
        if(form == "type" || form == "position" || form == "location" || form == "house" || form == "region" || form == "oe") {
          $("#tabs-"+form).html(data);
          $(".table"+form+"").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
          }).buttons().container().appendTo('.tableExport_wrapper .col-md-6:eq(0)');
          if(form == "house"){
            if(confirm("Send email as notification to user?")){
              sendMail($('#house_id').val());
            }
          }
        }
        if(form == "form_edit"){
          $('#table-content').html(data);
        }
        if(form == "review" || form == "atm" || form == "update" || form == "check" || form == "verify" || form == "it" || form == "form_new"){
          // console.log(data);
          location.reload();
        }
        if(form == "acknowledge"){
          code = $("#code").val();
          showModal('xl','report',code);
          $('#modal-xl').on('hidden.bs.modal', function () {
            location.reload();
          })
        }
        if(form == "badge"){
          showModal('xl','update',data);
        }
      }
    });
  } else {
    // if(form != "review"){
    //   fail("Please enter all required field");
    // }
  }
}
function sendMail(id=null){
  $.ajax({
    type: "POST",
    url: "include/function.php",
    data: {
      func: "email",
      id: id
    },
    success: function(data) {
    }
  });
}
function getAttach(){
  if($("#attachment")[0].files[0].size > 5000705){
    fail("File size exceed 5MB");
  } else {
    switch($('#attachment').val().substring($('#attachment').val().lastIndexOf('.') + 1).toLowerCase()){
      case 'jpg': case 'pdf':case 'png': case 'jpeg':
        $("#attach_file").html($("#attachment")[0].files[0].name);
      break;
      default:
        $("#attach_file").html("");
        fail("Please upload PDF,JPG,JPEG and PNG formats");
        task = false;
      break;
    }
  }
}
function getAttachDoc(){
  if($("#attachment")[0].files[0].size > 5000705){
    fail("File size exceed 5MB");
  } else {
    switch($('#attachment').val().substring($('#attachment').val().lastIndexOf('.') + 1).toLowerCase()){
      case 'xls': case 'xlsx':case 'doc': case 'docx': case 'pdf': case 'rar': case 'zip':
        $("#attach_file").html($("#attachment")[0].files[0].name);
      break;
      default:
        $("#attach_file").html("");
        fail("Please upload PDF,DOC,DOCX,XLS and XLSX formats");
        task = false;
      break;
    }
  }
}
function checkValid(){
  loc =  [];
  $.each($("input[name='checker']:unchecked"), function(){
    loc.push($(this).val());
  });
  if(loc.length == 0){
    $("#updBtn").removeAttr('disabled');
  }
}
function checkVal(){
  loc =  [];
  $.each($("input[name='checker']:unchecked"), function(){
    loc.push($(this).val());
  });
  if(loc.length == 0){
    $("#updBtn").removeAttr('disabled');
  } else {
    $("#updBtn").prop('disabled', true);
  }
}
function validateEmail(email) {
  var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
  return emailReg.test(email);
}
function deleteForm(task=null,id=null){
  fd = new FormData();
  fd.append('func',"delete");
  if(confirm("Delete this request form?")) {
    fd.append('task',task);
    fd.append('id',id);
    if(task != "oe"){
      fd.append('ref',$('#new_ref').val());
      if(task == "requests") {
        $("#table-content").html("<center><i class=\"fas fa-2x fa-sync-alt fa-spin\"></i></center>");
      }
    }
    $.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
        if(task != "oe"){
          $('#table-content').html(data);
          $('.tableExport').DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
          }).buttons().container().appendTo('.tableExport_wrapper .col-md-6:eq(0)');
        } else {
          $("#tabs-"+task).html(data);
        }
      }
    });
  }
}
function submitForm(form){
  submit = false;
  fd = new FormData();
  fd.append('func',form);
  if(form == "new") {
    ref = $("#new_ref").val();
    remark = $("#remark").val();
    newForm = $("#newSubmit").val();
    fd.append('ref',ref);
    fd.append('remark',remark);
    if(newForm == 1){
      fail("List can't be empty");
    } else {
      if(confirm("Submit this list?")){
        submit = true;
      }
    }
  } else if(form == "search") {
    $("#reportBody").html("<br><center><i class=\"fas fa-2x fa-sync fa-spin\"></i></center>")
    fd.append('reference',$("#reference").val());
    fd.append('requestBy',$("#requestBy").val());
    fd.append('date',$("#reportDate").val());
    fd.append('type',$("#reportType").val());
		fd.append('position',$("#reportPosition").val());
		fd.append('location',$("#reportLocation").val());
    submit = true;
  } else if(form == "access"){
    task =  [];
    loc =  [];
    $.each($("input[name='access']:checked"), function(){
      task.push($(this).val());
    });
    $.each($("input[name='loc']:checked"), function(){
      loc.push($(this).val());
    });
    if(task.includes("4") && loc.length < 1){
      fail("Please select location");
    //} else if(task.length < 1){
    //  fail("Please select task");
    } else {
      fd.append('user',$("#userID").val());
      fd.append('task',task);
      fd.append('location',loc);
      submit = true;
    }
  } else if(form == "clean"){
    if($("#inactive").val() != 1){
      if(confirm("Confirm submit? List will be process to inactive badge")){
        submit = true;
        fd.append('id',$("#new_ref").val());
        fd.append('remark',$("#remark").val());
      }
    } else {
      fail("Please add item to inactive list");
    }
  } else if(form == "add"){
    task =  [];
    oTable = $("#list-active").dataTable();
    $("input:checkbox", oTable.fnGetNodes()).each(function () {
      var tuisre = $(this).is(":checked");
      if (tuisre) {
        task.push($(this).val());
      }
    });
    if(task.length > 0 && confirm("Add tick list to inactive listing?")){
      submit = true;
      fd.append('id',$("#new_ref").val());
      fd.append('task',task);
      $("#active-list").html("<center><i class=\"fas fa-2x fa-sync-alt fa-spin\"></i></center>");
      $("#inactive-list").html("<center><i class=\"fas fa-2x fa-sync-alt fa-spin\"></i></center>");
    } else {
      fail("Please tick list to inactive badge");
    }
  } else if(form == "remove"){
    task =  [];
    oTable = $("#list-inactive").dataTable();
    $("input:checkbox", oTable.fnGetNodes()).each(function () {
      var tuisre = $(this).is(":checked");
      if (tuisre) {
        task.push($(this).val());
      }
    });
    if(task.length > 0 && confirm("Remove from inactive listing?")){
      submit = true;
      fd.append('id',$("#new_ref").val());
      fd.append('task',task);
      $("#active-list").html("<center><i class=\"fas fa-2x fa-sync-alt fa-spin\"></i></center>");
      $("#inactive-list").html("<center><i class=\"fas fa-2x fa-sync-alt fa-spin\"></i></center>");
    } else {
      fail("Please tick list to remove inactive list");
    }
  }
  if(submit == true) {
    $.ajax({
      url: "include/function.php",
      data: fd,
      processData: false,
      contentType: false,
      type: 'POST',
      success: function(data){
        if(form == "new" || form == "clean" || form == "access") {
          success();
          location.reload();
        } else if(form == "add" || form == "remove") {
          inactive_list($("#new_ref").val());
          active_list($("#new_ref").val());
        } else if(form == "search") {
          $("#reportBody").html(data)
          $("#searchTable").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
          }).buttons().container().appendTo('#searchTable_wrapper .col-md-6:eq(0)');
        } else if(form == "access"){
          success();
        }
      }
    });
  }
}
function active_list(id){
  $.ajax({
    type: "POST",
    url: "include/function.php",
    data: {
      func: "active_list",
      id: id
    },
    success: function(data) {
      $("#active-list").html(data);
      $('.tableExport').DataTable();
    }
  });
}
function inactive_list(id){
  $.ajax({
    type: "POST",
    url: "include/function.php",
    data: {
      func: "inactive_list",
      id: id
    },
    success: function(data) {
      $("#inactive-list").html(data);
      $('.tableExport').DataTable();
    }
  });
}
// function getVal(a){
//   alert(a);
// }
$('.data-table').DataTable({
  "paging": true,
  "lengthChange": false,
  "searching": false,
  "ordering": true,
  "info": true,
  "autoWidth": false,
  "responsive": true,
});
$('.daterange').daterangepicker({
  locale: {
    format: 'DD/MM/YYYY'
  }
});
$('.displayDate').daterangepicker({
  locale: {
    format: 'DD/MM/YYYY'
  }
});
// $('.select2bs4').select2();
function fail(msg) {
	if(!msg) {
		msg = "Please contact system admin";
	}
  toastr.error(msg);
}
function success(msg) {
	if(!msg) {
		msg = "Saved";
	}
	toastr.success(msg);
}
function checkUser() {
  name = $("#new_name").val();
  $.ajax({
  type: "POST",
   url: "include/function.php",
   data: {
     func: "type",
     name: name
   },
   success: function(data) {
    $("#sub").html(data);
    $('#new_type,#new_location').select2();
   }
 });
}
function checkBadge(){
  badge = $("#badge").val();
  $.ajax({
  type: "POST",
   url: "include/function.php",
   data: {
     func: "badge",
     id: badge
   },
   success: function(data) {
     if(data > 0){
       fail("Badge No already exist");
       $("#save").prop("disabled",true);
     } else {
       $("#save").prop("disabled",false);
     }
   }
 });
}
function withdraw(code){
  if(confirm("Withdraw application?")){
    $.ajax({
    type: "POST",
     url: "include/function.php",
     data: {
       func: "withdraw",
       id: code
     },
     success: function(data) {
       success();
       location.reload();
     }
   });
  }
}
function updStatus(id,task){
  if($("#"+task+"_"+id).is(":checked")) {
    check = 13;
  } else {
    check = 14;
  }
  $.ajax({
  type: "POST",
   url: "include/function.php",
   data: {
     func: "status",
     id: id,
     task: task,
     check: check
   },
   success: function(data) {
     success();
   }
 });
}
function getAccess(id=null){
  if(id == null) {
    id = $("#userlist").val();
  }
  //$("#user").html(data);
  $.ajax({
  type: "POST",
   url: "include/function.php",
   data: {
     func: "user",
     id: id
   },
   success: function(data) {
     $("#user").html(data);
   }
 });
}
function showService(){
  type = $("#new_type").val();
  if(type.indexOf("6") != -1){
    $("#service").show();
  } else {
    $("#service").hide();
  }
}
function checkTest(){

}
function formatSubAdmin(data) {
  if (data.loading) return data.text;
  var markup = $(
    '<table class="table table-condensed"><tr><th style="width: 30%;">Name</th><th style="width: 10%;">Badge</th><th style="width: 30%;">Location</th><th style="width: 30%;">Position</th></tr><tr><td style="width: 30%;">' + data.text + '</td><td style="width: 10%;">' + data.badge + '</td><td style="width: 30%;">' + data.location + '</td><td style="width: 40%;">'+ data.position +'</td></tr></table>'
  );
  return markup;
}
$("[data-toggle='tooltip']").tooltip();
