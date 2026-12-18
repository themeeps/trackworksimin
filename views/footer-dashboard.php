<?php
if (!defined('website')) {include("index.php");die();}
?>

<footer class="main-footer">
<strong>Copyright &copy; 2021 <a href="#">IT PGK</a>.</strong> All rights
reserved.
</footer>

<script src="<?php echo $BaseUrl;?>/themes/js/jquery.min.js"></script>
<script type='text/javascript' src="<?php echo $BaseUrl;?>/themes/js/jquery.mask.min.js"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/raphael/raphael.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/morris.js/morris.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/jquery-knob/dist/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/moment/min/moment.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="<?php echo $BaseUrl;?>/themes/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo $BaseUrl;?>/themes/dist/js/adminlte.min.js"></script>
<!-- DataTables -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<!-- Select2 -->
<script src="<?php echo $BaseUrl; ?>/themes/bower_components/select2/dist/js/select2.full.min.js"></script>

<!-- FLOT CHARTS -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/Flot/jquery.flot.js"></script>
<!-- FLOT RESIZE PLUGIN - allows the chart to redraw when the window is resized -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/Flot/jquery.flot.resize.js"></script>
<!-- FLOT PIE PLUGIN - also used to draw donut charts -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/Flot/jquery.flot.pie.js"></script>
<!-- FLOT CATEGORIES PLUGIN - Used to draw bar charts -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/Flot/jquery.flot.categories.js"></script>

<script>
	$(function () {
		$('#example1').DataTable()
		$('#example2').DataTable({
		  'paging'      : true,
		  'lengthChange': false,
		  'searching'   : false,
		  'ordering'    : false,
		  'info'        : false,
		  'autoWidth'   : true
		})
		$('#example3').DataTable({
		  'paging'      : true,
		  'lengthChange': true,
		  'searching'   : true,
		  'ordering'    : false,
		  'info'        : false,
		  'autoWidth'   : true
		})
	})
</script>
<script>
	$(function () {
		$('#datepicker').datepicker({
			autoclose: true,
			format: 'yyyy-mm-dd'
		})
	})
</script>
<script>
    $(".datepickeradd").datepicker({
        format: 'dd/mm/yyyy'
    }).on('change', function (ev) {
        $(this).datepicker('hide');
    });

    $(function () {
        var now = new Date();
        $(".datepickeradd").datepicker();
        $(".datepickeradd").datepicker("setDate", now);
    });
</script>

<script>
    $(".datepickeraddEdit").datepicker({
        format: 'dd/mm/yyyy'
    }).on('change', function (ev) {
        $(this).datepicker('hide');
    });
</script>

<script>
	$(function () {
		$('#datepicker2').datepicker({
			autoclose: true
		})
	})
</script>

<script>
    $(function () {
        //Initialize Select2 Elements
        $('.select2').select2();
    });
</script>

</body>
</html>
