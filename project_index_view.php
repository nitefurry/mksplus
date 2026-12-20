        <div class="wrapper wrapper-content">
            
            <?php include 'application/views/project/project_quicknav_view.php';?>
            
            <hr>
                
            <!----------------------------------------------------------------------------------------------------------------------------------->

            <div class="container">
                <div class="row justify-content-md-center animated fadeInUp">
                    <div class="col-lg-10">
                        <h2 class="text-center m">
                            Main Menu
                        </h2>
                    </div>
                </div>
                
                <div class="row animated fadeInUp">
                    <div class="col-lg-12 text-center">
                        
                        <div class="row btn-group">
                            <div class="text-center">
                                <a href="<?php echo site_url('project/initiation') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-download text-danger"></i></button>
                                </a>
                                <p class="stats-label text-center">Initiation</p>
                            </div>
                            <div class="text-center">
                                <a href="<?php echo site_url('project/progress') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-spinner text-warning"></i></button>
                                </a>
                                <p class="stats-label text-center">PIP</p>
                            </div>
                            <div class="text-center">
                                <a href="<?php echo site_url('project/closed') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-check-square-o text-navy"></i></button>
                                </a>
                                <p class="stats-label text-center">Closed</p>
                            </div>
                            <div class="text-center">
                                <a href="<?php echo site_url('project/pemodal') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-money text-info"></i></button>
                                </a>
                                <p class="stats-label text-center">Pemodal</p>
                            </div>
                            <div class="text-center">
                                <a href="<?php echo site_url('project/inhouse') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-home text-info"></i></button>
                                </a>
                                <p class="stats-label text-center">Inhouse</p>
                            </div>
                            <div class="text-center">
                                <a href="<?php echo site_url('project/subkon') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-bank text-warning"></i></button>
                                </a>
                                <p class="stats-label text-center">Subkon</p>
                            </div>
                            <div class="text-center">
                                <a href="<?php echo site_url('project/anomali') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-bomb text-danger"></i></button>
                                </a>
                                <p class="stats-label text-center">Anomali</p>
                            </div>
                            <div class="text-center" style="<?php if($login['level_akses'] == '0') {echo "";} else {echo "display: none";} ?>">
                                <a href="<?php echo site_url('user/data') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-group text-muted"></i></button>
                                </a>
                                <p class="stats-label text-center">User</p>
                            </div>
                            <div class="text-center" style="<?php if($login['level_akses'] == '0') {echo "";} else {echo "display: none";} ?>">
                                <a href="<?php echo site_url('settings') ?>">
                                    <button class="btn btn-info  dim btn-large-dim btn-outline" type="button"><i class="fa fa-gears text-muted"></i></button>
                                </a>
                                <p class="stats-label text-center">Settings</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>