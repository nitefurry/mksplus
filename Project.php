<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        //$this->load->model('users_model');
        //$this->load->model('setting_model');

    }

	public function index()
	{
		$login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Dashboard';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        //$data['query_oversla'] = $query_oversla= $this->usermgt_model->getrequest_oversla();

		//$this->tesi($data);
        //die();
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_index_view', $data);
		$this->load->view('table/footer_view', $data);
    
	}

    public function initiation()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Initiation';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        $data['projects_init_thismonth'] = $projects_init_thismonth = $this->project_model->getprojects_init_thismonth();
        $data['countprojects_init_thismonth'] = $this->project_model->countprojects_init_thismonth();

		//$this->tesi($data);
        //die();
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_initiation_view', $data);
		$this->load->view('table/footer_view', $data);
    
    }

    public function progress()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Progress';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        $data['getprojects_in_progress'] = $getprojects_in_progress = $this->project_model->getprojects_in_progress();
        $data['countprojects_in_progress'] = $this->project_model->countprojects_in_progress();

		//$this->tesi($data);
        //die();
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_progress_view', $data);
		$this->load->view('table/footer_view', $data);
    
    }

    public function closed()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Closed';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        $data['getprojects_closed_thismonth'] = $getprojects_closed_thismonth = $this->project_model->getprojects_closed_thismonth();
        $data['countprojects_closed_thismonth'] = $this->project_model->countprojects_closed_thismonth();
		//$this->tesi($data);
        //die();
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_closed_view', $data);
		$this->load->view('table/footer_view', $data);
    
    }

    public function pemodal()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Pemodal';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        $data['project_pemodal'] = $project_pemodal= $this->project_model->getprojects_pemodal();
        $data['countprojects_pemodal'] = $this->project_model->countprojects_pemodal();

		//$this->tesi($data);
        //die();
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_pemodal_view', $data);
		$this->load->view('table/footer_view', $data);
    
    }

    public function inhouse()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Inhouse';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        $data['project_inhouse'] = $project_inhouse= $this->project_model->getprojects_inhouse();
        $data['countprojects_inhouse'] = $this->project_model->countprojects_inhouse();

		//$this->tesi($data);
        //die();
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_inhouse_view', $data);
		$this->load->view('table/footer_view', $data);
    
    }

    public function subkon()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Subkon';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        $data['project_subkon'] = $project_subkon= $this->project_model->getprojects_subkon();
        $data['countprojects_subkon'] = $this->project_model->countprojects_subkon();

		//$this->tesi($data);
        //die();
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_subkon_view', $data);
		$this->load->view('table/footer_view', $data);
    
    }

    public function anomali()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Anomali';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        $data['project_anomali'] = $project_anomali= $this->project_model->getprojects_anomali();
        $data['countprojects_anomali'] = $this->project_model->countprojects_anomali();

		//$this->tesi($data);
        //die();
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_anomali_view', $data);
		$this->load->view('table/footer_view', $data);
    
    }

    public function pencarian()
	{
		$login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Pencarian';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        //Search text
        $search_text = "*";

        if($this->input->post('submit') != NULL ){

			if($this->input->post('search') == NULL){
				$search_text = "*";
            	$this->session->set_userdata(array("search"=>$search_text));
			} else {
				$search_text = $this->input->post('search');
            	$this->session->set_userdata(array("search"=>$search_text));
			}

        }else{

            $search_text = "*";
            $this->session->set_userdata(array("search"=>$search_text));
        }

        //$this->tesi($data);
        //die();

        $data['search_result'] = $search_result = $this->project_model->searchProject($search_text);
        
        $this->load->view('table/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_pencarian_view', $data);
		$this->load->view('table/footer_view', $data);
    
	}

    public function detail()
	{
		$login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Detail';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

		// ambil data
        $data['kode_so'] = $kode_so = $this->uri->segment(3);
        $data['query_libmilestone'] = $query_libmilestone = $this->project_model->getlibrary_milestone();
        $data['query_accproyek'] = $query_accproyek = $this->project_model->getaccproyek($kode_so);
		$data['query_accpesjul'] = $query_pesjul = $this->project_model->getaccpesjul($kode_so);
		$data['query_accfakjul'] = $query_fakjul = $this->project_model->getaccfakjul($kode_so);
        $data['query_accpesbel'] = $query_pesbel = $this->project_model->getaccpesbel($kode_so);
        $data['query_accfakbel'] = $query_fakbel = $this->project_model->getaccfakbel($kode_so);
        $data['query_accbebanops'] = $query_besanops = $this->project_model->getaccbebanops($kode_so);

        $data['query_accpesjul_sum'] = $query_pesjul_sum = $this->project_model->countaccpesjul($kode_so);
        $data['query_accpesbel_sum'] = $query_pesbel_sum = $this->project_model->countaccpesbel($kode_so);
        $data['query_accfakbel_sum'] = $query_fakbel_sum = $this->project_model->countaccfakbel($kode_so);
        $data['query_accfakbel_material_sum'] = $query_fakbel_material_sum = $this->project_model->countaccfakbel_material($kode_so);
        $data['query_accfakbel_jasa_sum'] = $query_fakbel_jasa_sum = $this->project_model->countaccfakbel_jasa($kode_so);
        $data['query_accbebanops_sum'] = $query_besanops_sum = $this->project_model->countaccbebanops($kode_so);

        $data['query_rab'] = $query_rab = $this->project_model->gettracker_rab($kode_so);

        $data['query_trackermks'] = $query_trackermks = $this->project_model->gettrackermks($kode_so);
        $data['query_trackermilestone'] = $query_trackermilestone = $this->project_model->gettrackermilestone($kode_so);
        $data['query_trackermilestone_top3'] = $query_trackermilestone_top3 = $this->project_model->gettrackermilestone_top3($kode_so);
        $data['query_trackernotes'] = $query_trackernotes = $this->project_model->gettrackernotes($kode_so);

        $data['query_proactivities_top1'] = $query_proactivities_top1 = $this->project_model->getproactivities_top1($kode_so);
        $data['query_proactivities_top3'] = $query_proactivities_top3 = $this->project_model->getproactivities_top3($kode_so);
        $data['query_proactivities_all'] = $query_proactivities_all = $this->project_model->getproactivities_all($kode_so);


        //$data['accproyek'] = $accproyek = $query_accproyek->row();
		
        //$this->tesi($data);
        //die();

        $this->load->view('form/header_view', $data);
		$this->load->view('menu_view', $data);
		$this->load->view('project/project_detail_view', $data);
		$this->load->view('form/footer_view', $data);
    
	}

    public function input_rab()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Input RAB';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        // ambil data
        $data['kode_so'] = $kode_so = $this->uri->segment(3);
        $data['no_proyek'] = $no_proyek = $this->project_model->getaccproyek($kode_so)->row()->accpro_noproyek;
        $data['kode_user'] = $kode_user = $login['kode_user'];
        $data['creator'] = $creator = $login['nama_lengkap'];

        $this->form_validation->set_rules('phs', 'phs', 'required');
        $this->form_validation->set_rules('hpp_material', 'hpp_material', 'required');
        $this->form_validation->set_rules('hpp_jasa', 'hpp_jasa', 'required');
        $this->form_validation->set_rules('beban_ops', 'beban_ops', 'required');
        
        if(!$this->input->post('submit'))
        {
            redirect('project/detail/'.$kode_so);
            
        } else {
            if ($this->form_validation->run())
            {
				$phs = $this->input->post('phs');
                $hpp_material = $this->input->post('hpp_material');
                $hpp_jasa = $this->input->post('hpp_jasa');
                $beban_ops = $this->input->post('beban_ops');

                //this->tesi($data);
                //die();
                
                $this->project_model->insert_rab($no_proyek, $kode_so, $phs, $hpp_material, $hpp_jasa, $beban_ops, $kode_user, $creator);

                // To Halaman Detail View  
				$this->session->set_flashdata('sukses', 'Data Berhasil Di Tambahkan !');              
				redirect('project/detail/'.$kode_so);
 
            } else {

                redirect('project/detail/'.$kode_so);
            }
        }
    }

    public function update_rab()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Update RAB';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        // ambil data
        $data['kode_so'] = $kode_so = $this->uri->segment(3);
        $data['no_proyek'] = $no_proyek = $this->project_model->getaccproyek($kode_so)->row()->accpro_noproyek;
        $data['kode_user'] = $kode_user = $login['kode_user'];
        $data['editor'] = $editor = $login['nama_lengkap'];

        $this->form_validation->set_rules('phs', 'phs', 'required');
        $this->form_validation->set_rules('hpp_material', 'hpp_material', 'required');
        $this->form_validation->set_rules('hpp_jasa', 'hpp_jasa', 'required');
        $this->form_validation->set_rules('beban_ops', 'beban_ops', 'required');
        
        if(!$this->input->post('submit'))
        {
            redirect('project/detail/'.$kode_so);
            
        } else {
            if ($this->form_validation->run())
            {
				$data['phs'] = $phs = $this->input->post('phs');
                $data['hpp_material'] = $hpp_material = $this->input->post('hpp_material');
                $data['hpp_jasa'] = $hpp_jasa = $this->input->post('hpp_jasa');
                $data['beban_ops'] = $beban_ops = $this->input->post('beban_ops');

                //$this->tesi($data);
                //die();
                
                $this->project_model->update_rab($kode_so, $phs, $hpp_material, $hpp_jasa, $beban_ops, $kode_user, $editor);

                // To Halaman Detail View  
				$this->session->set_flashdata('sukses', 'Data Berhasil Di Tambahkan !');              
				redirect('project/detail/'.$kode_so);
 
            } else {

                redirect('project/detail/'.$kode_so);
            }
        }
    }

    public function update_milestone()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Update Milestone';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        // ambil data
        $data['kode_so'] = $kode_so = $this->uri->segment(3);
        $data['no_proyek'] = $no_proyek = $this->project_model->getaccproyek($kode_so)->row()->accpro_noproyek;
        $data['kode_user'] = $kode_user = $login['kode_user'];
        $data['creator'] = $creator = $login['nama_lengkap'];

        $this->form_validation->set_rules('select_milestone', 'select_milestone', 'required');
        
        if(!$this->input->post('submit'))
        {
            redirect('project/detail/'.$kode_so);
            
        } else {
            if ($this->form_validation->run())
            {
				$data_milestone = explode(';', $this->input->post('select_milestone'));
                $data['id_num'] = $id_num = $data_milestone[0];
                $data['skala'] = $skala = $data_milestone[1];
                $data['milestone'] = $milestone = $data_milestone[2];
                $data['status'] = $status = $data_milestone[3];

                //this->tesi($data);
                //die();
                
                $this->project_model->insert_milestone($no_proyek, $kode_so, $id_num, $skala, $milestone, $kode_user, $creator);
                $this->project_model->update_tracker_milestone($kode_so, $id_num, $skala, $status, $milestone);

                // To Halaman Detail View  
				$this->session->set_flashdata('sukses', 'Data Berhasil Di Tambahkan !');              
				redirect('project/detail/'.$kode_so);
 
            } else {

                redirect('project/detail/'.$kode_so);
            }
        }
    }

    public function update_survey()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Update Survey';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        // ambil data
        $data['kode_so'] = $kode_so = $this->uri->segment(3);
        $data['no_proyek'] = $no_proyek = $this->project_model->getaccproyek($kode_so)->row()->accpro_noproyek;
        $data['kode_user'] = $kode_user = $login['kode_user'];
        $data['editor'] = $editor = $login['nama_lengkap'];

        $this->form_validation->set_rules('phs', 'phs', 'required');
        $this->form_validation->set_rules('hpp_material', 'hpp_material', 'required');
        $this->form_validation->set_rules('hpp_jasa', 'hpp_jasa', 'required');
        $this->form_validation->set_rules('beban_ops', 'beban_ops', 'required');
        
        if(!$this->input->post('submit'))
        {
            redirect('project/detail/'.$kode_so);
            
        } else {
            if ($this->form_validation->run())
            {
				$data['phs'] = $phs = $this->input->post('phs');
                $data['hpp_material'] = $hpp_material = $this->input->post('hpp_material');
                $data['hpp_jasa'] = $hpp_jasa = $this->input->post('hpp_jasa');
                $data['beban_ops'] = $beban_ops = $this->input->post('beban_ops');

                //$this->tesi($data);
                //die();
                
                $this->project_model->update_rab($kode_so, $phs, $hpp_material, $hpp_jasa, $beban_ops, $kode_user, $editor);

                // To Halaman Detail View  
				$this->session->set_flashdata('sukses', 'Data Berhasil Di Tambahkan !');              
				redirect('project/detail/'.$kode_so);
 
            } else {

                redirect('project/detail/'.$kode_so);
            }
        }
    }

    public function update_mos()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Update MOS';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        // ambil data
        $data['kode_so'] = $kode_so = $this->uri->segment(3);
        $data['no_proyek'] = $no_proyek = $this->project_model->getaccproyek($kode_so)->row()->accpro_noproyek;
        $data['kode_user'] = $kode_user = $login['kode_user'];
        $data['editor'] = $editor = $login['nama_lengkap'];

        $this->form_validation->set_rules('phs', 'phs', 'required');
        $this->form_validation->set_rules('hpp_material', 'hpp_material', 'required');
        $this->form_validation->set_rules('hpp_jasa', 'hpp_jasa', 'required');
        $this->form_validation->set_rules('beban_ops', 'beban_ops', 'required');
        
        if(!$this->input->post('submit'))
        {
            redirect('project/detail/'.$kode_so);
            
        } else {
            if ($this->form_validation->run())
            {
				$data['phs'] = $phs = $this->input->post('phs');
                $data['hpp_material'] = $hpp_material = $this->input->post('hpp_material');
                $data['hpp_jasa'] = $hpp_jasa = $this->input->post('hpp_jasa');
                $data['beban_ops'] = $beban_ops = $this->input->post('beban_ops');

                //$this->tesi($data);
                //die();
                
                $this->project_model->update_rab($kode_so, $phs, $hpp_material, $hpp_jasa, $beban_ops, $kode_user, $editor);

                // To Halaman Detail View  
				$this->session->set_flashdata('sukses', 'Data Berhasil Di Tambahkan !');              
				redirect('project/detail/'.$kode_so);
 
            } else {

                redirect('project/detail/'.$kode_so);
            }
        }
    }

    public function update_imp()
    {
        $login = $this->check_login();
		$data['login'] = $login;
		$data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Update Implementasi';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);

        // ambil data
        $data['kode_so'] = $kode_so = $this->uri->segment(3);
        $data['no_proyek'] = $no_proyek = $this->project_model->getaccproyek($kode_so)->row()->accpro_noproyek;
        $data['kode_user'] = $kode_user = $login['kode_user'];
        $data['editor'] = $editor = $login['nama_lengkap'];

        $this->form_validation->set_rules('phs', 'phs', 'required');
        $this->form_validation->set_rules('hpp_material', 'hpp_material', 'required');
        $this->form_validation->set_rules('hpp_jasa', 'hpp_jasa', 'required');
        $this->form_validation->set_rules('beban_ops', 'beban_ops', 'required');
        
        if(!$this->input->post('submit'))
        {
            redirect('project/detail/'.$kode_so);
            
        } else {
            if ($this->form_validation->run())
            {
				$data['phs'] = $phs = $this->input->post('phs');
                $data['hpp_material'] = $hpp_material = $this->input->post('hpp_material');
                $data['hpp_jasa'] = $hpp_jasa = $this->input->post('hpp_jasa');
                $data['beban_ops'] = $beban_ops = $this->input->post('beban_ops');

                //$this->tesi($data);
                //die();
                
                $this->project_model->update_rab($kode_so, $phs, $hpp_material, $hpp_jasa, $beban_ops, $kode_user, $editor);

                // To Halaman Detail View  
				$this->session->set_flashdata('sukses', 'Data Berhasil Di Tambahkan !');              
				redirect('project/detail/'.$kode_so);
 
            } else {

                redirect('project/detail/'.$kode_so);
            }
        }
    }

    public function sync_so()
    {
		$login = $this->check_login();
        $data['login'] = $login;
        $data['aktif'] = $aktif = 'project';
        $data['title'] = $title = 'Sync SO';

		// Add Activity
		$query_max_activity= $this->users_model->get_max_activity();
        $kode_aktifitas = $query_max_activity->row()->max+1;
        $data['url'] = $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $data['url_seg1'] = $url_seg1 = $this->uri->segment(1);
        $data['url_seg2'] = $url_seg2 = $this->uri->segment(2);
        $data['url_seg3'] = $url_seg3 = $this->uri->segment(3);
        $this->users_model->add_activity($kode_aktifitas, $login['kode_user'], $login['username'], $aktif, $title, $url, $url_seg1, $url_seg2, $url_seg3);
        
        $sync_so = $this->project_model->sync_acc_proyek_insert();
        $sync_so = $this->project_model->sync_acc_proyek_update();
        $sync_so = $this->project_model->sync_acc_pesjul_insert();
        $sync_so = $this->project_model->sync_acc_pesjul_update();
        $sync_so = $this->project_model->sync_acc_fakjul_insert();
        $sync_so = $this->project_model->sync_acc_fakjul_update();
        $sync_so = $this->project_model->sync_acc_pesbel_insert();
        $sync_so = $this->project_model->sync_acc_pesbel_update();
        $sync_so = $this->project_model->sync_acc_fakbel_insert();
        $sync_so = $this->project_model->sync_acc_fakbel_update();
        $sync_so = $this->project_model->sync_acc_bebanops_insert();
        $sync_so = $this->project_model->sync_acc_bebanops_update();
        $sync_so = $this->project_model->sync_acc_tracker_mks_insert();
        $sync_so = $this->project_model->sync_acc_tracker_mks_update();
        $sync_so = $this->project_model->sync_acc_tracker_budgeting_insert();

        //$this->tesi($data);
        //die();

        return redirect($home); 

	}

    public function lasturl()
    {
		$login = $this->check_login();
        $data['login'] = $login;

		$kode_user = $login['kode_user'];
		$query_top2_url= $this->users_model->get_top2_url($kode_user);
        $data['last_url'] = $last_url = $query_top2_url->row(1)->url;
	
		return redirect($last_url); 

		//$this->tesi($data);
        //die();
	}

    public function check_login()
    {
		if(!$this->session->userdata('kode_user'))
        {
            $this->session->set_userdata('lastUrl',current_url());
            redirect('login'); 
        }

        $this->kode_user = $this->session->userdata('kode_user');
		$this->username = $this->session->userdata('username');
		$this->nama_lengkap = $this->session->userdata('nama_lengkap');
		$this->npp = $this->session->userdata('npp');
		$this->jenjab_sekarang = $this->session->userdata('jenjab_sekarang');
        $this->unit = $this->session->userdata('unit');
		$this->posisi = $this->session->userdata('posisi');
        $this->kode_user_amgr = $this->session->userdata('kode_user_amgr');
        $this->kode_user_mgr = $this->session->userdata('kode_user_mgr');
        $this->kode_user_avp = $this->session->userdata('kode_user_avp');
        $this->level_akses = $this->session->userdata('level_akses');
        $this->keterangan_akses = $this->session->userdata('keterangan_akses');
        $this->file_name = $this->session->userdata('file_name');
        $this->full_path = $this->session->userdata('full_path');
       

        $data['kode_user'] = $this->kode_user;
        $data['username'] = $this->username;
        $data['nama_lengkap'] = $this->nama_lengkap;
		$data['npp'] = $this->npp;
		$data['jenjab_sekarang'] = $this->jenjab_sekarang;
        $data['unit'] = $this->unit;
        $data['posisi'] = $this->posisi;
        $data['kode_user_amgr'] = $this->kode_user_amgr;
        $data['kode_user_mgr'] = $this->kode_user_mgr;
        $data['level_akses'] = $this->level_akses;
        $data['keterangan_akses'] = $this->keterangan_akses;
        $data['file_name'] = $this->file_name;
        $data['full_path'] = $this->full_path;
        
		$data['last_login'] = (!$this->session->userdata('last_login'))?" ":$this->session->userdata('last_login');
        $data['message'] = $this->session->flashdata('message');
        $data['error'] = $this->session->flashdata('error');
        return $data;
    }

	function tesi($data)
    {
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }
}
