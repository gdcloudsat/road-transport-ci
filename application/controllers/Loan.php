<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Loan extends CI_Controller {
    public function loan_list($type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        if($this->input->post('emi_submit')){
         $loan_id=$this->input->post('loan_id');
         $emi_amount=$this->input->post('emi_amount');
         $bank=$this->input->post('bank');
         $remark=$this->input->post('remark');
         $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '7',
               'from_info'=> $bank,
               'to_type'=> '9',
               'to_info'=> $loan_id,
               'amount'=> $emi_amount,
               'tran_type'=> '2',
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          $this->db->query("update loan_list set bal_amount=bal_amount-'$emi_amount' where id='$loan_id'");
        }
        if($this->input->post('repay_submit')){
         $loan_id=$this->input->post('loan_id');
         $payment_amount=$this->input->post('payment_amount');
         $bank=$this->input->post('bank');
         $remark=$this->input->post('remark');
         $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '7',
               'from_info'=> $bank,
               'to_type'=> '9',
               'to_info'=> $loan_id,
               'amount'=> $payment_amount,
               'tran_type'=> '2',
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          $this->db->query("update loan_list set bal_amount=bal_amount-'$payment_amount' where id='$loan_id'");
        }
        if($this->input->post('provider')){
          $provider=$this->input->post('provider');
          $loan_no=$this->input->post('loan_no');
          $loan_amount=$this->input->post('loan_amount');
          $date=$this->input->post('date');
          $loan_type=$this->input->post('loan_type');
          $remark=$this->input->post('remark');
          if($loan_type==1){
            $emi_amount=$this->input->post('emi_amount');
            $emi_date=$this->input->post('emi_date');
            $value=array(
               'provider'=> $provider,
               'loan_no'=> $loan_no,
               'loan_amount'=> $loan_amount,
               'date'=> $date,
               'loan_type'=> $loan_type,
               'emi_amount'=> $emi_amount,
               'emi_date'=> $emi_date,
               'bal_amount'=> $loan_amount,
               'remark'=> $remark

            );
            $this->db->insert('loan_list',$value);
            $data['green_alert']="New Loan Added";
          }
          else{
            $interest_rate=$this->input->post('interest_rate');
            $tenure=$this->input->post('tenure');
            $bal_amount=($loan_amount*$interest_rate*($tenure/12)/100)+$loan_amount;
            $value=array(
               'provider'=> $provider,
               'loan_no'=> $loan_no,
               'loan_amount'=> $loan_amount,
               'date'=> $date,
               'loan_type'=> $loan_type,
               'interest_rate'=> $interest_rate,
               'tenure'=> $tenure,
               'bal_amount'=> $bal_amount,
               'remark'=> $remark

            );
            $this->db->insert('loan_list',$value);
            $data['green_alert']="New Loan Added";
          }
        }

        $query=$this->db->query("select * from loan_list");
        $data['query']=$query;
        $query3=$this->db->query("select * from tbl_bank_master");
        $data['query3']=$query3;
        $query4=$this->db->query("select * from ledger where from_type='9' or to_type='9'");
        $data['query4']=$query4;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'){
		$this->load->view('loan_list',$data);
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
          $value=array(
               'branch'=> $branch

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
        $query=$this->db->query("select * from tbl_branch_master order by status");
        $data['query']=$query;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
          $this->load->view('branch_master',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}

}
