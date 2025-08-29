<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Admin extends MX_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('form');
		$this->load->helper('url');

		$this->load->library('session');
		$this->load->library('email');
		$this->load->database();
		$this->load->library('form_validation');
		$this->load->library('pagination');
		// $this->load->library('pdf');
		$check_session = $this->session->userdata('logged_in');
		$this->load->helper('cookie');
		$this->load->helper('string');
		$this->load->library('encrypt');
		$this->load->library('user_agent');
		date_default_timezone_set("Asia/Kolkata");
		$this->load->model('admin/admin_model');

	}

	// public $am_api_url = "http://localhost/warehouse/admin/approved_vendors/";
	// private $iv = 'xFtdUPxqP3dfGeRv'; 
	// private $key = 'm2oRqUhKsTxCssQw'; 

	public function index()
	{
        $data['stat'] = $this->admin_model->get_states();
		$data['city'] = $this->admin_model->get_city_details();

		$this->template->set_master_template('../../themes/' . $this->config->item("active_template") . '/landing_template_login.php');
		$this->template->write_view('content', 'admin/index');
		$this->template->render();
	}
	public function register()
	{

		$data['stat'] = $this->admin_model->get_states();
		$data['city'] = $this->admin_model->get_city_details();

		// $this->template->set_master_template('../../themes/' . $this->config->item("active_template") . '/landing_template_login.php');
		// $this->template->write_view('content', 'admin/register', $data);
		// $this->template->render();

		// Directly load the view without master template
		$this->load->view('admin/register', $data);
	}
	public function register_certificate()
	{

		$data['stat'] = $this->admin_model->get_states();
		$this->template->set_master_template('../../themes/' . $this->config->item("active_template") . '/landing_template_login.php');
		$this->template->write_view('content', 'admin/register_certificate', $data);
		$this->template->render();
	}
	public function survey_report()
	{

		$data['stat'] = $this->admin_model->get_states();
		$this->template->set_master_template('../../themes/' . $this->config->item("active_template") . '/landing_template_login.php');
		$this->template->write_view('content', 'admin/survey_report', $data);
		$this->template->render();
	}

	public function get_cities()
	{

		$CCstate = $this->input->post('CCstate');
		$man_array = $this->admin_model->get_city_details($CCstate);
		//echo "<pre>"; print_r($man_array);

		$man_select = '<option value="0">Select Option</option>';

		if (isset($man_array) && !empty($man_array)) {
			foreach ($man_array as $val) {
				$man_select = $man_select . "<option value='" . $val['cid'] . "~" . $val['c_name'] . "'>" . $val['c_name'] . "</option>";
			}

		}

		// $man_select=$man_select.'</select><span id="report_mgr_err"></span>';
		echo $man_select;
	}
	public function get_cities_details()
	{

		$CCstate = $this->input->post('CCstate');
		$man_array = $this->admin_model->get_city_details($CCstate);
		//echo "<pre>"; print_r($man_array);

		$man_select = '<option value="0">Select Option</option>';

		if (isset($man_array) && !empty($man_array)) {
			foreach ($man_array as $val) {
				$man_select = $man_select . "<option value='" . $val['cid'] . "'>" . $val['c_name'] . "</option>";
			}

		}

		// $man_select=$man_select.'</select><span id="report_mgr_err"></span>';
		echo $man_select;
	}

	public function get_center_data()
	{
		$city_id = $this->input->post('CCcity');

		$this->load->model('admin_model'); // Correct model name
		$master = $this->admin_model->getCentersByCity($city_id);

		$output = '<option value="0">Select Center</option>'; // Optional default

		foreach ($master as $mas) {
			$output .= '<option value="' . $mas['s_no'] . '">(' . $mas['new_code'] . ') - ' . $mas['building_name'] . '</option>';
		}

		echo $output;
	}

	public function get_exam_center_data()
	{

		$CCcity = $this->input->post('CCcity');
		// echo "<pre>"; print_r($CCcity); exit;
		$CCcitydet = explode("~", $CCcity);
		$ccid = $CCcitydet[0];
		$cname = $CCcitydet[1];

		$man_array = $this->admin_model->get_exam_center_details($ccid);
		// echo "<pre>"; print_r($man_array); exit;

		$man_select = '<option value="0">Select Option</option>';

		if (isset($man_array) && !empty($man_array)) {
			foreach ($man_array as $val) {
				$man_select = $man_select . "<option value='" . $val['cnid'] . "~" . $val['center_name'] . "'>(" . $val['center_code'] . ") - " . $val['center_name'] . " - " . $val['center_address'] . "</option>";
			}

		}

		// $man_select=$man_select.'</select><span id="report_mgr_err"></span>';
		echo $man_select;
	}



	
	// public function user_check()
	// {

	// 	$inps = $this->input->post();
	// 	// echo "<pre>HELLO"; print_r($inps); exit;

	// 	$username = $inps['username'];
	// 	$yourpassword = $inps['password'];
	// 	// echo "<pre>HELLO"; print_r($yourpassword); //exit;
	// 	// echo "<pre>HELLO"; print_r(md5($yourpassword)); 
	// 	if ($username != "") {

	// 		$this->db->select('cr.*');
	// 		$this->db->where('cr.username', $username);
	// 		$this->db->where('cr.password', $yourpassword);
	// 		$this->db->where('cr.status', 1);

	// 		$userquery = $this->db->get('users as cr')->result_array();

	// 		echo"<pre>name";print_r($userquery);
	// 		// echo $this->db->last_query(); exit;

	// 		if (!empty($userquery)) {
	// 			$data = array('username' => $inps['name'], 'password' => $inps['passwd']);
	// 			// echo "<pre>HELLO"; print_r($data);exit;
	// 			// $this->session->set_userdata('logged_in', $user_array);
	// 			// $userdata = $this->session->userdata('logged_in');
	// 		// 	//echo"<pre>sess";print_r($employee_det);


	// 		// 	redirect($this->config->item('base_url') . 'admin/dashboard');


	// 		// } else {

	// 			$this->session->set_flashdata('err', 'Invalid Login Credentials..!');
	// 			redirect($this->config->item('base_url') . 'admin/index');


	// 		}

	// 	}
	// 	$this->template->set_master_template('../../themes/' . $this->config->item("active_template") . '/landing_template_login.php');
	// 	$this->template->write_view('content', 'admin/index');
	// 	$this->template->render();

	// } 

	public function user_check()
	{
		// Get POST values from the form
		$username = $this->input->post('name', TRUE);   
		$password = md5($this->input->post('passwd', TRUE)); 

		// Validate input
		if (empty($username) || empty($password)) {
			$this->session->set_flashdata('err', 'Username and Password are required!');
			redirect(base_url('admin/index'));
			return;
		}

		// Query the database for matching user
		$this->db->select('*');
		$this->db->from('users');
		$this->db->where('username', $username);
		$this->db->where('password', $password); 
		$this->db->where('status', 1);

		$user = $this->db->get()->row_array();

		if (!empty($user)) {
			// Login success → store session
			$this->session->set_userdata([
				'logged_in' => TRUE,
				'username'  => $user['username'],
				'user_id'   => $user['id']
			]);

			// Directly go to Dashboard page
			redirect(base_url('admin/dashboard'));
		} else {
			// Login failed
			$this->session->set_flashdata('err', 'Invalid Login Credentials!');
			redirect(base_url('admin/index'));
		}
	}

	
     public function dashboard()
	 {
                //  echo "<pre>HELLO"; print_r("hiii");exit;		
		        $data['cty'] = $this->admin_model->get_citiescount();
				$data['center'] = $this->admin_model->get_centerscount();
				$data['reg'] = $this->admin_model->get_registercount();
				$data['submitted_centers'] = $this->admin_model->get_register_count();

                //  echo "<pre>HELLO"; print_r($data['cty']);exit;	
                //  echo "<pre>HELLO"; print_r($data['reg']);exit;		


				$this->template->write_view('content', 'admin/zonedashboard', $data);
				$this->template->render();
                

	 }

	public function logout()
	{
		if ($this->session->userdata('logged_in')) {
			$evendor_det = $this->session->userdata('logged_in');

			$this->session->unset_userdata('logged_in');

			redirect($this->config->item('base_url') . 'admin/index');
		} else {
			redirect($this->config->item('base_url') . 'admin/index');
		}
	}




	public function add_reg_data()
	{
		$data['stat'] = $this->admin_model->get_states();
		$data['city'] = $this->admin_model->get_city_details();
		if ($this->input->post()) {
			$inps = $this->input->post();
			// echo "<pre>"; print_r($inps);exit;
              
			// State, City, Center
			$state_name = $inps['state_name'];
			$city_data = explode("~", $inps['city_name']);
			$city_id = $city_data[0];
			$city_name = $city_data[1];

			$center_data = explode("~", $inps['center_name']);
			$center_id = $center_data[0];
			$center_name = $center_data[1];

			if (isset($_FILES['exampleInputPhoto']) && !empty($_FILES['exampleInputPhoto']['name'])) {

				$ran_no = rand(999, 9999);
				$this->load->helper('text');

				$config1['upload_path'] = './uploads';
				$config1['allowed_types'] = '*'; 
				$config1['max_size'] = '200000'; 
				$config1['overwrite'] = false; 
				$config1['file_name'] = "TET_" . $ran_no; // Set the filename here

				$this->load->library('upload', $config1);
				$this->upload->initialize($config1);
				if (!$this->upload->do_upload('exampleInputPhoto')) {
					// $folder_n = 'TET_' . $ran_no;
					// $upload_files = $_FILES;
					// Handle upload error
					$error = $this->upload->display_errors();
					// Log or display error as needed
				} else {
					// Upload successful
					$upload_data = $this->upload->data();
					$inputUserADfile = $upload_data['file_name']; // This will be the renamed file
                       
				}
			}


			// Data to insert
			$data = array('exam_date' => $inps['exampledate'], 'session' => $inps['work_session'], 'state_name' => $inps['state_name'], 'city_name' => $inps['CCcity'], 'centre_name' => $inps['CCcenter'], 'name' => $inps['exampleInputName'], 'mobile_number' => $inps['exampleInputNumber'], 'upload' => $inputUserADfile);
			// echo "<pre>nam"; print_r($data); exit;			

			// Insert into DB
			$inserted = $this->db->insert('user_form', $data);
			if ($inserted) {
				$this->session->set_flashdata('true', 'Registration submitted successfully!');
			} else {
				$this->session->set_flashdata('err', 'Failed to submit registration. Try again.');
			}
			redirect(base_url('admin/register'));
		} else {
			$this->template->write_view('content', 'admin/index');
			$this->template->render();
		}
	}


	public function reports()
	{

		 $inputs = $this->input->post();
			// echo "<pre>"; print_r($inputs); exit;	
			if (isset($inputs) && !empty($inputs)) {
				$data['filters'] = $inputs;
				$data['user_rep'] = $this->admin_model->get_reports($inputs);
				$data['city'] = $this->admin_model->get_city_details();

		//    echo "<pre>"; print_r($data['user_rep']);exit;
		// $this->load->view('admin/reports', $data);
	
			$this->template->write_view('content', 'admin/reports', $data);
			$this->template->render();
	 }
	 else{
		$inputs ="";
		$data['user_rep'] = $this->admin_model->get_reports($inputs);
		$data['city'] = $this->admin_model->get_city_details();

		$this->template->write_view('content', 'admin/reports', $data);
		$this->template->render();
        
	 }

	}



	public function get_center_datas()
		{
			$city_id = $this->input->post('c_id');
			//  echo "<pre>" ; print_r( $city_id); exit;
			$this->load->model('admin_model'); // Correct model name
			$master = $this->admin_model->getCentersByCity($city_id);

			$output = '<option value="0">Select Center</option>'; // Optional default

			foreach ($master as $mas) {
				$output .= '<option value="' . $mas['s_no'] . '">(' . $mas['new_code'] . ') - ' . $mas['building_name'] . '</option>';
			}

			echo $output;
		}


	public function pending_export()
	{
		

		
			$this->load->model('admin/admin_model');
			$data['reg'] = $this->admin_model->get_pending_export();
			// echo "<pre>"; print_r($data['emps']); exit;
			$this->load->library('excel');

			$this->excel->setActiveSheetIndex(0);
			$this->excel->getActiveSheet()->setTitle("Employee List");

			$this->excel->getActiveSheet()->setCellValue('A1', 'S.No');
			$this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('B1', ' c_name');
			$this->excel->getActiveSheet()->getStyle('B1')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('C1', 'c_code');
			$this->excel->getActiveSheet()->getStyle('C1')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('D1', 'building_name');
			$this->excel->getActiveSheet()->getStyle('D1')->getFont()->setBold(true);

			$i = 2;
			foreach ($data['reg'] as $val) {
				$sn = $i - 1;

				$this->excel->getActiveSheet()->setCellValue('A' . $i, $sn);
				$this->excel->getActiveSheet()->setCellValue('B' . $i, $val['c_name']);
				$this->excel->getActiveSheet()->setCellValue('C' . $i, $val['c_code']);
				$this->excel->getActiveSheet()->setCellValue('D' . $i, $val['building_name']);
				

				$i++;

			}

			$filename = "Pending List Export_" . date("Y-m-d") . ".xls";
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment;filename="' . $filename . '"');
			header('Cache-Control: max-age=0');
			$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');
			$objWriter->save('php://output');
			// exit;

		
			// $this->session->set_flashdata('err', 'Invalid Session.Please Login Again..!!');
			redirect($this->config->item('base_url') . 'admin/index');
	}

	

} //Main Class