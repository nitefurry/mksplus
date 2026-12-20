        <div class="wrapper wrapper-content">
                       
            <?php include 'application/views/project/project_quicknav_view.php';?>
            
            <?php include 'application/views/project/project_submenu_view.php';?>
            
                <!----------------------------------------------------------------------------------------------------------------------------------->

                    <div class="row">
                        <div class="col-lg-12 animated fadeInUp">
                            <div class="ibox ">
                                <div class="ibox-title">
                                    <h5>Pencarian Data</h5>
                                    <div class="ibox-tools">
                                        <a href="<?php echo site_url('project/lasturl') ?>"><button class="btn btn-primary btn-outline btn-xs" type="button"><i class="fa fa-reply"></i> Kembali</button></a>
                                        <a class="fullscreen-link">
                                            <button class="btn btn-primary btn-outline btn-xs" type="button"><i class="fa fa-expand"></i> Expand</button>
                                        </a>
                                        <!--a class="collapse-link">
                                            <i class="fa fa-chevron-up"></i>
                                        </!--a>
                                        <a-- class="close-link">
                                            <i class="fa fa-times"></i>
                                        </a-->
                                    </div>
                                </div>
                                <div class="ibox-content table-responsive">
                                    <div class="search-form">
                                        <form action="<?php echo site_url('project/pencarian') ?>" method="POST">
                                            <div class="input-group">
                                                <input type="text" placeholder="Masukkan No. Proyek atau Nama Proyek" id="search" name="search" class="form-control form-control-lg">
                                                <div class="input-group-btn">
                                                    <button class="btn btn-lg btn-primary" type="submit" name="submit" value="submit">
                                                        Search
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <br>
                                    <h4>Hasil Pencarian</h4>
                                    <?php if ($search_result->num_rows() > 0) { ?>
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th>Skala</th>
                                            <th>No. SO</th>
                                            <th>Project</th>
                                            <th>Pekerjaan</th>
                                            <th>Area</th>
                                            <th>Pemodal</th>
                                            <th>Milestone</th>
                                            <th>DPP</th>
                                        </tr>
                                    </thead>
                                        <tbody>
                                            <?php foreach ($search_result->result() as $row) { ?>
                                            <tr>
                                                <td><?php if ($row->Skala != '') { echo anchor('project/detail/'.$row->kode_so, $row->Skala); } ?></td>
                                                <td><?php echo anchor('project/detail/'.$row->kode_so, $row->No_Proyek); ?></td>
                                                <td><small><?php echo anchor('project/detail/'.$row->kode_so, $row->Nama_Proyek); ?></small></td>
                                                <td><?php if ($row->Jenis_Pekerjaan != '') { echo anchor('project/detail/'.$row->kode_so, $row->Jenis_Pekerjaan); } ?></td>
                                                <td><?php echo anchor('project/detail/'.$row->kode_so, $row->Area); ?></td>
                                                <td><?php if ($row->pemodal != '') { echo anchor('project/detail/'.$row->kode_so, $row->pemodal); } ?></td>
                                                <td><?php if ($row->Milestone != '') { echo anchor('project/detail/'.$row->kode_so, $row->Milestone); } ?></td>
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
        </div>