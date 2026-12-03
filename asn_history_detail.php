<?php
if (!defined('website')) {include("index.php");die();}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id > 0) {
    $query = "SELECT * FROM tbl_asn_log WHERE id = $id";
    $result = mysqli_query($con, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-info-circle"></i> Detail Pengiriman ASN</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered table-striped">
                                    <tr>
                                        <th width="35%">No Surat Jalan</th>
                                        <td><strong><?php echo htmlspecialchars($row['no_sj']); ?></strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nama User</th>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['fullname']); ?></strong><br>
                                            <small class="text-muted"><i class="fa fa-user"></i> <?php echo htmlspecialchars($row['username']); ?></small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Role</th>
                                        <td>
                                            <span class="label label-primary"><?php echo htmlspecialchars($row['role']); ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Waktu Kirim</th>
                                        <td>
                                            <i class="fa fa-clock-o"></i> 
                                            <?php echo date('d/m/Y H:i:s', strtotime($row['waktu_kirim'])); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Kirim</th>
                                        <td>
                                            <i class="fa fa-calendar"></i> 
                                            <?php echo date('d/m/Y', strtotime($row['tanggal_kirim'])); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <?php if ($row['status'] == 'success'): ?>
                                                <span class="label label-success" style="font-size:14px; padding:5px 15px;">
                                                    <i class="fa fa-check-circle"></i> BERHASIL
                                                </span>
                                            <?php else: ?>
                                                <span class="label label-danger" style="font-size:14px; padding:5px 15px;">
                                                    <i class="fa fa-times-circle"></i> GAGAL
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <?php if (!empty($row['warnings']) && $row['warnings'] != '[]' && $row['warnings'] != '""'): ?>
                                    <div class="alert alert-warning">
                                        <h4><i class="icon fa fa-warning"></i> Warnings!</h4>
                                        <ul style="margin-bottom:0;">
                                            <?php 
                                                $warnings = json_decode($row['warnings'], true);
                                                if (is_array($warnings) && !empty($warnings)) {
                                                    foreach ($warnings as $warning) {
                                                        echo '<li><i class="fa fa-circle" style="font-size:8px; color:#856404;"></i> ' . htmlspecialchars($warning) . '</li>';
                                                    }
                                                } else {
                                                    echo '<li><i class="fa fa-circle" style="font-size:8px; color:#856404;"></i> ' . htmlspecialchars($row['warnings']) . '</li>';
                                                }
                                            ?>
                                        </ul>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="icon fa fa-info-circle"></i> Tidak ada warnings untuk pengiriman ini.
                                    </div>
                                <?php endif; ?>
                                
                                <div class="alert alert-info">
                                    <i class="icon fa fa-info-circle"></i> 
                                    <strong>User ID:</strong> <?php echo $row['user_id']; ?>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Tabs untuk Data dan Response -->
                        <div class="nav-tabs-custom">
                            <ul class="nav nav-tabs">
                                <li class="active">
                                    <a href="#tab_data" data-toggle="tab">
                                        <i class="fa fa-database"></i> Data Dikirim
                                    </a>
                                </li>
                                <li>
                                    <a href="#tab_response" data-toggle="tab">
                                        <i class="fa fa-reply"></i> Response API
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <!-- Tab Data -->
                                <div class="tab-pane active" id="tab_data">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="box box-solid">
                                                <div class="box-header with-border">
                                                    <h4 class="box-title">
                                                        <i class="fa fa-file-text-o"></i> Data yang dikirim ke ASN
                                                    </h4>
                                                    <div class="box-tools pull-right">
                                                        <button class="btn btn-sm btn-default" onclick="copyContent('data_content')">
                                                            <i class="fa fa-copy"></i> Copy
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="box-body">
                                                    <?php if (!empty($row['response_data']) && $row['response_data'] != 'null'): ?>
                                                        <div id="data_content" class="pre-wrap-custom" style="background:#f5f5f5; padding:15px; border-radius:4px; border:1px solid #ddd; max-height:400px; overflow-y:auto; font-family:monospace; font-size:12px; white-space:pre-wrap; word-wrap:break-word;">
                                                            <?php 
                                                                $data = json_decode($row['response_data'], true);
                                                                if ($data && is_array($data)) {
                                                                    echo htmlspecialchars(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                                                                } else {
                                                                    echo htmlspecialchars($row['response_data']);
                                                                }
                                                            ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="alert alert-info">
                                                            <i class="fa fa-info-circle"></i> Tidak ada data yang dikirim.
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab Response -->
                                <div class="tab-pane" id="tab_response">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="box box-solid">
                                                <div class="box-header with-border">
                                                    <h4 class="box-title">
                                                        <i class="fa fa-reply-all"></i> Response dari API
                                                    </h4>
                                                    <div class="box-tools pull-right">
                                                        <button class="btn btn-sm btn-default" onclick="copyContent('response_content')">
                                                            <i class="fa fa-copy"></i> Copy
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="box-body">
                                                    <?php if (!empty($row['api_response']) && $row['api_response'] != 'null'): ?>
                                                        <div id="response_content" class="pre-wrap-custom" style="background:#f5f5f5; padding:15px; border-radius:4px; border:1px solid #ddd; max-height:400px; overflow-y:auto; font-family:monospace; font-size:12px; white-space:pre-wrap; word-wrap:break-word;">
                                                            <?php 
                                                                $data = json_decode($row['api_response'], true);
                                                                if ($data && is_array($data)) {
                                                                    echo htmlspecialchars(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                                                                } else {
                                                                    echo htmlspecialchars($row['api_response']);
                                                                }
                                                            ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="alert alert-info">
                                                            <i class="fa fa-info-circle"></i> Tidak ada response dari API.
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        function copyContent(elementId) {
            var content = document.getElementById(elementId).innerText;
            var textarea = document.createElement('textarea');
            textarea.value = content;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            
            // Show notification
            var btn = event.target;
            var originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-check"></i> Copied!';
            setTimeout(function() {
                btn.innerHTML = originalText;
            }, 2000);
        }
        </script>

        <style>
            .pre-wrap-custom {
                background: #f5f5f5;
                padding: 15px;
                border-radius: 4px;
                border: 1px solid #ddd;
                max-height: 400px;
                overflow-y: auto;
                font-family: monospace;
                font-size: 12px;
                white-space: pre-wrap;
                word-wrap: break-word;
            }
            .pre-wrap-custom::-webkit-scrollbar {
                width: 8px;
            }
            .pre-wrap-custom::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 4px;
            }
            .pre-wrap-custom::-webkit-scrollbar-thumb {
                background: #888;
                border-radius: 4px;
            }
            .pre-wrap-custom::-webkit-scrollbar-thumb:hover {
                background: #555;
            }
            .label-success {
                background: #28a745;
                padding: 5px 15px;
                border-radius: 4px;
                color: white;
                font-size: 14px;
                font-weight: bold;
            }
            .label-danger {
                background: #dc3545;
                padding: 5px 15px;
                border-radius: 4px;
                color: white;
                font-size: 14px;
                font-weight: bold;
            }
            .label-primary {
                background: #007bff;
                padding: 5px 15px;
                border-radius: 4px;
                color: white;
                font-size: 12px;
            }
            .alert-warning ul {
                padding-left: 20px;
            }
            .alert-warning ul li {
                list-style: none;
                padding: 2px 0;
            }
            .box-header .box-title {
                line-height: 30px;
            }
        </style>
        <?php
    } else {
        echo '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Data tidak ditemukan</div>';
    }
} else {
    echo '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ID tidak valid</div>';
}
?>