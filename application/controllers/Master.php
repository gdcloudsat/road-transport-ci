<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends CI_Controller {
    public function bank_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_bank_master',$value);
          $data['red_alert']="Bank Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_bank_master',$value);
          $data['info_alert']="Bank Unblocked";
        }
        if($this->input->post('bank')){
          $bank=$this->input->post('bank');
          $acc_no=$this->input->post('acc_no');

          $value=array(
               'bank_name'=> $bank,
               'account_no'=> $acc_no

          );
          $this->db->insert('tbl_bank_master',$value);
          $data['green_alert']="New Bank Added";
        }
        if($this->input->post('edit_bank')){
          $bank=$this->input->post('edit_bank');
          $acc_no=$this->input->post('edit_acc_no');

          $edit_id=$this->input->post('edit_id');
          $value=array(
               'bank_name'=> $bank,
               'account_no'=> $acc_no
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_bank_master',$value);
          $data['info_alert']="Bank Updated";
        }
        $query=$this->db->query("select * from tbl_bank_master order by status");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
		$this->load->view('bank_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }
	}
	public function branch_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_branch_master',$value);
          $data['red_alert']="Branch Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_branch_master',$value);
          $data['info_alert']="Branch Unblocked";
        }
        if($this->input->post('branch')){
          $branch=$this->input->post('branch');
          $company=$this->input->post('company');
          $value=array(
               'branch'=> $branch,
               'company_id'=>$company
          );
          $this->db->insert('tbl_branch_master',$value);
          $data['green_alert']="New Branch Added";
        }
        if($this->input->post('edit_branch')){
          $branch=$this->input->post('edit_branch');
          $edit_id=$this->input->post('edit_id');
          $value=array(
               'branch'=> $branch
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_branch_master',$value);
          $data['info_alert']="Branch Updated";
        }
        $query=$this->db->query("select *,(select c.company_name from tbl_company_master c where c.id=company_id) company from tbl_branch_master order by status");
        $data['query']=$query;
        $query1=$this->db->query("select * from tbl_company_master where status='0' order by status");
        $data['query1']=$query1;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('branch_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function company_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_company_master',$value);
          $data['red_alert']="Company Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_company_master',$value);
          $data['info_alert']="Company Unblocked";
        }
        if($this->input->post('company')){
          $company=$this->input->post('company');
          $address=$this->input->post('address');
          $contact=$this->input->post('contact');
          $alt_contact=$this->input->post('alt_contact');
          $mail_id=$this->input->post('mail_id');
          $web=$this->input->post('web');
          $value=array(
               'company_name'=> $company,
               'address'=> $address,
               'phone'=> $contact,
               'alt_phone'=> $alt_contact,
               'email'=> $mail_id,
               'website'=> $web,

          );
          $this->db->insert('tbl_company_master',$value);
          $data['green_alert']="New Company Added";
        }
        if($this->input->post('edit_company')){
          $company=$this->input->post('edit_company');
          $address=$this->input->post('edit_address');
          $contact=$this->input->post('edit_contact');
          $alt_contact=$this->input->post('edit_alt_contact');
          $mail_id=$this->input->post('edit_mail_id');
          $web=$this->input->post('edit_web');
          $edit_id=$this->input->post('edit_id');
          $value=array(
               'company_name'=> $company,
               'address'=> $address,
               'phone'=> $contact,
               'alt_phone'=> $alt_contact,
               'email'=> $mail_id,
               'website'=> $web,
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_company_master',$value);
          $data['info_alert']="Company Updated";
        }
        $query=$this->db->query("select * from tbl_company_master order by status");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('company_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function district_master()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($this->input->post('truck')&&$this->input->post('exp_type')&&$this->input->post('from_date')&&$this->input->post('to_date')&&$this->input->post('amount')&&$this->input->post('remark')){
          $truck=$this->input->post('truck');
          $exp_type=$this->input->post('exp_type');
          $from_date=$this->input->post('from_date');
          $to_date=$this->input->post('to_date');
          $amount=$this->input->post('amount');
          $remark=$this->input->post('remark');
          $value=array(
               'truck_id'=> $truck,
               'valid_form'=> $from_date,
               'valid_upto'=> $to_date,
               'amount'=> $amount,
               'expence_id'=> $exp_type,
               'info'=> $remark

          );
          $this->db->insert('tbl_vechile_expence',$value);
          $data['green_alert']="Expence Entry Done";
        }
        if($this->input->post('edit_truck')&&$this->input->post('edit_exp_type')&&$this->input->post('edit_from_date')&&$this->input->post('edit_to_date')&&$this->input->post('edit_amount')&&$this->input->post('edit_remark')){
          $truck=$this->input->post('edit_truck');
          $exp_type=$this->input->post('edit_exp_type');
          $from_date=$this->input->post('edit_from_date');
          $to_date=$this->input->post('edit_to_date');
          $amount=$this->input->post('edit_amount');
          $remark=$this->input->post('edit_remark');
          $exp_id=$this->input->post('exp_id');
          $value=array(
               'truck_id'=> $truck,
               'valid_form'=> $from_date,
               'valid_upto'=> $to_date,
               'amount'=> $amount,
               'expence_id'=> $exp_type,
               'info'=> $remark

          );
          $this->db->where('id',$exp_id);
          $this->db->update('tbl_vechile_expence',$value);
          $data['green_alert']="Expence Updated";
        }
        $query=$this->db->query("select ve.*,(select pm.particular_name from tbl_particular_master pm where pm.id=ve.expence_id) particular_name,(select tm.truck_number from tbl_truck_master tm where tm.id=ve.truck_id) truck_number,(select tm.truck_name from tbl_truck_master tm where tm.id=ve.truck_id) truck_name from tbl_vechile_expence ve");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('district_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function employee_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_employee_master',$value);
          $data['red_alert']="Employee Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_employee_master',$value);
          $data['info_alert']="Employee Unblocked";
        }
        if($type!=null&&$type=='rest_pass'&&$del_id!=null){

	      $value=array(
               'password'=> '123456'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_employee_master',$value);
          $data['info_alert']="Employee Password Reset Done";
        }
        if($this->input->post('emp_name')){
          $emp_name=$this->input->post('emp_name');
          $designation=$this->input->post('designation');
          $contact=$this->input->post('contact');
          $joining_date=$this->input->post('joining_date');
          $salary=$this->input->post('salary');
          
          $account_no=$this->input->post('account_no');
          $bank_name=$this->input->post('bank_name');
          $holder_name=$this->input->post('holder_name');
          $ifsc_code=$this->input->post('ifsc_code');
          $food_charges=$this->input->post('food_charges');
          $value=array(
               'emp_name'=> $emp_name,
               'designation'=> $designation,
               'contact'=> $contact,
               'joining_date'=> $joining_date,
               'salary'=> $salary,
               'account_no'=> $account_no,
               'bank_name'=> $bank_name,
               'holder_name'=> $holder_name,
               'ifsc_code'=> $ifsc_code,
               'food_charge'=> $food_charges,
               'password'=>'123456',
               'reg_token'=>''
          );
          $this->db->insert('tbl_employee_master',$value);
          $data['green_alert']="New Employee Added";
        }
        if($this->input->post('edit_emp_name')){
          $emp_name=$this->input->post('edit_emp_name');
          $designation=$this->input->post('edit_designation');
          $contact=$this->input->post('edit_contact');
          $joining_date=$this->input->post('edit_joining_date');
          $salary=$this->input->post('edit_salary');
          $edit_id=$this->input->post('edit_id');
          $account_no=$this->input->post('account_no');
          $bank_name=$this->input->post('bank_name');
          $holder_name=$this->input->post('holder_name');
          $ifsc_code=$this->input->post('ifsc_code');
          $food_charges=$this->input->post('edit_food_charges');
          $value=array(
               'emp_name'=> $emp_name,
               'designation'=> $designation,
               'contact'=> $contact,
               'joining_date'=> $joining_date,
               'salary'=> $salary,
               'account_no'=> $account_no,
               'bank_name'=> $bank_name,
               'holder_name'=> $holder_name,
               'ifsc_code'=> $ifsc_code,
               'food_charge'=> $food_charges
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_employee_master',$value);
          $data['info_alert']="Employee Updated";
        }
        $query=$this->db->query("select * from tbl_employee_master order by status");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('employee_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function particular_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_particular_master',$value);
          $data['red_alert']="Particular Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_particular_master',$value);
          $data['info_alert']="Particular Unblocked";
        }
        if($this->input->post('particular_name')){
          $particular_name=$this->input->post('particular_name');

          $value=array(
               'particular_name'=> $particular_name

          );
          $this->db->insert('tbl_particular_master',$value);
          $data['green_alert']="New Particular Added";
        }
        if($this->input->post('edit_particular_name')){
          $particular_name=$this->input->post('edit_particular_name');

          $edit_id=$this->input->post('edit_id');
          $value=array(
               'particular_name'=> $particular_name
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_particular_master',$value);
          $data['info_alert']="Particular Updated";
        }
        $query=$this->db->query("select * from tbl_particular_master order by status");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('particular_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function anx_particular_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";


        if($this->input->post('particular_name')){
          $particular_name=$this->input->post('particular_name');
          $com_type=$this->input->post('com_type');
          $party_type=$this->input->post('party_type');

          $value=array(
               'particular_name'=> $particular_name,
               'com_type'=> $com_type,
               'party_type'=> $party_type,
               'particular_type'=> '2'

          );
          $this->db->insert('anexture_particular_master',$value);
          $data['green_alert']="New Particular Added";
        }
        if($this->input->post('edit_particular_name')){
          $particular_name=$this->input->post('edit_particular_name');
          $edit_com_type=$this->input->post('edit_com_type');
          $edit_party_type=$this->input->post('edit_party_type');

          $edit_id=$this->input->post('edit_id');
          $value=array(
               'particular_name'=> $particular_name,
               'com_type'=> $edit_com_type,
               'party_type'=> $edit_party_type
          );
          $this->db->where('id',$edit_id);
          $this->db->update('anexture_particular_master',$value);
          $data['info_alert']="Particular Updated";
        }
        $query=$this->db->query("select * from anexture_particular_master where particular_type='2'");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('anx_particular_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function party_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_party_master',$value);
          $data['red_alert']="Party Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_party_master',$value);
          $data['info_alert']="Party Unblocked";
        }
        if($this->input->post('party_name')){
          $party_name=$this->input->post('party_name');
          $address=$this->input->post('address');
          $contact=$this->input->post('contact');
          $alt_contact=$this->input->post('alt_contact');
          $mail_id=$this->input->post('mail_id');
          $account_no=$this->input->post('account_no');
          $bank=$this->input->post('bank');
          $IFSC=$this->input->post('IFSC');
          $holder_name=$this->input->post('holder_name');
          $value=array(
               'party_name'=> $party_name,
               'address'=> $address,
               'phone'=> $contact,
               'alt_phone'=> $alt_contact,
               'email'=> $mail_id,
               'account_no'=> $account_no,
               'bank'=> $bank,
               'IFSC'=> $IFSC,
               'holder_name'=> $holder_name
          );
          $this->db->insert('tbl_party_master',$value);
          $data['green_alert']="New Party Added";
        }
        if($this->input->post('edit_party_name')){
          $party_name=$this->input->post('edit_party_name');
          $address=$this->input->post('edit_address');
          $contact=$this->input->post('edit_contact');
          $alt_contact=$this->input->post('edit_alt_contact');
          $mail_id=$this->input->post('edit_mail_id');
          $account_no=$this->input->post('edit_account_no');
          $bank=$this->input->post('edit_bank');
          $IFSC=$this->input->post('edit_IFSC');
          $holder_name=$this->input->post('edit_holder_name');
          $edit_id=$this->input->post('edit_id');
          $value=array(
               'party_name'=> $party_name,
               'address'=> $address,
               'phone'=> $contact,
               'alt_phone'=> $alt_contact,
               'email'=> $mail_id,
               'account_no'=> $account_no,
               'bank'=> $bank,
               'IFSC'=> $IFSC,
               'holder_name'=> $holder_name
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_party_master',$value);
          $data['info_alert']="Party Updated";
        }
        $query=$this->db->query("select * from tbl_party_master order by status");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('party_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function state_master()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($this->input->post('truck')&&$this->input->post('exp_type')&&$this->input->post('from_date')&&$this->input->post('to_date')&&$this->input->post('amount')&&$this->input->post('remark')){
          $truck=$this->input->post('truck');
          $exp_type=$this->input->post('exp_type');
          $from_date=$this->input->post('from_date');
          $to_date=$this->input->post('to_date');
          $amount=$this->input->post('amount');
          $remark=$this->input->post('remark');
          $value=array(
               'truck_id'=> $truck,
               'valid_form'=> $from_date,
               'valid_upto'=> $to_date,
               'amount'=> $amount,
               'expence_id'=> $exp_type,
               'info'=> $remark

          );
          $this->db->insert('tbl_vechile_expence',$value);
          $data['green_alert']="Expence Entry Done";
        }
        if($this->input->post('edit_truck')&&$this->input->post('edit_exp_type')&&$this->input->post('edit_from_date')&&$this->input->post('edit_to_date')&&$this->input->post('edit_amount')&&$this->input->post('edit_remark')){
          $truck=$this->input->post('edit_truck');
          $exp_type=$this->input->post('edit_exp_type');
          $from_date=$this->input->post('edit_from_date');
          $to_date=$this->input->post('edit_to_date');
          $amount=$this->input->post('edit_amount');
          $remark=$this->input->post('edit_remark');
          $exp_id=$this->input->post('exp_id');
          $value=array(
               'truck_id'=> $truck,
               'valid_form'=> $from_date,
               'valid_upto'=> $to_date,
               'amount'=> $amount,
               'expence_id'=> $exp_type,
               'info'=> $remark

          );
          $this->db->where('id',$exp_id);
          $this->db->update('tbl_vechile_expence',$value);
          $data['green_alert']="Expence Updated";
        }
        $query=$this->db->query("select ve.*,(select pm.particular_name from tbl_particular_master pm where pm.id=ve.expence_id) particular_name,(select tm.truck_number from tbl_truck_master tm where tm.id=ve.truck_id) truck_number,(select tm.truck_name from tbl_truck_master tm where tm.id=ve.truck_id) truck_name from tbl_vechile_expence ve");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('state_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function truck_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_truck_master',$value);
          $data['red_alert']="Truck Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_truck_master',$value);
          $data['info_alert']="Truck Unblocked";
        }
        if($this->input->post('truck_name')){
          $truck_name=$this->input->post('truck_name');
          $truck_number=$this->input->post('truck_number');
          $chechis_number=$this->input->post('chechis_number');
          $type_id=$this->input->post('type_id');
          $register_date=$this->input->post('register_date');
          $per_km_price=$this->input->post('per_km_price');
          $tyre_longivity=$this->input->post('tyre_longivity');
          $no_of_wheels=$this->input->post('no_of_wheels');
          $mileage=$this->input->post('mileage');

          $value=array(
               'truck_name'=> $truck_name,
               'truck_number'=> $truck_number,
               'truck_chechis_number'=> $chechis_number,
               'truck_type_id'=> $type_id,
               'truck_register_date'=> $register_date,
               'truck_per_km_price'=> $per_km_price,
               'truck_tyre_longivity'=> $tyre_longivity,
               'truck_no_of_wheels'=> $no_of_wheels,
               'mileage'=> $mileage
          );
          $this->db->insert('tbl_truck_master',$value);
          $data['green_alert']="New Truck Added";
        }
        if($this->input->post('edit_truck_name')){
          $truck_name=$this->input->post('edit_truck_name');
          $truck_number=$this->input->post('edit_truck_number');
          $chechis_number=$this->input->post('edit_chechis_number');
          $type_id=$this->input->post('edit_truck_type');
          $register_date=$this->input->post('edit_register_date');
          $per_km_price=$this->input->post('edit_per_km_price');
          $tyre_longivity=$this->input->post('edit_tyre_longivity');
          $no_of_wheels=$this->input->post('edit_no_of_wheels');
          $mileage=$this->input->post('edit_mileage');
          $edit_id=$this->input->post('edit_id');
          $value=array(
               'truck_name'=> $truck_name,
               'truck_number'=> $truck_number,
               'truck_chechis_number'=> $chechis_number,
               'truck_type_id'=> $type_id,
               'truck_register_date'=> $register_date,
               'truck_per_km_price'=> $per_km_price,
               'truck_tyre_longivity'=> $tyre_longivity,
               'truck_no_of_wheels'=> $no_of_wheels,
               'mileage'=> $mileage
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_truck_master',$value);
          $data['info_alert']="Truck Updated";
        }
        $query=$this->db->query("select *,(select ttm.truck_type from tbl_truck_type_master ttm where ttm.id=truck_type_id) truck_type from tbl_truck_master order by status");
        $data['query']=$query;
        $query1=$this->db->query("select * from tbl_truck_type_master");
        $data['query1']=$query1;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('truck_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function truck_type_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_truck_type_master',$value);
          $data['red_alert']="Truck Type Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_truck_type_master',$value);
          $data['info_alert']="Truck Type Unblocked";
        }
        if($this->input->post('truck_type')){
          $truck_type=$this->input->post('truck_type');

          $value=array(
               'truck_type'=> $truck_type

          );
          $this->db->insert('tbl_truck_type_master',$value);
          $data['green_alert']="New Truck Type Added";
        }
        if($this->input->post('edit_truck_type')){
          $truck_type=$this->input->post('edit_truck_type');

          $edit_id=$this->input->post('edit_id');
          $value=array(
               'truck_type'=> $truck_type
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_truck_type_master',$value);
          $data['info_alert']="Truck Type Updated";
        }
        $query=$this->db->query("select * from tbl_truck_type_master order by status");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('truck_type_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function unit_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_unit_master',$value);
          $data['red_alert']="Unit Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_unit_master',$value);
          $data['info_alert']="Unit Unblocked";
        }
        if($this->input->post('unit')){
          $unit=$this->input->post('unit');

          $value=array(
               'unit'=> $unit

          );
          $this->db->insert('tbl_unit_master',$value);
          $data['green_alert']="New Unit Added";
        }
        if($this->input->post('edit_unit')){
          $unit=$this->input->post('edit_unit');

          $edit_id=$this->input->post('edit_id');
          $value=array(
               'unit'=> $unit
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_unit_master',$value);
          $data['info_alert']="Unit Updated";
        }
        $query=$this->db->query("select * from tbl_unit_master order by status");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('unit_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function user_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_users',$value);
          $data['red_alert']="User Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_users',$value);
          $data['info_alert']="User Unblocked";
        }
        if($this->input->post('employee')){
          $employee=$this->input->post('employee');
          $company=$this->input->post('company');
          $branch=$this->input->post('branch');
          $mail_id=$this->input->post('mail_id');
          $user_type=$this->input->post('user_type');
          $pass=$this->input->post('pass');
          $value=array(
               'emp_id'=> $employee,
               'company_id'=> $company,
               'branch_id'=> $branch,
               'email'=> $mail_id,
               'user_type'=> $user_type,
               'password'=> $pass
          );
          $this->db->insert('tbl_users',$value);
          $insert_id=$this->db->insert_id();
          $value=array(
               'user_id'=> $insert_id
          );
          $this->db->insert('user_permission',$value);
          $data['green_alert']="New User Added";
        }
        if($this->input->post('edit_employee')){
          $employee=$this->input->post('edit_employee');
          $company=$this->input->post('edit_company');
          $branch=$this->input->post('edit_branch');
          $mail_id=$this->input->post('edit_mail_id');
          $user_type=$this->input->post('edit_user_type');
          $edit_id=$this->input->post('edit_id');
          $value=array(
               'emp_id'=> $employee,
               'company_id'=> $company,
               'branch_id'=> $branch,
               'email'=> $mail_id,
               'user_type'=> $user_type
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_users',$value);
          $data['info_alert']="User Updated";
        }
        if($this->input->post('per_save')){
          $user_id=$this->input->post('user_id');
          $master=$this->input->post('master');
          $route_access=$this->input->post('route_access');
          $booking_truck=$this->input->post('booking_truck');
          $booking_followup=$this->input->post('booking_followup');
          $lr_manage=$this->input->post('lr_manage');
          $genrate_anexture=$this->input->post('genrate_anexture');
          $genrate_invoice=$this->input->post('genrate_invoice');
          $booking_history=$this->input->post('booking_history');
          $vechicle_managment=$this->input->post('vechicle_managment');
          $salary_managment=$this->input->post('salary_managment');
          $bill_managment=$this->input->post('bill_managment');
          $reports=$this->input->post('reports');
          $ledger=$this->input->post('ledger');
          $transfer_to_branch=$this->input->post('transfer_to_branch');
          $salary_withdraw=$this->input->post('salary_withdraw');
          $expences_entry=$this->input->post('expences_entry');
          $bank_transaction=$this->input->post('bank_transaction');
          $value=array(
               'master'=> $master,
               'route_access'=> $route_access,
               'booking_truck'=> $booking_truck,
               'booking_followup'=> $booking_followup,
               'lr_manage'=> $lr_manage,
               'genrate_anexture'=> $genrate_anexture,
               'genrate_invoice'=> $genrate_invoice,
               'booking_history'=> $booking_history,
               'vechicle_managment'=> $vechicle_managment,
               'salary_managment'=> $salary_managment,
               'bill_managment'=> $bill_managment,
               'reports'=> $reports,
               'ledger'=> $ledger,
               'transfer_to_branch'=> $transfer_to_branch,
               'salary_withdraw'=> $salary_withdraw,
               'expences_entry'=> $expences_entry,
               'bank_transaction'=> $bank_transaction
          );
          $this->db->where('user_id',$user_id);
          $this->db->update('user_permission',$value);
          $data['info_alert']="User Permission Updated";
        }
        $query=$this->db->query("select *,(select em.emp_name from tbl_employee_master em where em.id=emp_id) emp_name,(select bm.branch from tbl_branch_master bm where bm.id=branch_id) branch,(select cm.company_name from tbl_company_master cm where cm.id=company_id) company_name from tbl_users order by status");
        $data['query']=$query;
        $query1=$this->db->query("select * from tbl_employee_master where status='0'");
        $data['query1']=$query1;
        $query2=$this->db->query("select * from tbl_company_master where status='0'");
        $data['query2']=$query2;
        $query3=$this->db->query("select * from tbl_branch_master where status='0'");
        $data['query3']=$query3;
        $query4=$this->db->query("select * from user_permission");
        $data['query4']=$query4;

        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('user_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
    public function fuel_master()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";


        if($this->input->post('fule_price')){
          $fule_price=$this->input->post('fule_price');
          $value=array(
               'fule_price'=> $fule_price
          );
          $this->db->update('fuel_master',$value);
          $data['info_alert']="Fuel Price Updated";
        }
        $query=$this->db->query("select fule_price from fuel_master");
        $data['query']=$query;


        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('fuel_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function loading_unloading_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($type!=null&&$type=='block'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_load_unload_master',$value);
          $data['red_alert']="Point Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('id',$del_id);
          $this->db->update('tbl_load_unload_master',$value);
          $data['info_alert']="Point Unblocked";
        }
        if($this->input->post('address1')){
          $address1=$this->input->post('address1');
          $address2=$this->input->post('address2');
          $contact=$this->input->post('contact');
          $tit=$this->input->post('tit');

          $value=array(
               'address1'=> $address1,
               'address2'=> $address2,
               'contact'=> $contact,
               'tit'=> $tit
          );
          $this->db->insert('tbl_load_unload_master',$value);
          $data['green_alert']="New Point Added";
        }
        if($this->input->post('edit_address1')){
          $address1=$this->input->post('edit_address1');
          $address2=$this->input->post('edit_address2');
          $contact=$this->input->post('edit_contact');
          $tit=$this->input->post('edit_tit');
          $edit_id=$this->input->post('edit_id');
          $value=array(
               'address1'=> $address1,
               'address2'=> $address2,
               'contact'=> $contact,
               'tit'=> $tit
          );
          $this->db->where('id',$edit_id);
          $this->db->update('tbl_load_unload_master',$value);
          $data['info_alert']="Point Updated";
        }
	    $query =$this->db->query("select * from tbl_load_unload_master");
	    $data['query']=$query;
	    if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('loading_unloading_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function route_master($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($type!=null&&$type=='point'&&$del_id!=null){
          $this->db->query("delete from tbl_route_list where id='$del_id'");
          $data['red_alert']="Point Deleted";
        }
        if($type!=null&&$type=='freight'&&$del_id!=null){
          $this->db->query("delete from tbl_route_freight where id='$del_id'");
          $data['red_alert']="Freight Deleted";
        }
	    if($this->input->post('route_name')&&$this->input->post('company')){
          $route_name=$this->input->post('route_name');
          $company=$this->input->post('company');
          $route_distance=$this->input->post('route_distance');
          $exist_count=0;
          $q=$this->db->query("select count(0) cnt from tbl_route_master where description='$route_name'");
          foreach($q->result() as $rr){
           $exist_count=$rr->cnt;
          }
          if($exist_count==0){
          $value=array(
           'description'=> $route_name,
           'company_id'=> $company,
           'route_distance'=> $route_distance,
           'is_deleted'=> '0',
           'date_creation'=> date('Y-m-d H:i:s'),
           'created_by'=> $_SESSION['mangala_id']
          );
          $this->db->insert('tbl_route_master',$value);
          $data['green_alert']="New Route Created";
          }
          else{
           $data['red_alert']="Route Already Exist";
          }
        }
        if($this->input->post('edit_route_name')&&$this->input->post('edit_company')){
          $route_id=$this->input->post('edit_route_id');
          $route_name=$this->input->post('edit_route_name');
          $company=$this->input->post('edit_company');
          $route_distance=$this->input->post('edit_route_distance');
          $value=array(
           'description'=> $route_name,
           'company_id'=> $company,
           'route_distance'=> $route_distance

          );
          $this->db->where('id',$route_id);
          $this->db->update('tbl_route_master',$value);
        }
        
        
        
        if($this->input->post('point_name')&&$this->input->post('point_type')){
          $point_name=$this->input->post('point_name');
          $point_type=$this->input->post('point_type');
          $route_id=$this->input->post('edit_route_id');
          $exist_count=0;
          $q=$this->db->query("select count(0) cnt from tbl_route_list where route_id='$route_id' and point_id='$point_name'");
          foreach($q->result() as $rr){
           $exist_count=$rr->cnt;
          }
          if($exist_count==0){
          $value=array(
           'route_id'=> $route_id,
           'point_id'=> $point_name,
           'point_type'=> $point_type
          );
          $this->db->insert('tbl_route_list',$value);
          $data['green_alert']="New Point Created";
          }
          else{
           $data['red_alert']="Point Already Exist";
          }
        }
        if($this->input->post('truck_type')&&$this->input->post('freight_amount')){
          $truck_type=$this->input->post('truck_type');
          $freight_amount=$this->input->post('freight_amount');
          $non_refund_handling=$this->input->post('non_refund_handling');
          $party_freight=$this->input->post('party_freight');
          $route_id=$this->input->post('edit_route_id');
          $exist_count=0;
          $q=$this->db->query("select count(0) cnt from tbl_route_freight where route_id='$route_id' and truck_type_id='$truck_type'");
          foreach($q->result() as $rr){
           $exist_count=$rr->cnt;
          }
          if($exist_count==0){
          $value=array(
           'route_id'=> $route_id,
           'truck_type_id'=> $truck_type,
           'freight_amount'=> $freight_amount,
           'non_refund_handling'=> $non_refund_handling,
           'default_party_freight'=> $party_freight,
           'date_creation'=> date('Y-m-d H:i:s')
          );
          $this->db->insert('tbl_route_freight',$value);
          $data['green_alert']="New Freight Created";
          }
          else{
           $data['red_alert']="Freight Already Exist";
          }
        }
	    $query =$this->db->query("select rm.*,(select cm.company_name from tbl_company_master cm where cm.id=rm.company_id) company_name from tbl_route_master rm");
	    $data['query']=$query;
	    $query1 =$this->db->query("select * from tbl_company_master where status='0'");
	    $data['query1']=$query1;
	    $query2 =$this->db->query("select * from tbl_load_unload_master");
	    $data['query2']=$query2;
	    $query3 =$this->db->query("select id,(select lum.address1 from tbl_load_unload_master lum where lum.id=rl.point_id) point_name,rl.point_type,rl.route_id from tbl_route_list rl");
	    $data['query3']=$query3;
	    $query4 =$this->db->query("select * from tbl_truck_type_master where status='0'");
	    $data['query4']=$query4;
	    $query5 =$this->db->query("select rf.*,(select ttm.truck_type from tbl_truck_type_master ttm where ttm.id=rf.truck_type_id) truck_type,rf.route_id from tbl_route_freight rf");
	    $data['query5']=$query5;
	    if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('route_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function route_freight_master($route_freight_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        /*if($type!=null&&$type=='freight'&&$del_id!=null){
          $this->db->query("delete from tbl_route_freight where id='$del_id'");
          $data['red_alert']="Freight Deleted";
        } */
        if($this->input->post('route_freight_id')&&$this->input->post('truck_type')){
          $route_freight_id=$this->input->post('route_freight_id');
          $truck_type=$this->input->post('truck_type');
          $freight_amount=$this->input->post('freight_amount');
          $non_refund_handling=$this->input->post('non_refund_handling');
          $party_freight=$this->input->post('party_freight');
          $value=array(
           'truck_type_id'=> $truck_type,
           'freight_amount'=> $freight_amount,
           'non_refund_handling'=> $non_refund_handling,
           'default_party_freight'=> $party_freight
          );
          $this->db->where('id',$route_freight_id);
          $this->db->update('tbl_route_freight',$value);
          $data['green_alert']="Route Freight Updated";
        }

	    $query =$this->db->query("select f.*,(select r.description from tbl_route_master r where r.id=f.route_id) description from tbl_route_freight f where f.id='$route_freight_id'");
	    $data['query']=$query;
        $query4 =$this->db->query("select * from tbl_truck_type_master where status='0'");
	    $data['query4']=$query4;
	    if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('route_freight_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}

}
