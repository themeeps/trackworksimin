<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Master Realisasi Admin<small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Master Realisasi Admin</a></li>
            <li class="active">Daftar</li>
        </ol>
    </section>

    <section class="content">
        <!-- COLOR PALETTE -->
        <div class="box box-secondary color-palette-box">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-tag"></i> List Admin</h3>
            </div>

            <div class="box-body" style="background: #ddd;">
                <div class="row">

                    <?php
                    $tampil = $database->listAdmin($con);

                    $arr_theme = array(
                        'bg-aqua-active',
                        'bg-green-active',
                        'bg-yellow-active',
                        'bg-red-active',
                        'bg-purple-active',
                        'bg-navy-active'
                    );

                    $no = 0;

                    foreach ($tampil as $row) {

                        // Custom warna khusus username martina
                        if ($row['username'] == 'martina') {
                            $header = '<div class="widget-user-header" style="background:#f1607a;color:#fff;">';
                        } else if ($row['username'] == 'ciecie')  {
                            $header = '<div class="widget-user-header" style="background:#30D5C8;color:#fff;">';
                        } else if ($row['username'] == 'mayvitia')  {
                            $header = '<div class="widget-user-header" style="background:#f4a4f4;color:#fff;">';
                        } else {
                            $header = '<div class="widget-user-header '.$arr_theme[$no].'">';
                        }

                        echo '
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 col-12"
                            data-aos="fade-right"
                            data-aos-delay="50"
                            data-aos-duration="1000"
                            data-aos-easing="ease-in-out"
                            data-aos-once="true"
                            data-aos-anchor-placement="top-center">

                            <div class="box box-widget widget-user">

                                '.$header.'

                                    <h3 class="widget-user-username">'.$row['fullname'].'</h3>
                                    <h5 class="widget-user-desc">Admin Marketing</h5>

                                </div>';
                            
                            if ($row['username'] == 'mayvitia')  {
                                echo '<div class="widget-user-image">
                                    <img class="img-circle" src="'.$BaseUrl.'/themes/img/jimin.jpeg" alt="User Avatar">
                                </div>';
                            } else if ($row['username'] == 'martina')  {
                                echo '<div class="widget-user-image">
                                    <img class="img-circle" src="'.$BaseUrl.'/themes/img/twitty.jpg" alt="User Avatar">
                                </div>';
                            } else if ($row['username'] == 'ciecie')  {
                                echo '<div class="widget-user-image">
                                    <img class="img-circle" src="'.$BaseUrl.'/themes/img/mickey.png" alt="User Avatar">
                                </div>';
                            } else if ($row['username'] == 'fio')  {
                                echo '<div class="widget-user-image">
                                    <img class="img-circle" src="'.$BaseUrl.'/themes/img/tata2.png" alt="User Avatar">
                                </div>';
                            } else if ($row['username'] == 'putri')  {
                                echo '<div class="widget-user-image">
                                    <img class="img-circle" src="'.$BaseUrl.'/themes/img/putri3.png" alt="User Avatar">
                                </div>';
                            } else {
                                echo '<div class="widget-user-image">
                                    <img class="img-circle" src="'.$BaseUrl.'/themes/img/doraemon.png" alt="User Avatar">
                                </div>';
                            }
                                echo '<div class="box-footer">
                                    <div class="row">

                                        <div class="col-sm-3 border-right">
                                            <div class="description-block">
                                                <h5 class="description-header">'.$row['gudang'].'</h5>
                                                <span class="description-text">GUDANG</span>
                                            </div>
                                        </div>

                                        <div class="col-sm-3 border-right">
                                            <div class="description-block">
                                                <h5 class="description-header">'.$row['blk'].'</h5>
                                                <span class="description-text">BLK</span>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="description-block">
                                                <a href="master-realisasi-admin&po='.$row['username'].'&token='.$token.'.php">
                                                    <button class="btn btn-primary">
                                                        Lihat Data
                                                    </button>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                        ';

                        $no++;

                        // Reset array theme jika lebih dari jumlah array
                        if ($no >= count($arr_theme)) {
                            $no = 0;
                        }
                    }
                    ?>

                </div>
            </div>
        </div>

        <br>

        <div class="callout callout-info">
            <p>Data diurutkan berdasarkan abjad Username.</p>
        </div>

    </section>
</div>