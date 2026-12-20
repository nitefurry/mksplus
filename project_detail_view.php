        <?php 
            $row_accproyek = $query_accproyek->row();
            $row_accpesjul = $query_accpesjul->row();
            $row_accfakjul = $query_accfakjul->row();
            $row_accpesbel = $query_accpesbel->row();
            $row_accfakbel = $query_accfakbel->row();
            $row_accbebanops = $query_accbebanops->row();

            $row_accpesjul_sum = $query_accpesjul_sum->row();
            $row_accpesbel_sum = $query_accpesbel_sum->row();
            $row_accfakbel_sum = $query_accfakbel_sum->row();
            $row_accfakbel_material_sum = $query_accfakbel_material_sum->row();
            $row_accfakbel_jasa_sum = $query_accfakbel_jasa_sum->row();
            $row_accbebanops_sum = $query_accbebanops_sum->row();

            $row_trackermks = $query_trackermks->row();
            $row_trackermilestone = $query_trackermilestone->row();
            $row_trackernotes = $query_trackernotes->row();

            $row_rab = $query_rab->row();

            $row_proactivities_top1 = $query_proactivities_top1->row();
            $row_proactivities_top3 = $query_proactivities_top3->row();
            $row_proactivities_all = $query_proactivities_all->row();
        ?>
        <div class="wrapper wrapper-content">

            <?php include 'application/views/project/project_quicknav_view.php';?>

            <!-- Project Summary -->

            <div class="row">
                <div class="col-sm-8">
                    <div class="ibox">
                        <div class="ibox-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="m-b-md">
                                        <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updateInfoModal">
                                            <i class="fa fa-pencil"></i> Edit Info Project
                                        </button>
                                        <h2>Project Details</h2>
                                    </div>
                                    <div class="modal inmodal" id="updateInfoModal" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content animated bounceInRight">
                                                <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_survey/'.$kode_so) ?>">
                                                    <div class="modal-header">
                                                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                        <i class="fa fa-pencil-square-o modal-icon"></i>
                                                        <h4 class="modal-title">Update Info Project</h4>
                                                        <small class="font-bold">Details Info Project</small>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group" id="data_1"><label class="font-normal">Request Survey</label>
                                                                    <div class="input-group date">
                                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                        <input type="text" class="form-control" name="Request_Survey" id="Request_Survey" value="<?php if ($row_trackermks->Request_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Request_Survey), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group"><label>PIC Survey</label>
                                                                    <input type="text" class="form-control" name="PIC_Survey" id="PIC_Survey" value="<?php if ($row_trackermks->PIC_Survey != '') { echo $row_trackermks->PIC_Survey; } ?>">
                                                                </div>
                                                                <div class="form-group" id="data_1"><label class="font-normal">Survey In/Out</label>
                                                                    <div class="input-group date">
                                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                        <input type="text" class="form-control" name="Survey_In_Out" id="Survey_In_Out" value="<?php if ($row_trackermks->Survey_In_Out != '0000-00-00') { echo date_format(date_create($row_trackermks->Survey_In_Out), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group" id="data_1"><label class="font-normal">Lap. Survey</label>
                                                                    <div class="input-group date">
                                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                        <input type="text" class="form-control" name="Lap_Survey" id="Lap_Survey" value="<?php if ($row_trackermks->Lap_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Lap_Survey), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group" id="data_1"><label class="font-normal">Request Survey</label>
                                                                    <div class="input-group date">
                                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                        <input type="text" class="form-control" name="Request_Survey" id="Request_Survey" value="<?php if ($row_trackermks->Request_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Request_Survey), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group"><label>PIC Survey</label>
                                                                    <input type="text" class="form-control" name="PIC_Survey" id="PIC_Survey" value="<?php if ($row_trackermks->PIC_Survey != '') { echo $row_trackermks->PIC_Survey; } ?>">
                                                                </div>
                                                                <div class="form-group" id="data_1"><label class="font-normal">Survey In/Out</label>
                                                                    <div class="input-group date">
                                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                        <input type="text" class="form-control" name="Survey_In_Out" id="Survey_In_Out" value="<?php if ($row_trackermks->Survey_In_Out != '0000-00-00') { echo date_format(date_create($row_trackermks->Survey_In_Out), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group" id="data_1"><label class="font-normal">Lap. Survey</label>
                                                                    <div class="input-group date">
                                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                        <input type="text" class="form-control" name="Lap_Survey" id="Lap_Survey" value="<?php if ($row_trackermks->Lap_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Lap_Survey), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row m-b-lg">
                                <div class="col-lg-12">
                                    <strong>
                                        <h2><?php echo $row_accproyek->accpro_noproyek; ?></h2>
                                    </strong>

                                    <p>
                                        <?php echo $row_accproyek->accpro_namaproyek; ?>
                                    </p>
                                    <hr>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <dl class="row mb-0">
                                        <div class="col-sm-2 text-sm-right">
                                            <dt>Completed:</dt>
                                        </div>
                                        <div class="col-sm-10 text-sm-left">
                                            <dd>
                                                <div class="progress m-b-1">
                                                    <div style="width: <?php echo ($row_trackermks->id_num)*4; ?>%;" class="progress-bar progress-bar-striped progress-bar-animated"></div>
                                                </div>
                                                <small>Project completed in <strong><?php echo ($row_trackermks->id_num)*4; ?>%</strong>. Remaining close the project.</small>
                                            </dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                            <hr>
                            
                            <div class="row">
                                <div class="col-lg-6">
                                    <dl class="row mb-0">
                                        <div class="col-sm-4 text-sm-right"><dt>Status:</dt> </div>
                                        <div class="col-sm-8 text-sm-left"><dd class="mb-1"><span class="label label-primary"> <?php echo $row_trackermks->status; ?></span></dd></div>
                                    </dl>
                                    <dl class="row mb-0">
                                        <div class="col-sm-4 text-sm-right"><dt>Milestone:</dt> </div>
                                        <div class="col-sm-8 text-sm-left"><dd class="mb-1"><span class="label label-primary"> <?php echo $row_trackermks->Milestone; ?></span></dd></div>
                                    </dl>
                                    <dl class="row mb-0">
                                        <div class="col-sm-4 text-sm-right"><dt>Proyeksi:</dt> </div>
                                        <div class="col-sm-8 text-sm-left"><dd class="mb-1"> <?php echo $row_trackermks->Proyeksi; ?></dd> </div>
                                    </dl>
                                    
                                    <dl class="row mb-0">
                                        <div class="col-sm-4 text-sm-right"><dt>Pekerjaan:</dt> </div>
                                        <div class="col-sm-8 text-sm-left"> <dd class="mb-1"> <?php echo $row_trackermks->Jenis_Pekerjaan; ?></dd></div>
                                    </dl>
                                    

                                </div>
                                <div class="col-lg-6" id="cluster_info">
                                    <dl class="row mb-0">
                                        <div class="col-sm-4 text-sm-right"><dt>Investor:</dt> </div>
                                        <div class="col-sm-8 text-sm-left"><dd class="mb-1"><span class="label label-warning"><?php echo $row_accproyek->accpro_pemodal; ?> - <?php echo $row_accproyek->accpro_ketpemodal; ?></span></dd></div>
                                    </dl>
                                    <dl class="row mb-0">
                                        <div class="col-sm-4 text-sm-right"><dt>Skala:</dt> </div>
                                        <div class="col-sm-8 text-sm-left"><dd class="mb-1"><span class="label label-primary"><?php echo $row_trackermks->Skala; ?></span></dd></div>
                                    </dl>
                                    <dl class="row mb-0">
                                        <div class="col-sm-4 text-sm-right">
                                            <dt>SO Created:</dt>
                                        </div>
                                        <div class="col-sm-8 text-sm-left">
                                            <dd class="mb-1"><?php if ($row_accproyek->accpro_tglbuat != '0000-00-00') { echo date_format(date_create($row_accproyek->accpro_tglbuat), "d M Y"); } ?></dd>
                                        </div>
                                    </dl>
                                    <dl class="row mb-0">
                                        <div class="col-sm-4 text-sm-right">
                                            <dt>Last Updated:</dt>
                                        </div>
                                        <div class="col-sm-8 text-sm-left">
                                            <dd class="mb-1"><a href="#" class="text-danger"><?php if ($row_proactivities_top1->timestamp != '0000-00-00') { echo date_format(date_create($row_proactivities_top1->timestamp), "d M Y"); } ?></a></dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-lg-12">
                                    <dl class="row mb-0">
                                        <div class="col-sm-2 text-sm-center">
                                            <dt>Nilai PHS</dt>
                                            <dd class="mb-1">Rp <?php echo number_format($row_accpesjul_sum->accpesjul_total_sum, 0, ',', '.'); ?></dd>
                                        </div>
                                        <div class="col-sm-2 text-sm-center">
                                            <dt>PO Mitra</dt>
                                            <dd class="mb-1">Rp <?php echo number_format($row_accpesbel_sum->accpesbel_total_sum, 0, ',', '.'); ?></dd>
                                        </div>
                                        <div class="col-sm-2 text-sm-center">
                                            <dt>Paid</dt>
                                            <dd class="mb-1">Rp <?php echo number_format($row_accfakbel_material_sum->accfakbel_total_faktur_sum + $row_accfakbel_jasa_sum->accfakbel_total_faktur_sum, 0, ',', '.'); ?></dd>
                                        </div>
                                        <div class="col-sm-2 text-sm-center">
                                            <dt>Gap Paid:</dt>
                                            <dd class="mb-1">Rp <?php echo number_format($row_accpesbel_sum->accpesbel_total_sum - ($row_accfakbel_material_sum->accfakbel_total_faktur_sum + $row_accfakbel_jasa_sum->accfakbel_total_faktur_sum), 0, ',', '.'); ?></dd>
                                        </div>
                                        <div class="col-sm-2 text-sm-center">
                                            <dt>Beban Ops</dt>
                                            <dd class="mb-1">Rp <?php echo number_format($row_accbebanops_sum->accbebanops_debit_sum, 0, ',', '.'); ?></dd>
                                        </div>
                                        <div class="col-sm-2 text-sm-center">
                                            <dt>% PTS</dt>
                                            <dd class="mb-1"><?php echo number_format(100-(($row_accfakbel_material_sum->accfakbel_total_faktur_sum + $row_accfakbel_jasa_sum->accfakbel_total_faktur_sum + $row_accbebanops_sum->accbebanops_debit_sum) / $row_accpesjul_sum->accpesjul_total_sum * 100), 2, ',', '.'); ?>%</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                            <br>
                            
                            <!-- Tabs -->

                            <div class="row m-t-sm">
                                <div class="col-lg-12">
                                    <div class="panel blank-panel">
                                        <div class="panel-heading">
                                            <div class="panel-options">
                                                <ul class="nav nav-tabs">
                                                    <li><a class="nav-link active" href="#tab-1" data-toggle="tab">Info project</a></li>
                                                    <li><a class="nav-link" href="#tab-2" data-toggle="tab">Budgeting</a></li>
                                                    <li><a class="nav-link" href="#tab-3" data-toggle="tab">Implementation</a></li>
                                                    <li><a class="nav-link" href="#tab-4" data-toggle="tab">Documentation</a></li>
                                                    <li><a class="nav-link" href="#tab-5" data-toggle="tab">Notes</a></li>
                                                    <li><a class="nav-link" href="#tab-6" data-toggle="tab">Activities</a></li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="panel-body">
                                            <div class="tab-content">
                                                <!-- Tabs 1-->
                                                <!-- Project Info -->
                                                <div class="tab-pane active" id="tab-1">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>No SO:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"><dd class="mb-1"><a href="#" class="text-navy"><?php echo $row_trackermks->SO; ?></a></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Project:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"><dd class="mb-1"><?php echo $row_trackermks->Project; ?></dd> </div>
                                                            </dl>
                                                            
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>SiteID:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><a href="#" class="text-navy"><?php echo $row_trackermks->Site_ID; ?></a> </dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Oppty Num:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"><dd class="mb-1"><?php echo $row_trackermks->Oppty_Number; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>WO:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->WO; ?></dd></div>
                                                            </dl>
                                                            <!--dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Tracker Num:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->Tracker_Num; ?></dd></div>
                                                            </dl-->
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Proyeksi:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->Proyeksi; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Sub. Bidang:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->Sub_Bidang; ?></dd></div>
                                                            </dl>
                                                         </div>
                                                        <div class="col-lg-6">
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Pekerjaan:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->Jenis_Pekerjaan; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Area:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->Area; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>City:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->City; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Client:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->Client; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>PIC Client:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->PIC_Client; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Admin Client:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->Admin_Client; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Dept Head:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->Dept_Head; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>PM/RPM:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><?php echo $row_trackermks->PM_RPM; ?></dd></div>
                                                            </dl>
                                                            <dl class="row mb-0">
                                                                <div class="col-sm-4 text-sm-right"><dt>Request Survey:</dt> </div>
                                                                <div class="col-sm-8 text-sm-left"> <dd class="mb-1"><a href="#" class="text-danger"><?php if ($row_trackermks->Request_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Request_Survey), "d M Y"); } ?></a></dd></div>
                                                            </dl>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Tabs 2-->
                                                <!-- Project Budgeting -->
                                                <div class="tab-pane " id="tab-2">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Anggaran Awal</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>PHS</span>
                                                                            <small class="float-right"><strong><?php if ($row_rab->phs_awal != 0) {echo number_format($row_rab->phs_awal, 0, ',', '.'); } else { echo 0; }?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>HPP Material</span>
                                                                            <small class="float-right"><?php if ($row_rab->hpp_material_awal != 0) {echo number_format($row_rab->hpp_material_awal, 0, ',', '.'); } else { echo 0; }?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>HPP Jasa</span>
                                                                            <small class="float-right"><?php if ($row_rab->hpp_jasa_awal != 0) {echo number_format($row_rab->hpp_jasa_awal, 0, ',', '.'); } else { echo 0; }?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Beban Ops</span>
                                                                            <small class="float-right"><?php if ($row_rab->beban_ops_awal != 0) {echo number_format($row_rab->beban_ops_awal, 0, ',', '.'); } else { echo 0; }?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Total COGS</span>
                                                                            <small class="float-right"><strong><?php if ($row_rab->hpp_material_awal + $row_rab->hpp_jasa_awal + $row_rab->beban_ops_awal != 0) {echo number_format($row_rab->hpp_material_awal + $row_rab->hpp_jasa_awal + $row_rab->beban_ops_awal, 0, ',', '.'); } else { echo 0; }?></strong></small>
                                                                        </div>

                                                                        <div>
                                                                            <span>Profit to Sales</span>
                                                                            <small class="float-right"><strong><?php if ($row_rab->hpp_material_awal + $row_rab->hpp_jasa_awal + $row_rab->beban_ops_awal != 0) {echo number_format(100 - (($row_rab->hpp_material_awal + $row_rab->hpp_jasa_awal + $row_rab->beban_ops_awal)/$row_rab->phs_awal * 100), 0, ',', '.'); } else { echo 0; }?> %</strong></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#inputRABModal" style="<?php if ($query_rab->num_rows() > 0) {echo "display: none";} else {echo "";} ?>">
                                                                        <i class="fa fa-pencil"></i> Input
                                                                    </button>
                                                                    <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updateRABModal" style="<?php if (($query_rab->num_rows() > 0) && ($login['level_akses'] == '0')) {echo "";} else {echo "display: none";} ?>">
                                                                        <i class="fa fa-pencil"></i> Update
                                                                    </button>
                                                                </div>
                                                                <div class="modal inmodal" id="inputRABModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content animated bounceInRight">
                                                                            <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/input_rab/'.$kode_so) ?>">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Input RAB Awal</h4>
                                                                                    <small class="font-bold">Budgeting Plan of Project</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group"><label>PHS</label>
                                                                                        <input type="text" class="form-control" name="phs" id="phs" placeholder="Enter PHS Awal here" required>
                                                                                    </div>
                                                                                    <div class="form-group"><label>HPP Material</label>
                                                                                        <input type="text" class="form-control" name="hpp_material" id="hpp_material" placeholder="Enter HPP Material Awal here" required>
                                                                                    </div>
                                                                                    <div class="form-group"><label>HPP Jasa</label>
                                                                                        <input type="text" class="form-control" name="hpp_jasa" id="hpp_jasa" placeholder="Enter HPP Jasa Awal here" required>
                                                                                    </div>
                                                                                    <div class="form-group"><label>Beban Ops</label>
                                                                                        <input type="text" class="form-control" name="beban_ops" id="beban_ops" placeholder="Enter Beban Ops Awal here" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal inmodal" id="updateRABModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content animated bounceInRight">
                                                                            <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_rab/'.$kode_so) ?>">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Update RAB Awal</h4>
                                                                                    <small class="font-bold">Budgeting Plan of Project</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group"><label>PHS</label>
                                                                                        <input type="text" class="form-control" name="phs" id="phs" value="<?php echo $row_rab->phs_awal; ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>HPP Material</label>
                                                                                        <input type="text" class="form-control" name="hpp_material" id="hpp_material" value="<?php echo $row_rab->hpp_material_awal; ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>HPP Jasa</label>
                                                                                        <input type="text" class="form-control" name="hpp_jasa" id="hpp_jasa" value="<?php echo $row_rab->hpp_jasa_awal; ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>Beban Ops</label>
                                                                                        <input type="text" class="form-control" name="beban_ops" id="beban_ops" value="<?php echo $row_rab->beban_ops_awal; ?>">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Anggaran Aktual</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>PHS</span>
                                                                            <small class="float-right"><strong><?php if ($row_accpesjul_sum->accpesjul_total_sum != 0) {echo number_format($row_accpesjul_sum->accpesjul_total_sum, 0, ',', '.'); } else { echo 0; }?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>HPP Material</span>
                                                                            <small class="float-right"><?php if ($row_accfakbel_material_sum->accfakbel_total_faktur_sum != 0) {echo number_format($row_accfakbel_material_sum->accfakbel_total_faktur_sum, 0, ',', '.'); } else { echo 0; }?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>HPP Jasa</span>
                                                                            <small class="float-right"><?php if ($row_accfakbel_jasa_sum->accfakbel_total_faktur_sum != 0) {echo number_format($row_accfakbel_jasa_sum->accfakbel_total_faktur_sum, 0, ',', '.'); } else { echo 0; }?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Beban Ops</span>
                                                                            <small class="float-right"><?php if ($row_accbebanops_sum->accbebanops_debit_sum != 0) {echo number_format($row_accbebanops_sum->accbebanops_debit_sum, 0, ',', '.'); } else { echo 0; }?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Total COGS</span>
                                                                            <small class="float-right"><strong><?php if ($row_accbebanops_sum->accbebanops_debit_sum != 0) {echo number_format($row_accfakbel_material_sum->accfakbel_total_faktur_sum + $row_accfakbel_jasa_sum->accfakbel_total_faktur_sum + $row_accbebanops_sum->accbebanops_debit_sum, 0, ',', '.'); } else { echo 0; }?></strong></small>
                                                                        </div>

                                                                        <div>
                                                                            <span>Profit to Sales</span>
                                                                            <small class="float-right"><strong><?php if ($row_accpesjul_sum->accpesjul_total_sum != 0) {echo number_format(100-(($row_accfakbel_material_sum->accfakbel_total_faktur_sum + $row_accfakbel_jasa_sum->accfakbel_total_faktur_sum + $row_accbebanops_sum->accbebanops_debit_sum) / $row_accpesjul_sum->accpesjul_total_sum * 100), 0, ',', '.'); } else { echo 0; }?> %</strong></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <!--button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updateRABModal">
                                                                        <i class="fa fa-pencil"></i> Update
                                                                    </button-->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Penjualan-->
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="ibox">
                                                                <div class="ibox-title">
                                                                    <h3>Penjualan</h3>
                                                                    <div class="ibox-tools">
                                                                        <a class="collapse-link">
                                                                            <i class="fa fa-chevron-up"></i>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-content">
                                                                    <div class="table-responsive">
                                                                        <?php if ($query_accpesjul->num_rows() > 0) { ?>
                                                                        <table class="table table-striped">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Tgl Buat</th>
                                                                                    <th>Pelanggan </th>
                                                                                    <th>DPP </th>
                                                                                    <th>Status </th>
                                                                                    <th>Tgl Invoice </th>
                                                                                    <th>No Invoice </th>
                                                                                    <th>Penjualan</th>
                                                                                    <th>Tgl Bayar</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach ($query_accpesjul->result() as $row) { ?>
                                                                                <tr>
                                                                                    <td><?php if ($row->accpesjul_tglbuat != '') { echo date_format(date_create($row->accpesjul_tglbuat), "d M Y"); } ?></td>
                                                                                    <td><?php if ($row->accpesjul_pelanggan != '') { echo $row->accpesjul_pelanggan; } ?></td>
                                                                                    <td style="text-align:right"><?php if ($row->accpesjul_dpp != '') { echo number_format($row->accpesjul_dpp, 0, ',', '.'); } ?></td>
                                                                                    <td><?php if ($row->accpesjul_status != '') { echo $row->accpesjul_status; } ?></td>
                                                                                    <td><?php if ($row->accpesjul_tglinvoice != '0000-00-00') { echo date_format(date_create($row->accpesjul_tglinvoice), "d M Y H:i"); } ?></td>
                                                                                    <td><?php if ($row->accpesjul_noinvoice != '') { echo $row->accpesjul_noinvoice; } ?></td>
                                                                                    <td style="text-align:right"><strong><?php if ($row->accpesjul_totalexcltax != 0) { echo number_format($row->accpesjul_totalexcltax, 0, ',', '.'); } ?></strong></td>
                                                                                    <td><?php if ($row->accpesjul_tglbayar != '0000-00-00') { echo date_format(date_create($row->accpesjul_tglbayar), "d M Y"); } ?></td>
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
                                                    <!-- Pembelian -->
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="ibox">
                                                                <div class="ibox-title">
                                                                    <h3>Pembelian</h3>
                                                                    <div class="ibox-tools">
                                                                        <a class="collapse-link">
                                                                            <i class="fa fa-chevron-up"></i>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-content">
                                                                    <div class="table-responsive">
                                                                        <?php if ($query_accpesbel->num_rows() > 0) { ?>
                                                                        <table class="table table-striped">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>No. PO</th>
                                                                                    <th>Tgl PO</th>
                                                                                    <th>Akun</th>
                                                                                    <th>Pemasok </th>
                                                                                    <th>Status </th>
                                                                                    <th>Total </th>
                                                                                    <th>PPh</th>
                                                                                    <th>Bayar</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach ($query_accpesbel->result() as $row) { ?>
                                                                                <tr>
                                                                                    <td><?php if ($row->accpesbel_nomorpo != '') { echo $row->accpesbel_nomorpo; } ?></td>
                                                                                    <td><?php if ($row->accpesbel_tanggal != '') { echo date_format(date_create($row->accpesbel_tanggal), "d M Y"); } ?></td>
                                                                                    <td><?php if ($row->accpesbel_akun != '') { echo $row->accpesbel_akun; } ?></td>
                                                                                    <td><?php if ($row->accpesbel_pemasok != '') { echo $row->accpesbel_pemasok; } ?></td>
                                                                                    <td><?php if ($row->accpesbel_status != '') { echo $row->accpesbel_status; } ?></td>
                                                                                    <td style="text-align:right"><?php if ($row->accpesbel_total != '') { echo number_format($row->accpesbel_total, 0, ',', '.'); } ?></td>
                                                                                    <td style="text-align:right"><?php if ($row->accpesbel_pph != '') { echo number_format($row->accpesbel_pph, 0, ',', '.'); } ?></td>
                                                                                    <td style="text-align:right"><?php if ($row->accpesbel_total != '') { echo number_format($row->accpesbel_total - $row->accpesbel_pph, 0, ',', '.'); } ?></td>
                                                                                </tr>
                                                                                <?php } ?>
                                                                            </tbody>
                                                                            <tfoot>
                                                                                <tr>
                                                                                    <th colspan="5" style="text-align:right">TOTAL</th>
                                                                                    <th style="text-align:right">
                                                                                        <?= number_format($row_accpesbel_sum->accpesbel_total_sum, 0, ',', '.'); ?>
                                                                                    </th>
                                                                                    <th style="text-align:right">
                                                                                        <?= number_format($row_accpesbel_sum->accpesbel_pph_sum, 0, ',', '.'); ?>
                                                                                    </th>
                                                                                    <th style="text-align:right">
                                                                                        <?= number_format($row_accpesbel_sum->accpesbel_bayar_sum, 0, ',', '.'); ?>
                                                                                    </th>
                                                                                </tr>
                                                                            </tfoot>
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
                                                    <!-- Faktur Pembelian -->
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="ibox">
                                                                <div class="ibox-title">
                                                                    <h3>Faktur Pembelian</h3>
                                                                    <div class="ibox-tools">
                                                                        <a class="collapse-link">
                                                                            <i class="fa fa-chevron-up"></i>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-content">
                                                                    <?php if ($query_accfakbel->num_rows() > 0) { ?>
                                                                    <div class="table-responsive">
                                                                        <table class="table table-striped">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Tgl Faktur</th>
                                                                                    <th>No. Faktur</th>
                                                                                    <th>No. PO</th>
                                                                                    <th>Akun</th>
                                                                                    <th>Pemasok</th>
                                                                                    <th>Status</th>
                                                                                    <th>Tgl Bayar</th>
                                                                                    <th>Total</th>
                                                                                    <th>Bayar</th>
                                                                                    <th>Retur</th>
                                                                                    <th>Hutang</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach ($query_accfakbel->result() as $row) { ?>    
                                                                                <tr>
                                                                                    <td><?php if ($row->accfakbel_tanggal != '') { echo date_format(date_create($row->accfakbel_tanggal), "d M Y"); } ?></td>
                                                                                    <td><?php if ($row->accfakbel_no_faktur != '') { echo $row->accfakbel_no_faktur; } ?></td>
                                                                                    <td><?php if ($row->accfakbel_no_po_mitra != '') { echo $row->accfakbel_no_po_mitra; } ?></td>
                                                                                    <td><?php if ($row->accfakbel_akun != '') { echo $row->accfakbel_akun; } ?></td>
                                                                                    <td><?php if ($row->accfakbel_pemasok != '') { echo $row->accfakbel_pemasok; } ?></td>
                                                                                    <td><?php if ($row->accfakbel_status != '') { echo $row->accfakbel_status; } ?></td>
                                                                                    <td><?php if ($row->accfakbel_tglbayar != '') { echo date_format(date_create($row->accfakbel_tglbayar), "d M Y"); } ?></td>
                                                                                    <td style="text-align:right"><?php if ($row->accfakbel_total != '') { echo number_format($row->accfakbel_total, 0, ',', '.'); } ?></td>
                                                                                    <td style="text-align:right"><?php if ($row->accfakbel_pembayaran != '') { echo number_format($row->accfakbel_pembayaran, 0, ',', '.'); } ?></td>
                                                                                    <td style="text-align:right"><?php if ($row->accfakbel_retur != '') { echo number_format($row->accfakbel_retur, 0, ',', '.'); } ?></td>
                                                                                    <td style="text-align:right"><?php if ($row->accfakbel_utang != '') { echo number_format($row->accfakbel_utang, 0, ',', '.'); } ?></td>
                                                                                </tr>
                                                                                <?php } ?>
                                                                            </tbody>
                                                                            <tfoot>
                                                                                <tr>
                                                                                    <th colspan="7" style="text-align:right">TOTAL</th>
                                                                                    <th style="text-align:right">
                                                                                        <?= number_format($row_accfakbel_material_sum->accfakbel_total_faktur_sum + $row_accfakbel_jasa_sum->accfakbel_total_faktur_sum, 0, ',', '.'); ?>
                                                                                    </th>
                                                                                    <th style="text-align:right">
                                                                                        <?= number_format($row_accfakbel_material_sum->accfakbel_pembayaran_sum + $row_accfakbel_jasa_sum->accfakbel_pembayaran_sum, 0, ',', '.'); ?>
                                                                                    </th>
                                                                                    <th style="text-align:right">
                                                                                        <?= number_format($row_accfakbel_material_sum->accfakbel_retur_sum + $row_accfakbel_jasa_sum->accfakbel_retur_sum, 0, ',', '.'); ?>
                                                                                    </th>
                                                                                    <th style="text-align:right">
                                                                                        <?= number_format($row_accfakbel_material_sum->accfakbel_utang_sum + $row_accfakbel_jasa_sum->accfakbel_utang_sum, 0, ',', '.'); ?>
                                                                                    </th>
                                                                                </tr>
                                                                            </tfoot>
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
                                                    <!-- Beban Operasional -->
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="ibox">
                                                                <div class="ibox-title">
                                                                    <h3>Beban Operasional</h3>
                                                                    <div class="ibox-tools">
                                                                        <a class="collapse-link">
                                                                            <i class="fa fa-chevron-up"></i>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-content">
                                                                    <div class="table-responsive">
                                                                        <?php if ($query_accbebanops->num_rows() > 0) { ?>
                                                                        <table class="table table-striped">
                                                                            <thead>
                                                                            <tr>
                                                                                <th>Tanggal</th>
                                                                                <th>Nama Perkiraan </th>
                                                                                <th>Keterangan Jurnal </th>
                                                                                <th>Total </th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach ($query_accbebanops->result() as $row) {  ?>   
                                                                                <tr>
                                                                                    <td><?php if ($row->accbebanops_tanggal != '0000-00-00') { echo date_format(date_create($row->accbebanops_tanggal), "d M Y"); } ?></td>
                                                                                    <td><?php if ($row->accbebanops_namaperkiraan != '') { echo $row->accbebanops_namaperkiraan; } ?></td>
                                                                                    <td><small><?php if ($row->accbebanops_keteranganjurnal != '') { echo $row->accbebanops_keteranganjurnal; } ?></small></td>
                                                                                    <td style="text-align:right"><?php if ($row->accbebanops_debit != '') { echo number_format($row->accbebanops_debit, 0, ',', '.'); } ?></td>
                                                                                </tr>
                                                                                <?php } ?>
                                                                            </tbody>
                                                                            <tfoot>
                                                                                <tr>
                                                                                    <th colspan="3" style="text-align:right">TOTAL</th>
                                                                                    <th style="text-align:right">
                                                                                        <?= number_format($row_accbebanops_sum->accbebanops_debit_sum, 0, ',', '.'); ?>
                                                                                    </th>
                                                                                </tr>
                                                                            </tfoot>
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

                                                <!-- Tabs 3-->
                                                <!-- Project Implementation -->
                                                <div class="tab-pane " id="tab-3">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Survey</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Request Survey</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Request_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Request_Survey), "d M Y"); } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>PIC Survey</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->PIC_Survey != '') { echo $row_trackermks->PIC_Survey; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Survey In/Out</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Survey_In_Out != '0000-00-00') { echo date_format(date_create($row_trackermks->Survey_In_Out), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Lap. Survey</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Lap_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Lap_Survey), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Survey</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Survey != '') { echo $row_trackermks->Durasi_Survey; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Survey</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_Survey != '') { echo $row_trackermks->Status_Survey; } ?></strong></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updateSurveyModal">
                                                                        <i class="fa fa-pencil"></i> Update
                                                                    </button>
                                                                </div>
                                                                <div class="modal inmodal" id="updateSurveyModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content animated bounceInRight">
                                                                            <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_survey/'.$kode_so) ?>">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Update Data Survey</h4>
                                                                                    <small class="font-bold">Report Survey Project</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Request Survey</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Request_Survey" id="Request_Survey" value="<?php if ($row_trackermks->Request_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Request_Survey), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group"><label>PIC Survey</label>
                                                                                        <input type="text" class="form-control" name="PIC_Survey" id="PIC_Survey" value="<?php if ($row_trackermks->PIC_Survey != '') { echo $row_trackermks->PIC_Survey; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Survey In/Out</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Survey_In_Out" id="Survey_In_Out" value="<?php if ($row_trackermks->Survey_In_Out != '0000-00-00') { echo date_format(date_create($row_trackermks->Survey_In_Out), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Lap. Survey</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Lap_Survey" id="Lap_Survey" value="<?php if ($row_trackermks->Lap_Survey != '0000-00-00') { echo date_format(date_create($row_trackermks->Lap_Survey), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Material On Site (MOS)</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Reservation/DO</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Reservation_DO != '0000-00-00') { echo date_format(date_create($row_trackermks->Reservation_DO), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>MOS</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->MOS != '0000-00-00') { echo date_format(date_create($row_trackermks->MOS), "d M Y"); } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Start Progress</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Start_Progress != '') { echo $row_trackermks->Durasi_Start_Progress; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Mitra</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Mitra != '') { echo $row_trackermks->Mitra; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Jointer</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Jointer != '') { echo $row_trackermks->Jointer; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>PR No.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->PR_No != '') { echo $row_trackermks->PR_No; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status PR</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_PR != '') { echo $row_trackermks->Status_PR; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>PO No. (Jasa)</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->PO_No_Jasa != '') { echo $row_trackermks->PO_No_Jasa; } ?> </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>PO No. (Material)</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->PO_No_Material != '') { echo $row_trackermks->PO_No_Material; } ?> </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Dispatch PO</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Dispatch_PO != '0000-00-00') { echo date_format(date_create($row_trackermks->Dispatch_PO), "d M Y"); } ?> </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Email Disposisi PO</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Email_Disposisi_PO != '0000-00-00') { echo date_format(date_create($row_trackermks->Email_Disposisi_PO), "d M Y"); } ?></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updateMOSModal">
                                                                        <i class="fa fa-pencil"></i> Update
                                                                    </button>
                                                                </div>
                                                                <div class="modal inmodal" id="updateMOSModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content animated bounceInRight">
                                                                            <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_mos/'.$kode_so) ?>">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Update Data MOS</h4>
                                                                                    <small class="font-bold">Report Material On Site</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Reservation/DO</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Reservation_DO" id="Reservation_DO" value="<?php if ($row_trackermks->Reservation_DO != '0000-00-00') { echo date_format(date_create($row_trackermks->Reservation_DO), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">MOS</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="MOS" id="MOS" value="<?php if ($row_trackermks->MOS != '0000-00-00') { echo date_format(date_create($row_trackermks->MOS), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group"><label>Mitra</label>
                                                                                        <input type="text" class="form-control" name="Mitra" id="Mitra" value="<?php if ($row_trackermks->Mitra != '') { echo $row_trackermks->Mitra; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>Jointer</label>
                                                                                        <input type="text" class="form-control" name="Jointer" id="Jointer" value="<?php if ($row_trackermks->Jointer != '') { echo $row_trackermks->Jointer; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>PR No.</label>
                                                                                        <input type="text" class="form-control" name="PR_No" id="PR_No" value="<?php if ($row_trackermks->PR_No != '') { echo $row_trackermks->PR_No; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>Status PR</label>
                                                                                        <input type="text" class="form-control" name="Status_PR" id="Status_PR" value="<?php if ($row_trackermks->Status_PR != '') { echo $row_trackermks->Status_PR; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>PO No. (Jasa)</label>
                                                                                        <input type="text" class="form-control" name="PO_No_Jasa" id="PO_No_Jasa" value="<?php if ($row_trackermks->PO_No_Jasa != '') { echo $row_trackermks->PO_No_Jasa; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>PO No. (Material)</label>
                                                                                        <input type="text" class="form-control" name="PO_No_Material" id="PO_No_Material" value="<?php if ($row_trackermks->PO_No_Material != '') { echo $row_trackermks->PO_No_Material; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Dispatch PO</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Dispatch_PO" id="Dispatch_PO" value="<?php if ($row_trackermks->Dispatch_PO != '0000-00-00') { echo date_format(date_create($row_trackermks->Dispatch_PO), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Email Disposisi PO</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Email_Disposisi_PO" id="Email_Disposisi_PO" value="<?php if ($row_trackermks->Email_Disposisi_PO != '0000-00-00') { echo date_format(date_create($row_trackermks->Email_Disposisi_PO), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Implementasi</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Actual Start</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Actual_Start != '0000-00-00') { echo date_format(date_create($row_trackermks->Actual_Start), "d M Y"); } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Actual Pulling FO (m)</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Actual_Pulling_FO_m != '') { echo $row_trackermks->Actual_Pulling_FO_m; } ?> </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Actual Ins. Pole (btg)</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Actual_Ins_Pole_btg != '') { echo $row_trackermks->Actual_Ins_Pole_btg; } ?> </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Actual Trenching (m)</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Actual_Trenching_m != '') { echo $row_trackermks->Actual_Trenching_m; } ?> </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Actual Jointing (titik)</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Actual_Jointing_titik != '') { echo $row_trackermks->Actual_Jointing_titik; } ?> </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Finished Imp.</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Finished_Imp != '0000-00-00') { echo date_format(date_create($row_trackermks->Finished_Imp), "d M Y"); } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Imp.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Imp != '') { echo $row_trackermks->Durasi_Imp; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Imp.</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_Imp != '') { echo $row_trackermks->Status_Imp; } ?></strong></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updateImplementasiModal">
                                                                        <i class="fa fa-pencil"></i> Update
                                                                    </button>
                                                                </div>
                                                                <div class="modal inmodal" id="updateImplementasiModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content animated bounceInRight">
                                                                            <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_imp/'.$kode_so) ?>">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Update Data Implementasi</h4>
                                                                                    <small class="font-bold">Report Implementasi Project</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Actual Start</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Actual_Start" id="Actual_Start" value="<?php if ($row_trackermks->Actual_Start != '0000-00-00') { echo date_format(date_create($row_trackermks->Actual_Start), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group"><label>Actual Pulling FO (m)</label>
                                                                                        <input type="text" class="form-control" name="Actual_Pulling_FO_m" id="Actual_Pulling_FO_m" value="<?php if ($row_trackermks->Actual_Pulling_FO_m != '') { echo $row_trackermks->Actual_Pulling_FO_m; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>Actual Ins. Pole (btg)</label>
                                                                                        <input type="text" class="form-control" name="Actual_Ins_Pole_btg" id="Actual_Ins_Pole_btg" value="<?php if ($row_trackermks->Actual_Ins_Pole_btg != '') { echo $row_trackermks->Actual_Ins_Pole_btg; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>Actual Trenching (m)</label>
                                                                                        <input type="text" class="form-control" name="Actual_Trenching_m" id="Actual_Trenching_m" value="<?php if ($row_trackermks->Actual_Trenching_m != '') { echo $row_trackermks->Actual_Trenching_m; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group"><label>Actual Jointing (titik)</label>
                                                                                        <input type="text" class="form-control" name="Actual_Jointing_titik" id="Actual_Jointing_titik" value="<?php if ($row_trackermks->Actual_Jointing_titik != '') { echo $row_trackermks->Actual_Jointing_titik; } ?>">
                                                                                    </div>
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Finished Imp.</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Finished_Imp" id="Finished_Imp" value="<?php if ($row_trackermks->Finished_Imp != '0000-00-00') { echo date_format(date_create($row_trackermks->Finished_Imp), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group"><label>Status Imp.</label>
                                                                                        <input type="text" class="form-control" name="Status_Imp" id="Status_Imp" value="<?php if ($row_trackermks->Status_Imp != '') { echo $row_trackermks->Status_Imp; } ?>">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Ready For Activation (RFA)</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>RFA</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->RFA != '0000-00-00') { echo date_format(date_create($row_trackermks->RFA), "d M Y"); } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Aktifasi</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Aktifasi != '0000-00-00') { echo date_format(date_create($row_trackermks->Aktifasi), "d M Y"); } ?></strong></small>
                                                                        </div>

                                                                        <div>
                                                                            <span>Durasi Aktifasi</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Aktifasi != '') { echo $row_trackermks->Durasi_Aktifasi; } ?> hari</small>
                                                                        </div>

                                                                        <div>
                                                                            <span>Status Aktifasi</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_Aktifasi != '') { echo $row_trackermks->Status_Aktifasi; } ?></strong></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updateRFAModal">
                                                                        <i class="fa fa-pencil"></i> Update
                                                                    </button>
                                                                </div>
                                                                <div class="modal inmodal" id="updateRFAModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content animated bounceInRight">
                                                                            <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_rfa/'.$kode_so) ?>">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Update Data RFA</h4>
                                                                                    <small class="font-bold">Report RFA Project</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">RFA</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="RFA" id="RFA" value="<?php if ($row_trackermks->RFA != '0000-00-00') { echo date_format(date_create($row_trackermks->RFA), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Aktifasi</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Aktifasi" id="Aktifasi" value="<?php if ($row_trackermks->Aktifasi != '0000-00-00') { echo date_format(date_create($row_trackermks->Aktifasi), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group"><label>Status Aktivasi</label>
                                                                                        <input type="text" class="form-control" name="Status_Aktifasi" id="Status_Aktifasi" value="<?php if ($row_trackermks->Status_Aktifasi != '') { echo $row_trackermks->Status_Aktifasi; } ?>">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>ATP Civil</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Email ATP</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Email_ATP != '0000-00-00') { echo date_format(date_create($row_trackermks->Email_ATP), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi S. Email ATP</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_S_Email_ATP != '') { echo $row_trackermks->Durasi_S_Email_ATP; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>ATP</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->ATP != '0000-00-00') { echo date_format(date_create($row_trackermks->ATP), "d M Y"); } ?></small>
                                                                        </div>

                                                                        <div>
                                                                            <span>Durasi ATP</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_ATP != '') { echo $row_trackermks->Durasi_ATP; } ?> hari</small>
                                                                        </div>

                                                                        <div>
                                                                            <span>Status ATP</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_ATP != '') { echo $row_trackermks->Status_ATP; } ?></strong></small>
                                                                        </div>
                                                                        
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updateATPModal">
                                                                        <i class="fa fa-pencil"></i> Update
                                                                    </button>
                                                                </div>
                                                                <div class="modal inmodal" id="updateATPModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content animated bounceInRight">
                                                                            <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_atp/'.$kode_so) ?>">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Update Data ATP</h4>
                                                                                    <small class="font-bold">Report ATP Civil Project</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">Email ATP</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="Email_ATP" id="Email_ATP" value="<?php if ($row_trackermks->Email_ATP != '0000-00-00') { echo date_format(date_create($row_trackermks->Email_ATP), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group" id="data_1"><label class="font-normal">ATP</label>
                                                                                        <div class="input-group date">
                                                                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                            <input type="text" class="form-control" name="ATP" id="ATP" value="<?php if ($row_trackermks->ATP != '0000-00-00') { echo date_format(date_create($row_trackermks->ATP), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group"><label>Status ATP</label>
                                                                                        <input type="text" class="form-control" name="Status_ATP" id="Status_ATP" value="<?php if ($row_trackermks->Status_ATP != '') { echo $row_trackermks->Status_ATP; } ?>">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Punchlist</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Punchlist</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Punchlist != '') { echo $row_trackermks->Punchlist; } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tanggal Punchlist</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Tanggal_Punchlist != '0000-00-00') { echo date_format(date_create($row_trackermks->Tanggal_Punchlist), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Finished Punchlist</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Finished_Punchlist != '0000-00-00') { echo date_format(date_create($row_trackermks->Finished_Punchlist), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Punchlist</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Punchlist != '') { echo $row_trackermks->Durasi_Punchlist; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Punchlist</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_Punchlist != '') { echo $row_trackermks->Status_Punchlist; } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Re-ATP</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Re_ATP != '') { echo $row_trackermks->Re_ATP; } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tanggal Re-ATP</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Tanggal_Re_ATP != '0000-00-00') { echo date_format(date_create($row_trackermks->Tanggal_Re_ATP), "m/d/Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Re-ATP</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Re_ATP != '') { echo $row_trackermks->Durasi_Re_ATP; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Re-ATP</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_Re_ATP != '') { echo $row_trackermks->Status_Re_ATP; } ?></strong></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <button type="button" class="btn btn-danger btn-xs float-right" data-toggle="modal" data-target="#updatePunchlistModal">
                                                                        <i class="fa fa-pencil"></i> Update
                                                                    </button>
                                                                </div>
                                                                <div class="modal inmodal" id="updatePunchlistModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog modal-lg">
                                                                        <div class="modal-content animated bounceInRight">
                                                                            <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_punchlist/'.$kode_so) ?>">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Update Data Punchlist</h4>
                                                                                    <small class="font-bold">Report Punchlist Civil Project</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-6">
                                                                                            <div class="form-group"><label>Punchlist</label>
                                                                                                <input type="text" class="form-control" name="Punchlist" id="Punchlist" value="<?php if ($row_trackermks->Punchlist != '') { echo $row_trackermks->Punchlist; } ?>">
                                                                                            </div>
                                                                                            <div class="form-group" id="data_1"><label class="font-normal">Tanggal Punchlist</label>
                                                                                                <div class="input-group date">
                                                                                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                                    <input type="text" class="form-control" name="Tanggal_Punchlist" id="Tanggal_Punchlist" value="<?php if ($row_trackermks->Tanggal_Punchlist != '0000-00-00') { echo date_format(date_create($row_trackermks->Tanggal_Punchlist), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group" id="data_1"><label class="font-normal">Finished Punchlist</label>
                                                                                                <div class="input-group date">
                                                                                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                                    <input type="text" class="form-control" name="Finished_Punchlist" id="Finished_Punchlist" value="<?php if ($row_trackermks->Finished_Punchlist != '0000-00-00') { echo date_format(date_create($row_trackermks->Finished_Punchlist), "m/d/Y"); } else {echo date('m/d/Y');} ?>">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group"><label>Status Punchlist</label>
                                                                                                <input type="text" class="form-control" name="Status_Punchlist" id="Status_Punchlist" value="<?php if ($row_trackermks->Status_Punchlist != '') { echo $row_trackermks->Status_Punchlist; } ?>">
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="col-sm-6">
                                                                                            <div class="form-group"><label>Re-ATP</label>
                                                                                                <input type="text" class="form-control" name="Re_ATP" id="Re_ATP" value="<?php if ($row_trackermks->Re_ATP != '') { echo $row_trackermks->Re_ATP; } ?>">
                                                                                            </div>
                                                                                            <div class="form-group" id="data_1"><label class="font-normal">Tanggal Re-ATP</label>
                                                                                                <div class="input-group date">
                                                                                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                                                    <input type="text" class="form-control" name="Tanggal_Re_ATP" id="Tanggal_Re_ATP" value="<?php if ($row_trackermks->Tanggal_Re_ATP != '0000-00-00') { echo date_format(date_create($row_trackermks->Tanggal_Re_ATP), "m/d/Y"); } ?>">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group"><label>Status Re-ATP</label>
                                                                                                <input type="text" class="form-control" name="Status_Re_ATP" id="Status_Re_ATP" value="<?php if ($row_trackermks->Status_Re_ATP != '') { echo $row_trackermks->Status_Re_ATP; } ?>">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Tabs 4-->
                                                <!-- Project Documentation -->
                                                <div class="tab-pane " id="tab-4">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Collecting Data</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Dok. Foto</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_Dok_Foto != '') { echo $row_trackermks->Status_Dok_Foto; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>KMZ Aktual</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_KMZ != '') { echo $row_trackermks->Status_KMZ; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Data Core</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_Data_Core != '') { echo $row_trackermks->Status_Data_Core; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>OTDR</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_OTDR != '') { echo $row_trackermks->Status_OTDR; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>BA</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_BA_Aktifasi != '') { echo $row_trackermks->Status_BA_Aktifasi; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>RA</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_RA != '') { echo $row_trackermks->Status_RA; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>DO</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Reservation_DO != '0000-00-00') { echo 'Done'; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Fieldcomm (ATP)</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_Fieldcomm != '') { echo $row_trackermks->Status_Fieldcomm; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>FS & PHS Aktual</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_F_Survey_PHS != '') { echo $row_trackermks->Status_F_Survey_PHS; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Start Datek</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Start_Datek != '0000-00-00') { echo date_format(date_create($row_trackermks->Start_Datek), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Finish Datek</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Finished_Datek != '0000-00-00') { echo date_format(date_create($row_trackermks->Finished_Datek), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Datek</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Datek != '') { echo $row_trackermks->Durasi_Datek; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Datek</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_Datek != '') { echo $row_trackermks->Status_Datek; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Link G-Drive Datek</span>
                                                                            <small class="float-right">
                                                                                <a href="<?php if ($row_trackermks->Link_G_Drive_Datek != '') { echo $row_trackermks->Link_G_Drive_Datek; } ?>" class="btn btn-info btn-rounded btn-xs float-right" target="_blank"><i class="fa fa-external-link"></i> open</a>
                                                                            </small>
                                                                        </div>
                                                                        <div>
                                                                            <small class="float-right"><?php if ($row_trackermks->Link_G_Drive_Datek != '') { echo $row_trackermks->Link_G_Drive_Datek; } ?></small>
                                                                        </div>
                                                                        <br>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <a href="#" class="btn btn-danger btn-xs float-right"><i class="fa fa-pencil"></i>  Update</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Submit HO</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Submit Data HO</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Submitt_Data_HO != '0000-00-00') { echo date_format(date_create($row_trackermks->Submitt_Data_HO), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Submit HO</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Submitt_HO != '') { echo $row_trackermks->Durasi_Submitt_HO; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tgl Apv HO</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Tgl_Apv_HO != '0000-00-00') { echo date_format(date_create($row_trackermks->Tgl_Apv_HO), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi HO</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_HO != '') { echo $row_trackermks->Durasi_HO; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Data HO</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_Data_HO != '') { echo $row_trackermks->Status_Data_HO; } ?></strong></small>
                                                                        </div>
                                                                        <!--div>
                                                                            <span>Rev Data HO</span>
                                                                            <small class="float-right"><strong> 17.992.000</strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tgl Rev HO</span>
                                                                            <small class="float-right">  1.250.000 </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Finished Rev HO</span>
                                                                            <small class="float-right">  7.237.000 </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Rev HO</span>
                                                                            <small class="float-right"><strong> 8.487.500 </strong></small>
                                                                        </div-->
                                                                    </div>
                                                                    <hr>
                                                                    <h3>Submit Bentley</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Submit Bentley</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Submitt_Bentley != '0000-00-00') { echo date_format(date_create($row_trackermks->Submitt_Bentley), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tgl Apv Bentley</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Tgl_Apv_Bentley != '0000-00-00') { echo date_format(date_create($row_trackermks->Tgl_Apv_Bentley), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Bentley</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Bentley != '') { echo $row_trackermks->Durasi_Bentley; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Bentley</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_Bentley != '') { echo $row_trackermks->Status_Bentley; } ?></strong></small>
                                                                        </div>
                                                                        <!--div>
                                                                            <span>Rev Bentley</span>
                                                                            <small class="float-right"><strong> 17.992.000</strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tgl Rev Bentley</span>
                                                                            <small class="float-right">  1.250.000 </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Finished Rev Bentley</span>
                                                                            <small class="float-right">  7.237.000 </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Rev Bentley</span>
                                                                            <small class="float-right"><strong> 8.487.500 </strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Rev Bentley</span>
                                                                            <small class="float-right"><strong> 8.487.500 </strong></small>
                                                                        </div-->
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <a href="#" class="btn btn-danger btn-xs float-right"><i class="fa fa-pencil"></i>  Update</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Submit FS & PHS</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>PHS No.</span>
                                                                            <small class="float-right">MKS/001</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tanggal PHS</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Tanggal_PHS != '0000-00-00') { echo date_format(date_create($row_trackermks->Tanggal_PHS), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Nilai PHS</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Nilai_PHS != 0) { echo number_format($row_trackermks->Nilai_PHS, 0, ',', '.'); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Routing PIC Area</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Routing_PIC_Area != '0000-00-00') { echo date_format(date_create($row_trackermks->Routing_PIC_Area), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Apv PIC Area</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Apv_PIC_Area != '0000-00-00') { echo date_format(date_create($row_trackermks->Apv_PIC_Area), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Routing PM Area</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Routing_PM_Area != '0000-00-00') { echo date_format(date_create($row_trackermks->Routing_PM_Area), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Apv PM Area</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Apv_PM_Area != '0000-00-00') { echo date_format(date_create($row_trackermks->Apv_PM_Area), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi FS & PHS</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_F_Survey_PHS != '') { echo $row_trackermks->Durasi_F_Survey_PHS; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status FS & PHS</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_F_Survey_PHS != '') { echo $row_trackermks->Status_F_Survey_PHS; } ?></strong></small>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                    <h3>Waiting PO</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>PO No</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->PO_No != '') { echo $row_trackermks->PO_No; } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tanggal PO Released</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Tgl_PO_Released != '0000-00-00') { echo date_format(date_create($row_trackermks->Tgl_PO_Released), "d M Y"); } ?></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <a href="#" class="btn btn-danger btn-xs float-right"><i class="fa fa-pencil"></i>  Update</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="ibox">
                                                                <div class="ibox-content">
                                                                    <h3>Submitt Doc PSS</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>Submit Doc.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Submitt_Doc != '0000-00-00') { echo date_format(date_create($row_trackermks->Submitt_Doc), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>No Doc.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->No_Doc != '') { echo $row_trackermks->No_Doc; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Doc.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Status_Doc != '') { echo $row_trackermks->Status_Doc; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Checklist Binder</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Checklist_Binder != '0000-00-00') { echo date_format(date_create($row_trackermks->Checklist_Binder), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Verify Project</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Verify_Project != '0000-00-00') { echo date_format(date_create($row_trackermks->Verify_Project), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Verify Database</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Verify_Database != '0000-00-00') { echo date_format(date_create($row_trackermks->Verify_Database), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Rev Doc.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Rev != '') { echo $row_trackermks->Rev; } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tgl Rev Doc.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Tgl_Rev != '0000-00-00') { echo date_format(date_create($row_trackermks->Tgl_Rev), "d M Y"); } ?> </small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Finished Rev Doc.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Finished_Rev != '0000-00-00') { echo date_format(date_create($row_trackermks->Finished_Rev), "d M Y"); } ?> </small>
                                                                        </div>
                                                                        
                                                                        <div>
                                                                            <span>Durasi Rev Doc.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Revisi != '') { echo $row_trackermks->Durasi_Revisi; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Signed Doc.</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Signed_Doc != '0000-00-00') { echo date_format(date_create($row_trackermks->Signed_Doc), "d M Y"); } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Durasi Doc.</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Durasi_Doc != '') { echo $row_trackermks->Durasi_Doc; } ?> hari</small>
                                                                        </div>
                                                                        <div>
                                                                            <span>No. BAST</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->No_BAST != '') { echo $row_trackermks->No_BAST; } ?></strong></small>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                    <h3>Invoice</h3>
                                                                    <div>
                                                                        <div>
                                                                            <span>No. Invoice</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Invoice_No != '') { echo $row_trackermks->Invoice_No; } ?></strong></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Tgl Invoice</span>
                                                                            <small class="float-right"><?php if ($row_trackermks->Tgl_Invoice != '0000-00-00') { echo date_format(date_create($row_trackermks->Tgl_Invoice), "d M Y"); } ?></small>
                                                                        </div>
                                                                        <div>
                                                                            <span>Status Inv.</span>
                                                                            <small class="float-right"><strong><?php if ($row_trackermks->Status_Inv != '') { echo $row_trackermks->Status_Inv; } ?></strong></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-footer m-b-md">
                                                                    <a href="#" class="btn btn-danger btn-xs float-right"><i class="fa fa-pencil"></i>  Update</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>

                                                <!-- Tabs 5-->
                                                <!-- Project Notes -->
                                                <div class="tab-pane " id="tab-5">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="ibox">
                                                                <div class="ibox-title">
                                                                    <h3>Notes</h3>
                                                                    <div class="ibox-tools">
                                                                        <button type="button" class="btn btn-primary btn-rounded btn-xs float-right" data-toggle="modal" data-target="#addNotesModal">
                                                                            <i class="fa fa-plus"></i> Add Notes
                                                                        </button>
                                                                        <!--a href="#" class="btn btn-primary btn-rounded btn-xs float-right" target="_blank"><i class="fa fa-plus"></i> Add Notes</a>
                                                                        <a class="collapse-link">
                                                                            <i class="fa fa-chevron-up"></i>
                                                                        </a-->
                                                                    </div>
                                                                    <div class="modal inmodal" id="addNotesModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                                        <div class="modal-dialog">
                                                                            <div class="modal-content animated bounceInRight">
                                                                                <div class="modal-header">
                                                                                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                                                    <i class="fa fa-pencil-square-o modal-icon"></i>
                                                                                    <h4 class="modal-title">Add Notes</h4>
                                                                                    <small class="font-bold">Notes Activities of Project</small>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    <div class="form-group"><label>Header Notes</label>
                                                                                        <input type="text" class="form-control" placeholder="Enter Header Notes here">
                                                                                    </div>
                                                                                    <div class="form-group"><label>Notes</label>
                                                                                        <textarea class="form-control" placeholder="Enter notes here"></textarea>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                                                    <button type="button" class="btn btn-primary">Save changes</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-content inspinia-timeline">

                                                                    <div class="timeline-item">
                                                                        <div class="row">
                                                                            <div class="col-2">
                                                                                <i class="fa fa-pencil-square-o"></i>
                                                                                <br/>
                                                                                    6:00 am
                                                                                <br/>
                                                                            </div>
                                                                            <div class="col-10 content no-top-border">
                                                                                <p class="m-b-xs"><strong>Header Notes</strong></p>
                                                                                <p>Conference on the sales results for the previous year. Monica please examine sales trends in marketing and products.</p>
                                                                                <small class="text-muted">Inputted by: John Doe</small>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <hr/>
                                                                    <div class="timeline-item">
                                                                        <div class="row">
                                                                            <div class="col-2">
                                                                                <i class="fa fa-pencil-square-o"></i>
                                                                                <br/>
                                                                                    6:00 am
                                                                                <br/>
                                                                            </div>
                                                                            <div class="col-10 content no-top-border">
                                                                                <p class="m-b-xs"><strong>Header Notes</strong></p>
                                                                                <p>Conference on the sales results for the previous year. Monica please examine sales trends in marketing and products.</p>
                                                                                <small class="text-muted">Inputted by: John Doe</small>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <hr/>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Tabs 6-->
                                                <!-- Project Activities -->
                                                <div class="tab-pane " id="tab-6">
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="ibox">
                                                                <div class="ibox-title">
                                                                    <h3>Project Activities</h3>
                                                                    <div class="ibox-tools">
                                                                        <a class="collapse-link">
                                                                            <i class="fa fa-chevron-up"></i>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="ibox-content">
                                                                    <div class="table-responsive">
                                                                        <?php if ($query_proactivities_all->num_rows() > 0) { ?>
                                                                        <table class="table table-striped">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Last Update</th>
                                                                                    <th>Modul </th>
                                                                                    <th>Activity </th>
                                                                                    <th>Name </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach ($query_proactivities_all->result() as $row) { ?>
                                                                                <tr>
                                                                                    <td><?php if ($row->timestamp != '') { echo date_format(date_create($row->timestamp), "d M Y H:i"); } ?></td>
                                                                                    <td><?php if ($row->type_activity != '') { echo $row->type_activity; } ?></td>
                                                                                    <td><?php if ($row->desc_activity != '') { echo $row->desc_activity; } ?></td>
                                                                                    <td><?php if ($row->nama_lengkap != '') { echo $row->nama_lengkap; } ?></td>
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
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project Milestone -->

                <div class="col-sm-4">
                    <div class="ibox selected">

                        <div class="ibox-content">
                            <div class="tab-content">
                                <div id="contact-1" class="tab-pane active">
                                    <div class="row m-b-lg">
                                        <div class="col-lg-12">
                                            <strong>
                                                <h3><?php echo $row_trackermks->SO; ?> / <?php echo $row_trackermks->Site_ID; ?></h3>
                                            </strong>
                                            <p>
                                                <?php echo $row_trackermks->Project; ?>
                                            </p>
                                            <button type="button" class="btn btn-danger btn-sm btn-block" data-toggle="modal" data-target="#updateMilestoneModal">
                                                <i class="fa fa-pencil"></i> Update Milestone
                                            </button>
                                        </div>
                                        <div class="modal inmodal" id="updateMilestoneModal" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content animated bounceInRight">
                                                    <form class="m-t-md" role="form" method="POST" enctype="multipart/form-data" action="<?php echo site_url('project/update_milestone/'.$kode_so) ?>">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                                            <i class="fa fa-refresh modal-icon"></i>
                                                            <h4 class="modal-title">Update Milestone</h4>
                                                            <small class="font-bold">Update Milestone of Project</small>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label class="font-normal">List Milestone</label>
                                                                <div>
                                                                    <select data-placeholder="Choose a Milestone..." class="chosen-select"  tabindex="2" name="select_milestone" id="select_milestone" required>
                                                                        <option value="">Pilih...</option>
                                                                        <?php foreach ($query_libmilestone->result() as $row_libmilestone) { ?>
                                                                            <option value="<?php echo $row_libmilestone->id_num.';'.$row_libmilestone->skala.';'.$row_libmilestone->milestone.';'.$row_libmilestone->status; ?>"><?php echo $row_libmilestone->milestone; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary" name="submit" id="submit" value="submit">Submit</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="client-detail">
                                        <div class="full-height-scroll">
                                            <strong>Top 3 Last Activities</strong>
                                            <?php if ($query_trackermilestone_top3->num_rows() > 0) { ?>
                                            <ul class="list-group clear-list">
                                                <?php foreach ($query_trackermilestone_top3->result() as $row) {  ?>  
                                                <li class="list-group-item fist-item">
                                                    <span class="float-right"><?php if ($row->trackermilestone_timestamp != '0000-00-00 00:00:00') { echo date_format(date_create($row->trackermilestone_timestamp), "d M Y H:i"); } ?></span>
                                                    <?php if ($row->trackermilestone_milestone != '') { echo $row->trackermilestone_milestone; } ?>
                                                </li>
                                                <?php } ?> 
                                            </ul>
                                            <?php } else { ?>
                                                <div class="alert alert-danger text-center">
                                                    <strong>Data tidak ditemukan!</strong>
                                                </div>
                                            <?php } ?>
                                            <hr/>
                                            <h2>Milestone Timeline</h2>
                                            <div id="vertical-timeline" class="vertical-container dark-timeline">
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 1) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Survey</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 1) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 3) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Perizinan</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 3) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 4) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Waiting Reservation Material</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 4) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 5) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Waiting Material MOS</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 5) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 7) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Civil Work</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 7) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 9) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Aktifasi</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 9) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 10) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Collecting Data</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 10) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 22) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Pembuatan Doc</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 22) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 12) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">ATP Civil</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 12) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 13) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Punchlist ATP Civil</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 13) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 14) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Submitt HO</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 14) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                        
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 15) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Waiting Apv HO</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 15) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 16) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Submitt Bentley</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 16) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 17) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Waiting Apv Bentley</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 17) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 19) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Submitt FS & PHS</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 19) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 20) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Waiting PO</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 20) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 23) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Submitt Doc PSS</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 23) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 24) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Waiting Apv Doc</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 24) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 51) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Closed</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 51) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 57) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Hold</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 57) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 52 || (int)$row->trackermilestone_id_num === 53) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Cancel</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 52 || (int)$row->trackermilestone_id_num === 53) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 55) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Drop</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 55) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="vertical-timeline-block">
                                                    <div class="vertical-timeline-icon 
                                                            <?php
                                                                $bg = "gray-bg";;

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 56) {
                                                                        $bg = "navy-bg";
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $bg;
                                                            ?> 
                                                        ">
                                                        <i class="fa fa-dot-circle-o"></i>
                                                    </div>
                                                    <div class="vertical-timeline-content">
                                                        <h4 class="text-uppercase">Take Over</h4>
                                                        <span class="vertical-date small text-muted"> 
                                                            <?php
                                                                $tanggal = '';

                                                                foreach ($query_trackermilestone->result() as $row) {
                                                                    if ((int)$row->trackermilestone_id_num === 56) {
                                                                        $tanggal = date('d M Y H:i', strtotime($row->trackermilestone_timestamp));
                                                                        break; // hentikan setelah menemukan data pertama
                                                                    }
                                                                }

                                                                echo $tanggal;
                                                            ?> 
                                                        </span>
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
        </div>

        