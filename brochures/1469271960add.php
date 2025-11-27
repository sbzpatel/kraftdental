<?php $this->load->view('includes/header'); ?>
<style>
.input-group-addon.beautiful input[type="checkbox"],
.input-group-addon.beautiful input[type="radio"] {
    display: none;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>Add New Appointments</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Appointments</a></li>
            <li class="active">Add New Appointments</li>
        </ol>
    </section>
  
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <form action="" method="post" id="commentForm">
            <div class="col-md-6">
                <div class="box">
                    <div class="box-body">
                            <div class="form-group">
                                <label for="patient_id" >Patient Name</label>
                                <select id="patient_id" name="patient_id" class="form-control" style="width: 100%;">
                                <option selected="selected" disabled>Select Patient Name</option>
                                <?php
                                foreach ($patient_list as $patient)
                                {
                                ?>
                                  <option value="<?php echo $patient['id']; ?>"><?php echo $patient['name']; ?></option>
                                <?php 
                                } 
                                ?>
                                </select>
                            </div>
                            <!-- /.form-group -->
                            <div class="form-group">
                                <label>Chief Complaint:</label>
                                <div class="input-group">
                                  <div class="input-group-addon">
                                    <i class="fa fa-asterisk"></i>
                                  </div>
                                  <textarea name="chief_complaint" class="form-control"></textarea>
                                </div>
                                <!-- /.input group -->
                          </div>
                          
                            <div class="form-group">
                                <label>Diagnosis work done:</label>
                                <div class="input-group">
                                  <div class="input-group-addon">
                                    <i class="fa fa-briefcase"></i>
                                  </div>
                                  <textarea name="diagnosis_work"  class="form-control"></textarea>
                                </div>
                                <!-- /.input group -->
                            </div>

                            <div class="form-group">
                                <label>Payment to be done:</label>
                                <div class="input-group">
                                  <div class="input-group-addon">
                                    <i class="fa fa-money"></i>
                                  </div>
                                  <input type="text"  name="payment_to_be_done" value="" class="form-control numbersOnly">
                                </div>
                                <!-- /.input group -->
                            </div>

                            <!-- Date -->
                            <div class="form-group">
                                <label>Appointment Date:</label>
                                <div class="input-group date">
                                  <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                  </div>
                                  <input type="text" class="form-control pull-right" name="appointment_date" id="datepicker">
                                </div>
                                <!-- /.input group -->
                            </div>
                          <!-- /.form group -->
                          <!-- time Picker -->
                          <div class="bootstrap-timepicker">
                            <div class="form-group">
                              <label>Appointment Start Time:</label>

                              <div class="input-group">
                                <input type="text" name="appointment_start_time" class="form-control timepicker">

                                <div class="input-group-addon">
                                  <i class="fa fa-clock-o"></i>
                                </div>
                              </div>
                              <!-- /.input group -->
                            </div>
                            <!-- /.form group -->
                          </div>

                          <!-- time Picker -->
                          <div class="bootstrap-timepicker">
                            <div class="form-group">
                              <label>Appointment End Time:</label>

                              <div class="input-group">
                                <input type="text" name="appointment_end_time" class="form-control timepicker">

                                <div class="input-group-addon">
                                  <i class="fa fa-clock-o"></i>
                                </div>
                              </div>
                              <!-- /.input group -->
                            </div>
                            <!-- /.form group -->
                          </div>

                          <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control" style="width: 100%;">
                            <option value="" selected="selected" disabled>Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Cancel">Cancel</option>
                            </select>
                         </div>
                          <!-- /.form-group -->
                            <input class="btn btn-primary" type="submit" name="action"  value="Submit">
                    </div>
                  <!-- /.box-body -->
                </div>
              <!-- /.box -->
            </div>
            <!-- /.col (left) -->
            <div class="col-md-6">
                <div class="box">
                    <div class="box-body">
                      <center><h3>Teeth Quadrants</h3></center>
                        <div class="col-md-12">
                            <div class="col-md-6">
                                <center><h4>Quadrant A</h4></center>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 1
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 2
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 3
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 4
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 5
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 6
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 7
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 8
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <center><h4>Quadrant B</h4></center>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 1
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 2
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 3
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 4
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 5
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 6
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 7
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 8
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                        </div>
                      <div class="col-md-12">
                            <div class="col-md-6">
                                <center><h4>Quadrant C</h4></center>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 1
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 2
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 3
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 4
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 5
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 6
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 7
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 8
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <center><h4>Quadrant D</h4></center>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 1
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 2
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 3
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 4
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 5
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 6
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 7
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon beautiful">
                                        <input type="checkbox"> 8
                                    </span>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </form>
            <!-- /.col (right) -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
 
 
 <?php $this->load->view('includes/footer'); ?>
 
  <!-- jQuery 2.2.3 -->
<script src="<?php echo site_url("assets/plugins/jQuery/jquery-2.2.3.min.js")?>"></script>
<!-- Bootstrap 3.3.6 -->
<script src="<?php echo site_url("assets/bootstrap/js/bootstrap.min.js")?>"></script>
<!-- jquery validation -->
<script src="<?php echo site_url("assets/plugins/jQuery/jquery.validate.min.js")?>"></script>
<!-- Select2 -->
<script src="<?php echo site_url("assets/plugins/select2/select2.full.min.js")?>"></script>
<!-- InputMask -->
<script src="<?php echo site_url("assets/plugins/input-mask/jquery.inputmask.js")?>"></script>
<script src="<?php echo site_url("assets/plugins/input-mask/jquery.inputmask.date.extensions.js")?>"></script>
<script src="<?php echo site_url("assets/plugins/input-mask/jquery.inputmask.extensions.js")?>"></script>
<!-- date-range-picker -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.11.2/moment.min.js"></script>
<script src="<?php echo site_url("assets/plugins/daterangepicker/daterangepicker.js")?>"></script>
<!-- bootstrap datepicker -->
<script src="<?php echo site_url("assets/plugins/datepicker/bootstrap-datepicker.js")?>"></script>
<!-- bootstrap color picker -->
<script src="<?php echo site_url("assets/plugins/colorpicker/bootstrap-colorpicker.min.js")?>"></script>
<!-- bootstrap time picker -->
<script src="<?php echo site_url("assets/plugins/timepicker/bootstrap-timepicker.min.js")?>"></script>
<!-- SlimScroll 1.3.0 -->
<script src="<?php echo site_url("assets/plugins/slimScroll/jquery.slimscroll.min.js")?>"></script>
<!-- iCheck 1.0.1 -->
<script src="<?php echo site_url("assets/plugins/iCheck/icheck.min.js")?>"></script>
<!-- FastClick -->
<script src="<?php echo site_url("assets/plugins/fastclick/fastclick.js")?>"></script>
<!-- AdminLTE App -->
<script src="<?php echo site_url("assets/dist/js/app.min.js")?>"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo site_url("assets/dist/js/demo.js")?>"></script>

<script>
$().ready(function() {
    $("#commentForm").validate({
        errorElement: 'div',
        rules: {
            patient_id: {
                required: true,
            },
            chief_complaint: {
                required: true,
            },
            payment_to_be_done: {
                number: true,
            },
            appointment_date: {
                required: true,
            },
            appointment_start_time: {
                required: true,
            },
            appointment_end_time: {
                required: true,
            },
            status: {
                required: true,
            },
        },
        messages: {
            patient_id: {
                required: "Please Select Patient",
            },
            chief_complaint: {
                required: "Please Enter Chief Complaint",
            },
            payment_to_be_done: {
                required: "Please Enter Valid Amount",
            },
            appointment_date: {
                required: "Please Enter Appointment Date",
            },
            appointment_start_time: {
                required: "Please Enter Appointment Start Time",
            },
            appointment_end_time: {
                required: "Please Enter Appointment End Time",
            },
            status: {
                required: "Please Enter Appointment Status",
            },
        },
        errorPlacement: function(error, element) {
            if (element.attr("name") == "patient_id" || element.attr("name") == "status") {
                error.insertAfter(element);
            } else {
                error.insertAfter(element.parent());
            }
        },
    });
});
</script>
<script>
  $(function () {
	  

    //Initialize Select2 Elements
    $(".select2").select2();

    //Datemask dd/mm/yyyy
    $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    //Datemask2 mm/dd/yyyy
    $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});
    //Money Euro
    $("[data-mask]").inputmask();

    //Date range picker
    $('#reservation').daterangepicker();
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A'});
    //Date range as a button
    $('#daterange-btn').daterangepicker(
        {
          ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
          },
          startDate: moment().subtract(29, 'days'),
          endDate: moment()
        },
        function (start, end) {
          $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
    );

    //Date picker
    $('#datepicker').datepicker({
      autoclose: true,
	  format: "yyyy-mm-dd",
    });

    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
      checkboxClass: 'icheckbox_minimal-blue',
      radioClass: 'iradio_minimal-blue'
    });
    //Red color scheme for iCheck
    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
      checkboxClass: 'icheckbox_minimal-red',
      radioClass: 'iradio_minimal-red'
    });
    //Flat red color scheme for iCheck
    $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
      checkboxClass: 'icheckbox_flat-green',
      radioClass: 'iradio_flat-green'
    });

    //Colorpicker
    $(".my-colorpicker1").colorpicker();
    //color picker with addon
    $(".my-colorpicker2").colorpicker();

    //Timepicker
    $(".timepicker").timepicker({
      showInputs: false,
	  showMeridian: false,
    });
  });
</script>
<script>
$(function () {
    $('.input-group-addon.beautiful').each(function () {
        
        var $widget = $(this),
            $input = $widget.find('input'),
            type = $input.attr('type');
            settings = {
                checkbox: {
                    on: { icon: 'fa fa-check-circle-o' },
                    off: { icon: 'fa fa-circle-o' }
                },
                radio: {
                    on: { icon: 'fa fa-dot-circle-o' },
                    off: { icon: 'fa fa-circle-o' }
                }
            };
            
        $widget.prepend('<span class="' + settings[type].off.icon + '"></span>');
            
        $widget.on('click', function () {
            $input.prop('checked', !$input.is(':checked'));
            updateDisplay();
        });
            
        function updateDisplay() {
            var isChecked = $input.is(':checked') ? 'on' : 'off';
                
            $widget.find('.fa').attr('class', settings[type][isChecked].icon);
                
            //Just for desplay
            isChecked = $input.is(':checked') ? 'checked' : 'not Checked';
            //$widget.closest('.input-group').find('input[type="text"]').val('Input is currently ' + isChecked)
        }
        
        updateDisplay();
    });
});
</script>