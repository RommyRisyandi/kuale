      <section class="content">
        <div class="container-fluid">
           <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                LAPORAN PENJUALAN
                            </h2>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-exportable">
                                    <thead>
                                        <th>No.</th>
                                        <th>Nama Menu</th>
                                        <th>Harga Satuan</th>
                                        <th>Total Porsi (terjual)</th>
                                        <th>Total Omset</th>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                        <th>No.</th>
                                        <th>Nama Menu</th>
                                        <th>Harga Satuan</th>
                                        <th>Total Porsi (terjual)</th>
                                        <th>Total Omset</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                      <?php  
                                      $total = 0;
                                      $gt = 0;
                                      $no=1; foreach ($data as $row => $r) {
                                        $total += ($r->harga * $r->jml_porsi);
                                        $gt += $total;
                                      ?>
                                        <tr>
                                            <td><?php echo $no++;?></td>
                                            <td><?php echo $r->nama_menu; ?></td>
                                            <td>Rp. <?php echo number_format($r->harga,'0',',','.'); ?></td>
                                            <td><?php echo $r->jml_porsi; ?></td>
                                            <td>Rp. <?php echo number_format($total,'0',',','.'); ?></td>
                                        </tr>
                                      <?php } ?>
                                      </tbody>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td> Grand Total Omset : Rp. <?php echo number_format($gt,'0',',','.'); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Exportable Table -->
        </div>
    </div>
      </section>