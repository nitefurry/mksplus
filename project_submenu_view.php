  
            <div class="row">
                <div class="col-lg-2 animated fadeInLeft">
                    <div class="ibox">
                        <div class="ibox-content mailbox-content">
                            <div class="file-manager">
                                <!--a class="btn btn-block btn-primary compose-mail" href="<?php echo site_url('home') ?>">Beranda</a>
                                <div class="space-25"></div-->
                                <h3>SUB MENU</h3>
                                <ul class="folder-list m-b-md" style="padding: 0">
                                    <p>
                                        <li style="<?php if(($login['level_akses'] == '0')) {echo "";} else {echo "display: none";} ?>"><a href="<?php echo site_url('dashboard') ?>" > <i class="fa fa-dashboard text-info"></i><span class="<?php if($title == 'Dashboard') echo 'text-info text-uppercase font-bold' ?>">Dashboard</span></a></li>
                                    </p>
                                    <p>
                                        
                                        <li><a href="<?php echo site_url('project/initiation') ?>"> <i class="fa fa-download text-danger"></i><span class="<?php if($title == 'Initiation') echo 'text-danger text-uppercase font-bold' ?>"> Init This Month</span></a></li>
                                        <li><a href="<?php echo site_url('project/progress') ?>"> <i class="fa fa-spinner text-warning"></i><span class="<?php if($title == 'Progress') echo 'text-warning text-uppercase font-bold' ?>"> Project In Progress</span></a></li>
                                        <li><a href="<?php echo site_url('project/closed') ?>"><i class="fa fa-check-square-o text-navy"></i><span class="<?php if($title == 'Closed') echo 'text-navy text-uppercase font-bold' ?>"> Closed This Month</span></a></li>
                                    </p>
                                    <p>    
                                        <li><a href="<?php echo site_url('project/pemodal') ?>"> <i class="fa fa-money text-info"></i><span class="<?php if($title == 'Pemodal') echo 'text-success text-uppercase font-bold' ?>"> Pemodal</span></a></li>
                                        <li><a href="<?php echo site_url('project/inhouse') ?>"> <i class="fa fa-home text-info"></i><span class="<?php if($title == 'Inhouse') echo 'text-success text-uppercase font-bold' ?>"> Inhouse</span></a></li>
                                        <li><a href="<?php echo site_url('project/subkon') ?>"> <i class="fa fa-bank text-warning"></i><span class="<?php if($title == 'Subkon') echo 'text-success text-uppercase font-bold' ?>"> Subkon</span></a></li>
                                        <li><a href="<?php echo site_url('project/anomali') ?>"> <i class="fa fa-bomb text-danger"></i><span class="<?php if($title == 'Anomali') echo 'text-success text-uppercase font-bold' ?>"> Anomali</span></a></li>
                                    </p>
                                    <p>
                                        <li><a href="<?php echo site_url('project/pencarian') ?>"> <i class="fa fa-search text-info"></i><span class="<?php if($title == 'Pencarian') echo 'text-uppercase font-bold text-info' ?>"> Pencarian</span></a></li>
                                        <!--li><a href="<?php echo site_url('project/export') ?>"> <i class="fa fa-download text-info"></i><span class="<?php if($title == 'Export') echo 'text-uppercase font-bold text-info' ?>"> Export Data</span></a></li-->
                                    </p>
                                </ul>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        

                    </div>
                </div>
            
                <!----------------------------------------------------------------------------------------------------------------------------------->

                <div class="col-lg-10 animated fadeInUp">
                    


                    
                   