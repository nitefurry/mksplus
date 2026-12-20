        <div class="wrapper wrapper-content">
            
            <?php include 'application/views/project/project_quicknav_view.php';?>
            
            <?php include 'application/views/project/project_submenu_view.php';?>
            
                <!----------------------------------------------------------------------------------------------------------------------------------->

            <div class="row">
                <?php if ($countprojects_closed_thismonth->num_rows() > 0) { ?>
                <?php foreach ($countprojects_closed_thismonth->result() as $row) { ?>
                <div class="col-lg-3">
                    <div class="ibox">
                        <div class="ibox-content">
                            <h5><?php if ($row->Area != '') { echo $row->Area; } ?></h5>
                            <h2 class="no-margins"><?php if ($row->PHS != '') { echo 'Rp ' . number_format($row->PHS, 0, ',', '.'); } ?></h2>
                            <div class="stat-percent font-bold text-navy"><?php if ($row->SO != '') { echo $row->SO; } ?> </div>
                            <small>Total Project</small>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <?php } else { ?>
                    <div class="alert alert-danger text-center">
                        <strong>Data tidak ditemukan!</strong>
                    </div>
                <?php } ?>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="ibox">
                        <div class="ibox-title">
                            <h3>Closed This Month</h3>
                            <div class="ibox-tools">
                                <a class="collapse-link">
                                    <i class="fa fa-chevron-up"></i>
                                </a>
                            </div>
                        </div>
                        <div class="ibox-content">
                            <div class="table-responsive">
                                <?php if ($getprojects_closed_thismonth->num_rows() > 0) { ?>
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
                                            <th>DPP</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($getprojects_closed_thismonth->result() as $row) { ?>
                                        <tr>
                                            <td><?php if ($row->Skala != '') { echo anchor('project/detail/'.$row->kode_so, $row->Skala); } ?></td>
                                            <td><?php echo anchor('project/detail/'.$row->kode_so, $row->No_Proyek); ?></td>
                                            <td><small><?php echo anchor('project/detail/'.$row->kode_so, $row->Nama_Proyek); ?></small></td>
                                            <td><?php if ($row->Jenis_Pekerjaan != '') { echo anchor('project/detail/'.$row->kode_so, $row->Jenis_Pekerjaan); } ?></td>
                                            <td><?php echo anchor('project/detail/'.$row->kode_so, $row->Area); ?></td>
                                            <td><?php if ($row->pemodal != '') { echo anchor('project/detail/'.$row->kode_so, $row->pemodal); } ?></td>
                                            <td><?php if ($row->Milestone != '') { echo anchor('project/detail/'.$row->kode_so, $row->Milestone); } ?></td>
                                            <td><?php if ($row->status != '') { echo anchor('project/detail/'.$row->kode_so, $row->status); } ?></td>
                                            <td><?php if ($row->DPP != '') { echo anchor('project/detail/'.$row->kode_so, 'Rp ' . number_format($row->DPP, 0, ',', '.')); } ?></td>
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