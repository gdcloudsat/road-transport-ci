<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index()
	{
	    $this->load->helper('url');
	    $this->load->library('session');
	    $data['title']="Maa Mangala Road Transport";
		$this->load->view('login',$data);
	}

    public function login_auth_page()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        date_default_timezone_set('Asia/Karachi');
        $date=date('Y-m-d H:i:s');
        if($this->input->post('username')&&$this->input->post('password')){
          $username=$this->input->post('username');
          $password=$this->input->post('password');
          $username_ext="";
          $password_ext="";
          $query =$this->db->query("select *,(select em.emp_name from tbl_employee_master em where em.id=emp_id) name,(select bm.branch from tbl_branch_master bm where bm.id=branch_id) branch,(select cm.company_name from tbl_company_master cm where cm.id=company_id) company from tbl_users where email='$username'");
          foreach($query->result() as $row){
           $username_ext=$row->email;
           $password_ext=$row->password;
           $name_ext=$row->name;
           $id_ext=$row->id;
           $user_type_ext=$row->user_type;
           $branch_ext=$row->branch;
           $branch_id_ext=$row->branch_id;
           $company_ext=$row->company;
           $status=$row->status;
           
          }
          if($username==$username_ext&&$password==$password_ext&&$status=='0'){
            $_SESSION['mangala_username']=$username_ext;
            $_SESSION['mangala_password']=$password_ext;
            $_SESSION['mangala_name']=$name_ext;
            $_SESSION['mangala_id']=$id_ext;
            $_SESSION['mangala_user_type']=$user_type_ext;
            $_SESSION['mangala_branch']=$branch_ext;
            $_SESSION['mangala_branch_id']=$branch_id_ext;
            $_SESSION['mangala_company']=$company_ext;
            $query4=$this->db->query("select * from user_permission where user_id='".$_SESSION['mangala_id']."'");
            foreach($query4->result() as $row4){
              $_SESSION['mangala_per_master']=$row4->master;
              $_SESSION['mangala_per_route_access']=$row4->route_access;
              $_SESSION['mangala_per_booking_truck']=$row4->booking_truck;
              $_SESSION['mangala_per_booking_followup']=$row4->booking_followup;
              $_SESSION['mangala_per_lr_manage']=$row4->lr_manage;
              $_SESSION['mangala_per_genrate_anexture']=$row4->genrate_anexture;
              $_SESSION['mangala_per_genrate_invoice']=$row4->genrate_invoice;
              $_SESSION['mangala_per_booking_history']=$row4->booking_history;
              $_SESSION['mangala_per_vechicle_managment']=$row4->vechicle_managment;
              $_SESSION['mangala_per_salary_managment']=$row4->salary_managment;
              $_SESSION['mangala_per_bill_managment']=$row4->bill_managment;
              $_SESSION['mangala_per_reports']=$row4->reports;
              $_SESSION['mangala_per_ledger']=$row4->ledger;
              $_SESSION['mangala_per_transfer_to_branch']=$row4->transfer_to_branch;
              $_SESSION['mangala_per_salary_withdraw']=$row4->salary_withdraw;
              $_SESSION['mangala_per_expences_entry']=$row4->expences_entry;
              $_SESSION['mangala_per_bank_transaction']=$row4->bank_transaction;
            }
            redirect(base_url()."Dashboard");
          }
          elseif($status=='1'){
            $_SESSION['mangala_login_error']="Your Account Has been Blocked";
            redirect(base_url());
          }
          else{
            $_SESSION['mangala_login_error']="Invalid Credential";
            redirect(base_url());
          }
        }
        else
        {
          redirect(base_url());
        }
	}


	public function change_pass()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if($this->input->post('opass')&&$this->input->post('npass')&&$this->input->post('cpass')){
          $opass=$this->input->post('opass');
          $npass=$this->input->post('npass');
          $cpass=$this->input->post('cpass');
          if($npass==$cpass){

            $q_pass=$this->db->query("select password from tbl_users where email='".$_SESSION['mangala_username']."'")->row()->password;
            if($q_pass==$opass){
             $this->db->query("update tbl_users set password='$npass' where email='".$_SESSION['mangala_username']."'");
             $data['green_alert']="Password Changed";
            }
            else{
              $data['red_alert']="Invalid Old Password";
            }
          }
          else{
            $data['red_alert']="Password and Confirm Password Should be same.";
          }
         $this->load->view('change_pass',$data);
        }
        else{
         $this->load->view('change_pass');
        }

    }
	public function bad_url()
	{   $this->load->helper('url');
      $this->load->library('session');
      if(!isset($_SESSION['mis_sutra_user']))
      {
       redirect(base_url(""));
      }
	    $data['title']="404 Not found";
	    $data['desc']="404 Not found";
        $this->load->view('bad_url',$data);

	}
		public function logout()
	{
        $this->load->helper('url');
        $this->load->library('session');
        unset($_SESSION['mangala_username']);
        unset($_SESSION['mangala_password']);
        unset($_SESSION['mangala_name']);
        unset($_SESSION['mangala_id']);
        unset($_SESSION['mangala_user_type']);
        unset($_SESSION['mangala_branch']);
        unset($_SESSION['mangala_branch_id']);
        unset($_SESSION['mangala_company']);
        session_destroy();
         redirect(base_url(""));
	}

}
