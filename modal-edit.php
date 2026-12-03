<!-- Modal Realisasi -->
<div class="modal fade" id="tambah-realisasi">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
  			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
      			<span aria-hidden="true">&times;</span></button>
    			<h4 class="modal-title"><i class="fa fa-edit"></i> Tambah Realisasi</h4>
  			</div>
			<div class="modal-body">
                <form action="" method="POST">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="widget col-md-6">
                            <table style="font-family: inherit;">
                                <tr>
                                    <td width="20%" style="font-weight:bold">Nomor SJ</td> 
                                    <td>:</td>
                                    <td width="80%"><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="no_cont"></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Ekspedisi</td> 
                                    <td>:</td>
                                    <td width="80%"><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="no_cont"></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Exp</td> 
                                    <td>:</td>
                                    <td width="80%"><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="no_cont"></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Eco</td> 
                                    <td>:</td>
                                    <td><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="shading"></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">No DO</td> 
                                    <td>:</td>
                                    <td><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="timbangan"></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">No PO</td> 
                                    <td>:</td>
                                    <td><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="kondisi"></td>
                                </tr>
                            </table>
                        </div>

                        <div class="widget col-md-6">
                            <table style="font-family: inherit;">
                                <tr>
                                    <td width="20%" style="font-weight:bold">No. Cont</td> 
                                    <td>:</td>
                                    <td width="80%"><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="no_cont"></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Ket 1</td> 
                                    <td>:</td>
                                    <td><textarea name="ket_1" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black"></textarea></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Ket 2</td> 
                                    <td>:</td>
                                    <td><textarea name="ket_2" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black"></textarea></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Shading</td> 
                                    <td>:</td>
                                    <td><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="shading"></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Subplant</td> 
                                    <td>:</td>
                                    <td>
                                        <select class="form-control" name="subplant" style="width:100%;padding:5px;margin: 5px;color:black">

                                            <option value=""> -- Pilih Subplant -- </option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Timbangan</td> 
                                    <td>:</td>
                                    <td><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="timbangan"></td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold">Kondisi</td> 
                                    <td>:</td>
                                    <td><input type="text" class="form-control" style="width:100%;padding:5px;margin: 5px;color:black" name="kondisi"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="span12">
                        <div class="modal-footer">
                            <button type="submit" name="simpan-modal" class="btn btn-primary"><i class="fa fa-save"></i> SIMPAN</button>
                            <button type="button" class="btn btn-default waves-effect" data-dismiss="modal"><i class="fa fa-window-close"></i> CLOSE</button>
                        </div>
                    </div>
                </form>
  			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<!-- /.modal -->

