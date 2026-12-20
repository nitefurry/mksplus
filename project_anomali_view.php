        <div class="wrapper wrapper-content">
            
            <?php include 'application/views/project/project_quicknav_view.php';?>
            
            <?php include 'application/views/project/project_submenu_view.php';?>
            
            <!----------------------------------------------------------------------------------------------------------------------------------->

            <div class="row">
                <div class="col-lg-4">
                    <div class="ibox">
                        <div class="ibox-content">
                            <h5>Pemodal</h5>
                            <h2 class="no-margins">886.200</h2>
                            <div class="stat-percent font-bold text-navy">0 </div>
                            <small>Total Project</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="ibox">
                        <div class="ibox-content">
                            <h5>Inhouse</h5>
                            <h2 class="no-margins">886.200</h2>
                            <div class="stat-percent font-bold text-navy">5 </div>
                            <small>Total Project</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="ibox">
                        <div class="ibox-content">
                            <h5>Subkon</h5>
                            <h2 class="no-margins">1.738.200</h2>
                            <div class="stat-percent font-bold text-navy">15 </div>
                            <small>Total Project</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="ibox">
                        <div class="ibox-title">
                            <h3>Project Anomali Data</h3>
                            <div class="ibox-tools">
                                <a class="collapse-link">
                                    <i class="fa fa-chevron-up"></i>
                                </a>
                            </div>
                        </div>
                        <div class="ibox-content">
                            <div class="table-responsive">
                                <?php if ($project_anomali->num_rows() > 0) { ?>
                                <table class="table table-striped table-bordered table-hover dataTables-example"">
                                    <thead>
                                        <tr>
                                            <th>Skala</th>
                                            <th>No. SO</th>
                                            <th>Project</th>
                                            <th>Pekerjaan</th>
                                            <th>Area</th>
                                            <th>Pemodal</th>
                                            <th>Milestone</th>
                                            <th>Status</th>
                                            <th>Pesanan Penjualan</th>
                                            <th>Pesanan Pembelian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($project_anomali->result() as $row) { ?>
                                        <tr>
                                            <td><?php if ($row->Skala != '') { echo anchor('project/detail/'.$row->kode_so, $row->Skala); } ?></td>
                                            <td><?php echo anchor('project/detail/'.$row->kode_so, $row->No_Proyek); ?></td>
                                            <td><small><?php echo anchor('project/detail/'.$row->kode_so, $row->Nama_Proyek); ?></small></td>
                                            <td><?php if ($row->Jenis_Pekerjaan != '') { echo anchor('project/detail/'.$row->kode_so, $row->Jenis_Pekerjaan); } ?></td>
                                            <td><?php echo anchor('project/detail/'.$row->kode_so, $row->Area); ?></td>
                                            <td><?php if ($row->pemodal != '') { echo anchor('project/detail/'.$row->kode_so, $row->pemodal); } ?> - <?php if ($row->ket_pemodal != '') { echo anchor('project/detail/'.$row->kode_so, $row->ket_pemodal); } ?></td>
                                            <td><?php if ($row->Milestone != '') { echo anchor('project/detail/'.$row->kode_so, $row->Milestone); } ?></td>
                                            <td><?php if ($row->status != '') { echo anchor('project/detail/'.$row->kode_so, $row->status); } ?></td>
                                            <td><?php if ($row->status_pesjul != '') { echo anchor('project/detail/'.$row->kode_so, $row->status_pesjul); } ?></td>
                                            <td><?php if ($row->status_pesbel != '') { echo anchor('project/detail/'.$row->kode_so, $row->status_pesbel); } ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <?php } else { ?>
                                    <div class="alert alert-danger text-center">
                                        <strong>Data tidak ditemukan!</strong>
                                    </div>
                                <?php } ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>