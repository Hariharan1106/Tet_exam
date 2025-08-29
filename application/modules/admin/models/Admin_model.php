<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Admin_model extends CI_Model
{


	function __construct()
	{
		parent::__construct();
	}

	function get_states()
	{


		$this->db->select('*');
		//$this->db->select('man.id,man.dept_name');
		$this->db->order_by('st.state_name ASC');
		$query = $this->db->get('states as st')->result_array();
		// print_r($this->db->last_query()); exit;
		return $query;

	}

	function get_city_details()
	{


		$this->db->select('con.*');
		$this->db->where('con.sid', 10);
		$this->db->order_by('con.c_name ASC');
		$query = $this->db->get('cities as con')->result_array();
		// print_r($this->db->last_query()); exit;
		return $query;
	}

	// function get_center_details($ccid)
// { 

	// 	$this->db->select('cd.c_code,cd.centre_name'); 
//  	$this->db->where('cd.c_id',$ccid);
//  	$this->db->order_by('cd.center_name ASC');
// 	$query = $this->db->get('master_data as cd')->result_array();
// 	// $query = $this->db->get('CenterDetails as cd')->result_array();
// 	 // print_r($this->db->last_query()); exit;
// 	return $query;
// }


	public function get_center_details($ccid)
	{
		$this->db->where('c_id', $ccid);
		$query = $this->db->get('master_data');
		// print_r($this->db->last_query()); exit;
		return $query->result_array();
	}




	function get_statescount()
	{

		$this->db->select('count(*) as scount');
		$query = $this->db->get('states as st')->result_array();
		// print_r($this->db->last_query()); exit;
		return $query;

	}
	function get_citiescount()
	{

		$this->db->select('count(*) as ccount');
		$this->db->where('cty.sid', 10);
		$query = $this->db->get('cities as cty')->result_array();
		// print_r($this->db->last_query()); exit;
		return $query;

	}
	function get_centerscount()
	{

		$this->db->select('count(*) as centercount');
		$query = $this->db->get('master_data as cd')->result_array();
		// print_r($this->db->last_query()); exit;
		return $query;

	}
	function get_registercount()
	{

		$this->db->select('COUNT(*) AS regcount');
		$this->db->where("s_no NOT IN (SELECT DISTINCT centre_name FROM user_form)");
		$query = $this->db->get('master_data');
		$result = $query->row_array();
		return $result['regcount'];
		// echo $result['regcount'];


	}



	function get_pending_export()
	{
		$this->db->select('master_data.c_id, master_data.c_code, master_data.building_name, cities.c_name');
		$this->db->join('cities', 'cities.cid = master_data.c_id', 'left');
		$this->db->where("s_no NOT IN (SELECT DISTINCT centre_name FROM user_form)");
		$query = $this->db->get('master_data');

		// Debugging: show SQL
		// echo $this->db->last_query();
		// exit;

		return $query->result_array();
	}



	function get_exam_center_count($ccid, $sel_date)
	{
		$exam_date = str_replace('.', '-', $sel_date);

		$this->db->select('sum(ccd.biocam_count + ccd.examcam_count + ccd.friskcam_count + ccd.servercam_count + ccd.entryexitcam_count) as totalcamera');
		$this->db->where('ccd.cnid', $ccid);
		// $this->db->where("DATE_FORMAT(ccd.exam_sec_date, '%d-%m-%Y')", $exam_date); 
		$this->db->where("DATE_FORMAT(ccd.exam_sec_date,('%d-%m-%Y'))", $exam_date);

		$this->db->group_by('ccd.cnid');
		$query = $this->db->get('CenterCamera_Details as ccd')->result_array();
		// print_r($this->db->last_query()); exit;
		return $query;

	}





	public function getCentersByCity($city_id)
	{
		return $this->db->get_where('master_data', ['c_id' => $city_id])->result_array();
	}


	public function get_reports($inps)
	{
		if (isset($inps) && !empty($inps)) {

			// if (empty($inps['exam_date']) && (empty($inps['c_id'])) && (empty($inps['center_name']))) {
			// 	$t = time();
			// 	$cur_dt = date("Y-m-d", $t);
			// 	$this->db->where("DATE_FORMAT(user_form.exam_date,('%Y-%m-%d'))", $cur_dt);
			// }

			if ($inps['exam_date'] != "") {
				$exam_date = date('Y-m-d', strtotime($inps['exam_date']));

				$this->db->where("DATE_FORMAT(user_form.exam_date, ('%Y-%m-%d ')) =", $exam_date);

			}

			if ($inps['c_id'] != "0") {

				$this->db->where('user_form.city_name', $inps['c_id']);

			}

			if ($inps['center_name'] != "0") {
				$this->db->where('user_form.centre_name', $inps['center_name']);
			}

			$this->db->select('user_form.*');
			$this->db->select('master_data.s_no');
			$this->db->select('cities.cid');
			$this->db->select('master_data.s_no,master_data.building_name as b_name');
			$this->db->select('master_data.s_no,master_data.c_code as c_code');

			$this->db->select('cities.cid,cities.c_name as c_name');
			$this->db->from('user_form'); //  Add this line to specify the base table

			$this->db->join('master_data', 'master_data.s_no = user_form.centre_name', 'left');
			$this->db->join('cities', 'cities.cid = user_form.city_name', 'left');

			$query = $this->db->get();
			return $query->result_array();

		}

	}


	public function get_register_count()
	{
		$this->db->select('count(DISTINCT centre_name) as totalregcount');
		$query = $this->db->get('user_form as uf')->result_array();
		// print_r($this->db->last_query()); exit;
		return $query;

	}



} //Main 
