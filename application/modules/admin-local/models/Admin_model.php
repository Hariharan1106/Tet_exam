<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Admin_model extends CI_Model
{
   

	function __construct()
	{
		parent::__construct();
	}
   
function get_states(){


	$this->db->select('*'); 
	//$this->db->select('man.id,man.dept_name');
	$this->db->order_by('st.state_name ASC');
	$query = $this->db->get('states as st')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}

function get_city_details($sid)
{


	$this->db->select('con.*'); 
 	$this->db->where('con.sid',$sid);
 	$this->db->order_by('con.c_name ASC');
	$query = $this->db->get('cities as con')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;
}

function get_center_details($ccid)
{ 

	$this->db->select('cd.*'); 
 	$this->db->where('cd.cid',$ccid);
 	$this->db->order_by('cd.center_name ASC');
	$query = $this->db->get('CenterDetails as cd')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;
}

function checkcenter_details($cnid)
{ 

	$this->db->select('count(*) as totcount'); 
 	$this->db->where('cd.cnid',$cnid); 
 	$query = $this->db->get('CenterSPOC_Details as cd')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;
}
function get_statescount(){

	$this->db->select('count(*) as scount'); 
  	$query = $this->db->get('states as st')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}
function get_citiescount(){

	$this->db->select('count(*) as ccount'); 
  	$query = $this->db->get('cities as cty')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}
function get_centerscount(){

	$this->db->select('count(*) as centercount'); 
  	$query = $this->db->get('CenterDetails as cd')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}
function get_registercount(){

	$this->db->select('count(*) as regcount'); 
	$this->db->where('cd.role_type',1); 
  	$query = $this->db->get('CenterSPOC_Details as cd')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}
function get_users_reports_det($inps){

	$this->db->select('cd.*'); 
	$this->db->select('CenterDetails.cnid,CenterDetails.center_name,CenterDetails.center_address,CenterDetails.center_pincode,CenterDetails.cid'); 
	$this->db->select('cities.cid,cities.c_name'); 
	$this->db->select('states.sid,states.state_name'); 
	$this->db->join('CenterDetails','CenterDetails.cnid=cd.cnid','left');
	$this->db->join('cities','cities.cid=cd.cid','left');
	$this->db->join('states','states.sid=cities.sid','left');
	$this->db->where('cd.role_type',1); 
  	$query = $this->db->get('CenterSPOC_Details as cd')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}
function get_userdetails($uid){

	$this->db->select('cd.*'); 
	$this->db->select('CenterDetails.cnid,CenterDetails.center_name,CenterDetails.center_address,CenterDetails.center_pincode,CenterDetails.cid'); 
	$this->db->select('cities.cid,cities.c_name'); 
	$this->db->select('states.sid,states.state_name'); 
	$this->db->join('CenterDetails','CenterDetails.cnid=cd.cnid','left');
	$this->db->join('cities','cities.cid=cd.cid','left');
	$this->db->join('states','states.sid=cities.sid','left');
	$this->db->where('cd.spid',$uid); 
	$this->db->where('cd.role_type',1); 
  	$query = $this->db->get('CenterSPOC_Details as cd')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}
function record_count(){

	$this->db->select('count(*) as regcount'); 
	$this->db->where('cd.role_type',1); 
  	$query = $this->db->get('CenterSPOC_Details as cd')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}

function get_summary_details(){

	$this->db->select('count(*) as regcount'); 
	$this->db->select('cities.cid,cities.c_name'); 
	$this->db->select('states.sid,states.state_name'); 
	$this->db->join('cities','cities.cid=cd.cid','left');
	$this->db->join('states','states.sid=cities.sid','left');
	$this->db->group_by('cd.cid');
	$this->db->where('cd.role_type',1); 
  	$query = $this->db->get('CenterSPOC_Details as cd')->result_array();
	// print_r($this->db->last_query()); exit;
	return $query;

}

} //Main 
