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
    /*
     * BAR CHART 1
     * ---------
     */
    var bar_data = {
      data : [
	  <?php
	  if(!empty($_POST["thn"]))
	  {
		$thnTampil = pg_escape_string($con,$_POST["thn"]);
	  }
	  else
	  {
		$thnTampil=date("Y");
	  }
	  
	  //JANUARI
	  $qjan=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-01-01' AND tgl_so <= '$thnTampil-01-31'
	  ;");
	  $jan=pg_fetch_array($qjan);
	  
	  //FEBRUARI
	  $qfeb=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-02-01' AND tgl_so <= '$thnTampil-02-31'
	  ;");
	  $feb=pg_fetch_array($qfeb);
	  
	  //MARET
	  $qmaret=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-03-01' AND tgl_so <= '$thnTampil-03-31'
	  ;");
	  $maret=pg_fetch_array($qmaret);
	  
	  //APRIL
	  $qapril=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-04-01' AND tgl_so <= '$thnTampil-04-31'
	  ;");
	  $april=pg_fetch_array($qapril);
	  
	  //MEI
	  $qmei=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-05-01' AND tgl_so <= '$thnTampil-05-31'
	  ;");
	  $mei=pg_fetch_array($qmei);
	  
	  //JUNI
	  $qjuni=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-06-01' AND tgl_so <= '$thnTampil-06-31'
	  ;");
	  $juni=pg_fetch_array($qjuni);
	  
	  //JULI
	  $qjuli=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-07-01' AND tgl_so <= '$thnTampil-07-31'
	  ;");
	  $juli=pg_fetch_array($qjuli);
	  
	  //AGUSTUS
	  $qagustus=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-08-01' AND tgl_so <= '$thnTampil-08-31'
	  ;");
	  $agustus=pg_fetch_array($qagustus);
	  
	  //SEPTEMBER
	  $qseptember=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-09-01' AND tgl_so <= '$thnTampil-09-31'
	  ;");
	  $september=pg_fetch_array($qseptember);
	  
	  //OKTOBER
	  $qokto=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-10-01' AND tgl_so <= '$thnTampil-10-31'
	  ;");
	  $okto=pg_fetch_array($qokto);
	  
	  //NOVEMBER
	  $qnov=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-11-01' AND tgl_so <= '$thnTampil-11-31'
	  ;");
	  $nov=pg_fetch_array($qnov);
	  
	  //DESEMBER
	  $qdes=pg_query($con,"SELECT count(id_so) as jum FROM tbl_so 
	  WHERE tgl_so >= '$thnTampil-12-01' AND tgl_so <= '$thnTampil-12-31'
	  ;");
	  $des=pg_fetch_array($qdes);
	  
	  echo "['Januari', $jan[jum]],['Februari', $feb[jum]],['Maret', $maret[jum]],['April', $april[jum]],['Mei', $mei[jum]],['Juni', $juni[jum]],['Juli', $juli[jum]],";
	  echo "['Agustus', $agustus[jum]],['September', $september[jum]],
	  ['Oktober', $okto[jum]],['Nopember', $nov[jum]],['Desember', $des[jum]]";
	  ?>
	  ],
      color: '#3c8dbc'
    }
    $.plot('#bar-chart', [bar_data], {
      grid  : {
        borderWidth: 1,
        borderColor: '#f3f3f3',
        tickColor  : '#f3f3f3'
      },
      series: {
        bars: {
          show    : true,
          barWidth: 0.5,
          align   : 'center'
        }
      },
      xaxis : {
        mode      : 'categories',
        tickLength: 0
      }
    })
    /* END BAR CHART */	
  })

  /*
   * Custom Label formatter
   * ----------------------
   */
  function labelFormatter(label, series) {
    return '<div style="font-size:13px; text-align:center; padding:2px; color: #fff; font-weight: 600;">'
      + label
      + '<br>'
      + Math.round(series.percent) + '%</div>'
  }
</script>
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