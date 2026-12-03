<?php
if (!defined('website')) {include("index.php");die();}
?>

<footer class="main-footer">
<strong>Copyright &copy; 2023 - <?php echo date('Y'); ?> <a href="http://app.pgk/">IT PGK</a>.</strong> All rights
reserved.
</footer>

<script src="<?php echo $BaseUrl;?>/themes/js/jquery.min.js"></script>
<script type='text/javascript' src="<?php echo $BaseUrl;?>/themes/js/jquery.mask.min.js"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/bootstrap/popper.min.js"></script>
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
<script src="<?php echo $BaseUrl;?>/themes/plugins/iCheck/icheck.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo $BaseUrl;?>/themes/dist/js/adminlte.min.js"></script>
<!-- DataTables -->
<script src="<?php echo $BaseUrl;?>/themes/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo $BaseUrl;?>/themes/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<!-- Select2 -->
<script src="<?php echo $BaseUrl; ?>/themes/bower_components/select2/dist/js/select2.full.min.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
      AOS.init({
        once: true, // animasi hanya dijalankan sekali
        duration: 1000, // durasi animasi (opsional)
        delay: 0 // tanpa delay
      });
    
      // Paksa tampil semua animasi (tanpa scroll)
      document.addEventListener('DOMContentLoaded', function () {
        const elements = document.querySelectorAll('[data-aos]');
        elements.forEach(el => {
          el.classList.add('aos-animate');
        });
      });
</script>
<script src="<?php echo $BaseUrl;?>/themes/jquery.maskMoney.min.js"></script>

<script type="text/javascript">
	$(document).ready(function() {
	   $("#moneyInput, #money_input, .currency_input, .money").maskMoney({ thousands:'.', decimal:',', affixesStay: false, precision: 0});
	});
</script>

<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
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
		$('#example4').DataTable({
		  'paging'      : true,
		  'lengthChange': true,
		  'searching'   : true,
		  'ordering'    : false,
		  'info'        : false,
		  'autoWidth'   : true,
		  'pageLength'  : 20,
		})
	})
</script>

<script>
    $(".datepickerthn").datepicker( {
        format: "yyyy",
        viewMode: "years", 
        minViewMode: "years",
        orientation: 'bottom'
    }).on('change', function (ev) {
        $(this).datepicker('hide');
    });

    $(function () {
        var now = new Date();
        $(".datepickerthn").datepicker();
        $(".datepickerthn").datepicker("setDate", now);
    });
</script>

<script>
    $(".datepickerbln").datepicker( {
        format: "M",
        viewMode: "months", 
        minViewMode: "months",
        orientation: 'bottom'
    }).on('change', function (ev) {
        $(this).datepicker('hide');
    });

    $(function () {
        var now = new Date();
        $(".datepickerbln").datepicker();
        $(".datepickerbln").datepicker("setDate", now);
    });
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
        format: 'dd/mm/yyyy',
        orientation: 'bottom'
    }).on('change', function (ev) {
        $(this).datepicker('hide');
    });
</script>

<script>
    $(".datepickeradd2").datepicker({
        format: 'dd/mm/yyyy'
    }).on('change', function (ev) {
        $(this).datepicker('hide');
    });

    $(function () {
        var now = new Date();
        $(".datepickeradd2").datepicker();
        $(".datepickeradd2").datepicker("setDate", now);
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

<script>
    var tooltip = document.querySelector('.tooltips')

    tooltip.addEventListener('click', function() {
    if (this.classList.contains('active')) {
        this.classList.remove('active');
    } else {
        this.classList.add('active');
    }
    
    });
</script>

<script>
    //Red color scheme for iCheck
    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
      checkboxClass: 'icheckbox_minimal-red',
      radioClass   : 'iradio_minimal-red'
    });
</script>

<?php 
    for($i = 1; $i <= 12; $i++) {
        echo '
            <script>
            function previewImage'.$i.'() {
                document.getElementById("image-preview'.$i.'").style.display = "block";
                var oFReader = new FileReader();
                oFReader.readAsDataURL(document.getElementById("image-source'.$i.'").files[0]);

                oFReader.onload = function(oFREvent) {
                document.getElementById("image-preview'.$i.'").src = oFREvent.target.result;
                };
            };
        </script>
        ';
    }
?>

</body>
</html>