<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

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
 		
		$this->template->set_master_template('../../themes/'.$this->config->item("active_template").'/landing_template_login.php');
		$this->template->write_view('content', 'admin/index');
		$this->template->render();
	}
 public function register()
	{

		$data['stat'] = $this->admin_model->get_states();
		$this->template->set_master_template('../../themes/'.$this->config->item("active_template").'/landing_template_login.php');
		$this->template->write_view('content', 'admin/register', $data);
		$this->template->render();
	}
 
  public function get_cities(){
		
 		$CCstate=$this->input->post('CCstate');
		$man_array = $this->admin_model->get_city_details($CCstate);
		//echo "<pre>"; print_r($man_array);
		 
		$man_select='<option value="0">Select Option</option>';

		    if(isset($man_array) && !empty($man_array))
		    {
		      foreach($man_array as $val)
		      {
		        $man_select=$man_select."<option value='".$val['cid']."~".$val['c_name']."'>".$val['c_name']."</option>";
		      }
		        
		    }

		   // $man_select=$man_select.'</select><span id="report_mgr_err"></span>';
		    echo $man_select;
	}
  public function get_center_data(){
		
 		$CCcity=$this->input->post('CCcity');
 		  // echo "<pre>"; print_r($CCcity); exit;
 		$CCcitydet = explode("~", $CCcity);
 		$ccid = $CCcitydet[0];
 		$cname = $CCcitydet[1];

		$man_array = $this->admin_model->get_center_details($ccid);
		 // echo "<pre>"; print_r($man_array); exit;
		 
		$man_select='<option value="0">Select Option</option>';

		    if(isset($man_array) && !empty($man_array))
		    {
		      foreach($man_array as $val)
		      {
		        $man_select=$man_select."<option value='".$val['cnid']."~".$val['center_name']."'>(".$val['center_pincode'].") - ".$val['center_name']." - ".$val['center_address']."</option>";
		      }
		        
		    }

		   // $man_select=$man_select.'</select><span id="report_mgr_err"></span>';
		    echo $man_select;
	}

	public function check_center_data(){

		$CCcenter=$this->input->post('CCcenter');
 		 // echo "<pre>"; print_r($CCcenter); exit;
 		$CCcenterdet = explode("~", $CCcenter);
 		$cnid = $CCcenterdet[0];
 		$cname = $CCcenterdet[1];
 		// echo "<pre>cnid"; print_r($cnid); exit;
		$cen = $this->admin_model->checkcenter_details($cnid);
		echo $cen[0]['totcount'];
		 
	}
	public function add_reg_data(){

		$inps = $this->input->post();
	  // echo"<pre>inps";print_r($inps); //exit;
		if($this->input->post())
    	{

    		$CCcitydet = explode("~", $inps['CCcity']);
		 		$ccid = $CCcitydet[0];
		 		$cname = $CCcitydet[1]; 

    		$CCcenterdet = explode("~", $inps['CCcenter']);
		 		$cncid = $CCcenterdet[0];
		 		$centername = $CCcenterdet[1];

		 		

    		$this->db->select('cd.*');
				$this->db->where('cd.cnid',$cncid); 
 				$cen_details = $this->db->get('CenterSPOC_Details as cd')->num_rows();

 				if($cen_details>0){

 						 $this->session->set_flashdata('err', 'SPOC Details Already Submitted for this Center..!');
					   redirect($this->config->item('base_url').'admin/register');

 				} else {


 							if(isset($_FILES['exampleInputfile']) && !empty($_FILES['exampleInputfile']))
			          {
			          	 //echo"<pre>inside";print_r($trans_id); //exit;
			            $this->load->helper('text'); 
			            $config1['upload_path'] = './user_doc';
			            $config1['allowed_types'] = '*';
			            $config1['max_size']  = '200000';
			            $config1['overwrite'] = true;
			            $this->load->library('upload', $config1);
			            $this->upload->initialize($config1);
			           //echo "<pre>config1"; print_r($config1);
			            if(isset($_FILES) && !empty($_FILES))
			            {
			               $folder_n = "AAD_".$inps['exampleInputNumber'];
			              $upload_files = $_FILES;
			              //echo "<pre>upload_files"; print_r($upload_files);
			              if($upload_files['exampleInputfile']['tmp_name']!='')
			              {
			                $temp = explode('.',$upload_files['exampleInputfile']['name']);
			                $temp_cnt = count($temp)-1;
			                $upload_files['exampleInputfile']['name']=$folder_n.".".$temp[$temp_cnt];
			                $_FILES['exampleInputfile'] = array(
			                'name' => $upload_files['exampleInputfile']['name'],
			                'type' => $upload_files['exampleInputfile']['type'],
			                'tmp_name' => $upload_files['exampleInputfile']['tmp_name'],
			                'error' => $upload_files['exampleInputfile']['error'],
			                'size' => '2000000'
			                );
			 
			               $this->upload->do_upload('exampleInputfile');
						   $upload_kyc = $this->upload->data(); 

			              }
			            }
			 			$inputUserADfile = $upload_files['exampleInputfile']['name'];
			 			 //echo "<pre>nam"; print_r($upload_files['exampleInstallationFile']['name']);
			  			   //exit;
			        }
 							if(isset($_FILES['exampleInputPhoto']) && !empty($_FILES['exampleInputPhoto']))
			          {
			          	 //echo"<pre>inside";print_r($trans_id); //exit;
			            $this->load->helper('text'); 
			            $config1['upload_path'] = './user_img';
			            $config1['allowed_types'] = '*';
			            $config1['max_size']  = '200000';
			            $config1['overwrite'] = true;
			            $this->load->library('upload', $config1);
			            $this->upload->initialize($config1);
			           //echo "<pre>config1"; print_r($config1);
			            if(isset($_FILES) && !empty($_FILES))
			            {
			               $folder_n = "PIC_".$inps['exampleInputNumber'];
			              $upload_files = $_FILES;
			              //echo "<pre>upload_files"; print_r($upload_files);
			              if($upload_files['exampleInputPhoto']['tmp_name']!='')
			              {
			                $temp = explode('.',$upload_files['exampleInputPhoto']['name']);
			                $temp_cnt = count($temp)-1;
			                $upload_files['exampleInputPhoto']['name']=$folder_n.".".$temp[$temp_cnt];
			                $_FILES['exampleInputPhoto'] = array(
			                'name' => $upload_files['exampleInputPhoto']['name'],
			                'type' => $upload_files['exampleInputPhoto']['type'],
			                'tmp_name' => $upload_files['exampleInputPhoto']['tmp_name'],
			                'error' => $upload_files['exampleInputPhoto']['error'],
			                'size' => '2000000'
			                );
			 
			               $this->upload->do_upload('exampleInputPhoto');
						   $upload_kyc = $this->upload->data(); 

			              }
			            }
			 			$inputUserPICfile = $upload_files['exampleInputPhoto']['name'];
			 			 //echo "<pre>nam"; print_r($upload_files['exampleInstallationFile']['name']);
			  			   //exit;
			        }

			        	$data = array('sp_name' => $inps['exampleInputName'],'sp_mob_number' => $inps['exampleInputNumber'],'sp_email' => $inps['exampleInputEmail'],'sp_aadhar_no' => $inps['exampleInputAa'],'sp_aadhar_file' =>$inputUserADfile,'sp_usr_file' =>$inputUserPICfile,'sp_passwd' =>md5(substr($inps['exampleInputNumber'], 6)),'cnid' =>$cncid,'cid' =>$ccid,'role_type' =>1);  
								  // echo"<pre>"; print_r($data); exit; 
									$con_query=$this->db->insert('CenterSPOC_Details',$data);
		   	    			$conid = $this->db->insert_id();

						 		 if($con_query>0){ 
			 
							   		 $this->session->set_flashdata('true', 'Details submitted successfully. Our Team will Call you Shortly..!');
							   		 redirect($this->config->item('base_url').'admin/register');
							   		 //echo"success";exit;
							   		}
							   		else{
							   			
							   			$this->session->set_flashdata('err','Failed to Submit Details.Please try Again..!!');
							   			redirect($this->config->item('base_url').'admin/register');
							   			//echo"Failed";exit;
							   		}

 				}	
    	} else {


    		 $this->template->set_master_template('../../themes/'.$this->config->item("active_template").'/landing_template_login.php');
				$this->template->write_view('content', 'admin/register');
				$this->template->render();
    	}

	}

 public function user_check(){

 		$inps = $this->input->post();
		$username = $inps['UserInputName'];
		$yourpassword = $inps['UserInputPassword'];
		// echo "<pre>HELLO"; print_r($yourpassword); //exit;
		// echo "<pre>HELLO"; print_r(md5($yourpassword)); 
		if ($username != "") {

			$this->db->select('cr.*');
			$this->db->where('cr.sp_email', $username);
			$this->db->where('cr.sp_passwd', md5($yourpassword));
			$this->db->where('cr.status', 1);

			$userquery = $this->db->get('CenterSPOC_Details as cr')->result_array();

			  // echo"<pre>name";print_r($userquery);
			  // echo $this->db->last_query(); exit;

			if (!empty($userquery)) {
				$user_array = array('sp_id' => $userquery[0]['spid'], 'name' => $userquery[0]['sp_name'], 'email' => $userquery[0]['sp_email'], 'mob_no' => $userquery[0]['sp_mob_number'], 'city' => $userquery[0]['cid'],'center' => $userquery[0]['cnid'], 'role_type' => $userquery[0]['role_type'],'status' => $userquery[0]['status']);
				//echo "<pre>HELLO"; print_r($sess_array);
				$this->session->set_userdata('logged_in', $user_array);
				$userdata = $this->session->userdata('logged_in');
				//echo"<pre>sess";print_r($employee_det);

				 
					redirect($this->config->item('base_url') . 'admin/dashboard');

				  
			} else {

				$this->session->set_flashdata('err', 'Invalid Login Credentials..!');
				redirect($this->config->item('base_url') . 'admin/index');


			}

		}
		$this->template->set_master_template('../../themes/' . $this->config->item("active_template") . '/landing_template_login.php');
		$this->template->write_view('content', 'admin/index');
		$this->template->render();

 }

 public function check_user_data(){


 		$checkven= $this->input->post(); 
   		// echo "<pre>HELLO"; print_r($checkven); //exit;
		$this->db->select('count(*) as cnt');
 	 	$this->db->where('cd.sp_email', $checkven['UserInputName']);
		//$this->db->or_where('ven.mobile_no', $checkven['signinUsername']);
	 	$checkinps_data=$this->db->get('CenterSPOC_Details as cd')->result_array();
	 	//echo $this->db->last_query(); 
	 	echo $checkinps_data[0]['cnt'];

 }

 public function dashboard(){

 	$user_det=$this->session->userdata('logged_in');

		// echo "<pre>HELLO"; print_r($user_det); exit;
		if($this->session->userdata('logged_in'))
			{ 
				 if($user_det['role_type']=="1"){ //UserLogin



				 } else if($user_det['role_type']=="2"){ //Zone

				 			$data['st'] = $this->admin_model->get_statescount();
				 			$data['cty'] = $this->admin_model->get_citiescount();
				 			$data['center'] = $this->admin_model->get_centerscount();
				 			$data['reg'] = $this->admin_model->get_registercount();
 						  $this->template->write_view('content', 'admin/zonedashboard', $data);
					  	$this->template->render();

				 } else{


				 			$data['st'] = $this->admin_model->get_statescount();
				 			$data['cty'] = $this->admin_model->get_citiescount();
				 			$data['center'] = $this->admin_model->get_centerscount();
				 			$data['reg'] = $this->admin_model->get_registercount();
				 			$data['sumdata'] = $this->admin_model->get_summary_details();
 						  $this->template->write_view('content', 'admin/masterdashboard', $data);
					  	$this->template->render();
				 }

			} else {
			$this->session->set_flashdata('err','Invalid Session.Please Login Again..!!');
			redirect($this->config->item('base_url').'admin/index');
		}

 } //dashboard

 public function get_users_registered(){

 	$userdata=$this->session->userdata('logged_in');   
	 	 
		if(isset($userdata) && !empty($userdata))
		{
			 $inps=$this->input->post();
			 // echo "<pre>"; print_r($inps); exit;
				if(isset($inps) && !empty($inps))
					{
					 
						$inputs=$this->input->post();
						$data['filters']=$inputs; 
						$data['states']=$this->admin_model->get_states(); 
						$data['regsdata'] = $this->admin_model->get_users_reports_det($inputs);
						 
						 
		 			}
					else
					{
						$inputs = "all";
						$data['states']=$this->admin_model->get_states(); 
						$data['regsdata'] = $this->admin_model->get_users_reports_det($inputs);
					 

		   		}

				$this->template->write_view('content', 'admin/registered_users',$data);
			  $this->template->render();
		 
		}
		else
		{
			redirect($this->config->item('base_url').'admin/index');
		}
	}
 public function get_users_data(){

 	$userdata=$this->session->userdata('logged_in');   
	 	 
		if(isset($userdata) && !empty($userdata))
		{
			 $inps=$this->input->post();
			 // echo "<pre>"; print_r($inps); exit;
				if(isset($inps) && !empty($inps))
					{
					 
						$inputs=$this->input->post();
						$data['filters']=$inputs; 
						$data['states']=$this->admin_model->get_states(); 
						$data['regsdata'] = $this->admin_model->get_users_reports_det($inputs);
						 
						 
		 			}
					else
					{
						$inputs = "all";
						$data['states']=$this->admin_model->get_states(); 
						$data['regsdata'] = $this->admin_model->get_users_reports_det($inputs);
					 

		   		}

				$this->template->write_view('content', 'admin/zone_registered_users',$data);
			  $this->template->render();
		 
		}
		else
		{
			redirect($this->config->item('base_url').'admin/index');
		}

 }

public function get_authorization_letter($uid){

 	$userdata=$this->session->userdata('logged_in');   
	 	 
			if(isset($userdata) && !empty($userdata))
			{
				$vid = base64_decode(base64_decode(base64_decode(base64_decode(urldecode($uid)))));


					$data['agc_data']=$this->admin_model->get_userdetails($vid);
					//echo "<pre>"; print_r($data['agc_data']); exit; 
 					$this->template->write_view('content', 'admin/get_authorization_letter_pdf', $data);
					$this->template->render();

			} else
			{
				$this->session->set_flashdata('err','Invalid Session.Please Login Again..!!');
				redirect($this->config->item('base_url')."admin/index");
			 
			}

}

public function get_idcards(){

	$userdata=$this->session->userdata('logged_in');

		// echo "<pre>HELLO"; print_r($employee_det); exit;
		if(isset($userdata) && !empty($userdata))
		{
 
			$inputs=$this->input->post();
		    //echo "<pre>"; print_r($inputs); exit;
			if(isset($inputs) && !empty($inputs))
			{ 
				$data['filters']=$inputs; 
				  
				 // $data['ass']=$this->admin_model->getparlimentary_assembly($employee_det['pc_id']);
				// if(isset($inputs['AssemblyID']) && !empty($inputs['AssemblyID']))
				//  {
				//   $data['oplist']= $this->assembly_model->get_operator_details($inputs['AssemblyID'],$role);
				//  }  
				 $data['regsdata'] = $this->admin_model->get_users_reports_det($inputs);
				 // $data['r_history'] = $this->admin_model->get_userdetails($inputs,$role);
				//echo "<pre>HELLO"; print_r($r_history); exit;
				$this->template->write_view('content', 'admin/generate_idcards', $data);
				$this->template->render();
 			}
			else
			{
				 $inputs = "all";
				 // $data['role']=$role;  
				 // $data['ass']=$this->reports_model->get_userdetails($employee_det['pc_id']);	 
				  $data['regsdata'] = $this->admin_model->get_users_reports_det($inputs);
				$this->template->write_view('content', 'admin/generate_idcards', $data);
				$this->template->render();
			}


		}
		else
		{
			$this->session->set_flashdata('err','Invalid Session.Please Login Again..!!');
			redirect($this->config->item('base_url')."admin/index");
		}
}

public function get_idcard_print(){

	 // $AssId=$this->input->post('AssId');
	 // if($AssId=="all"){

	 // 	$inputs['AssemblyID'] = "all";
	 // } else {

	 // 	$inputs['AssemblyID'] = $AssId;

	 // }
	 // if($role=="all"){

	 // 	$inputs['role'] = "all";
	 // } else {

	 // 	$inputs['role'] = $role;

	 // }
	  $data['r_history'] = $this->admin_model->get_users_reports_det($inputs);
	  //echo "<pre>"; print_r($data['r_history']); exit;

	   $this->template->write_view('content', 'admin/idcard_download',$data);
    $this->template->render();
}
public  function logout()
    {
			if($this->session->userdata('logged_in'))
			{
				$evendor_det=$this->session->userdata('logged_in');  
				 
				$this->session->unset_userdata('logged_in');

				redirect($this->config->item('base_url').'admin/index');
			} else {
				redirect($this->config->item('base_url').'admin/index');
			}
		} 

} //Main Class