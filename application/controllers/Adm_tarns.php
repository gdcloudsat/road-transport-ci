<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Adm_tarns extends CI_Controller {


	public function party_invoice()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        if($this->input->post('amount')&&$this->input->post('pay_type')){
         $amount=$this->input->post('amount');
         $real_amount=$this->input->post('real_amount');
         $pay_type=$this->input->post('pay_type');
         $inv_id=$this->input->post('inv_id');
         $query=$this->db->query("select party_id from tbl_booking_truck where id in (select booking_id from anexture_listing where invoice_id='$inv_id')");
         foreach($query->result() as $row){
          $party_id=$row->party_id;
         }
         if($real_amount==$amount){
          $this->db->query("update anexture_listing set pay_status='1' where invoice_id='$inv_id'");
         }
         if($pay_type==1){
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> $_SESSION['mangala_id'],
               'to_type'=> '3',
               'to_info'=> $party_id,
               'amount'=> $amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'remark'=>"Party Payment for Invoice No $inv_id in Cash Mode"

          );
          $this->db->insert('ledger',$value);
         }
         elseif($pay_type==2){
          $tran_id=$this->input->post('tran_id');
          $bank_id=$this->input->post('bank_id');
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '7',
               'from_info'=> $bank_id,
               'to_type'=> '3',
               'to_info'=> $party_id,
               'amount'=> $amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'tran_id'=> $tran_id,
               'remark'=>"Party Payment for Invoice No $inv_id in Bank Mode"

          );
          $this->db->insert('ledger',$value);
         }
         elseif($pay_type==3){
           $chk_dt=$this->input->post('chk_dt');
           $chk_no=$this->input->post('chk_no');
           $bank_id=$this->input->post('bank_id');
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '7',
               'from_info'=> $bank_id,
               'to_type'=> '3',
               'to_info'=> $party_id,
               'amount'=> $amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'chk_date'=> $chk_dt,
               'chk_no'=> $chk_no,
               'remark'=>"Party Payment for Invoice No $inv_id in CHK Mode"
          );
          $this->db->insert('ledger',$value);
         }
        }
        $query =$this->db->query("select booking_id,inv_date,invoice_id	,count(0) no_lr,sum(lr_amount) ttl_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where booking_id in (select tbtw.id from tbl_booking_truck tbtw where tbtw.status='2') and invoice_id!='' and pay_status='0'  group by invoice_id");
        $query1 =$this->db->query("select * from anexture_particular_master");

           foreach($query->result() as $rwone){
           $bk_id=$rwone->booking_id;

           $q=$this->db->query("select tpm.party_name from tbl_party_master tpm where tpm.id in (select party_id from tbl_booking_truck where id='$bk_id')");
           foreach($q->result() as $rr){
            $rwone->party_name=$rr->party_name;
           }


           $q=$this->db->query("select sum(amount) paid_amt from ledger where identity='".$rwone->invoice_id."'");
           foreach($q->result() as $rr){
            $rwone->paid_amt=$rr->paid_amt;
           }
           $q=$this->db->query("select tpm.account_no,tpm.bank,tpm.IFSC,tpm.holder_name from tbl_party_master tpm where tpm.id = (select tbt.party_id from tbl_booking_truck tbt where tbt.id='$bk_id')");
           foreach($q->result() as $rr){
            $rwone->party_account_no=$rr->account_no;
            $rwone->party_bank=$rr->bank;
            $rwone->party_IFSC=$rr->IFSC;
            $rwone->party_holder_name=$rr->holder_name;
           }
           $ttl=0;
           foreach($query1->result() as $rwparti){
            $particular_name=$rwparti->particular_name;
            $party_type=$rwparti->party_type;
            if($party_type=='P'){
            $ttl=$ttl+$this->get_invoice_amount_ttl($rwone->invoice_id,$rwparti->id);
            }
            if($party_type=='N'){
            $ttl=$ttl-$this->get_invoice_amount_ttl($rwone->invoice_id,$rwparti->id);
            }

           }
           $rwone->ttl_amt=  $ttl;
           }
        $data['query']=$query;

	    $data['query1']=$query1;
	    $query2 =$this->db->query("select * from tbl_bank_master");
        $data['query2']=$query2;
		$this->load->view('adm_party_invoice',$data);
	}
    public function transfer_branch()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";


	    $qr=$this->db->query("select * from tbl_branch_master");
	    foreach($qr->result() as $rw){
          $branch_id=$rw->id;
          $q=$this->db->query("select sum(amount) credit_bal from ledger where to_type='4' and to_info='$branch_id'");
          foreach($q->result() as $r){
            $credit_bal=$r->credit_bal;
          }
          $q=$this->db->query("select sum(amount) debit_bal from ledger where from_type='4' and from_info='$branch_id'");
          foreach($q->result() as $r){
            $debit_bal=$r->debit_bal;
          }
         $rw->closeing=$credit_bal-$debit_bal;
         
         $q=$this->db->query("select sum(advance) advance,sum(non_refund_handling) non_refund_handling from tbl_booking_advt where lr_date='".date('Y-m-d')."' and company_id=(select company_id from tbl_branch_master where id='$branch_id')");
          foreach($q->result() as $r){
            $rw->party_advance=$r->advance+$r->non_refund_handling;
          }
         $q=$this->db->query("select sum(fuel_advance) fuel_advance,sum(own_handling_charge) own_handling_charge from tbl_booking_truck where own_party_truck='1' and lr_date='".date('Y-m-d')."' and company_id in (select company_id from tbl_branch_master where id='$branch_id') ");
          foreach($q->result() as $r){
            $rw->own_exp=$r->fuel_advance+$r->own_handling_charge;
          }
        }
	    $data['qr']=$qr;


	    if($this->input->post('branch')&&$this->input->post('amount')){
          $mode=$this->input->post('mode');

          $branch=$this->input->post('branch');
          $amount=$this->input->post('amount');
          $remark=$this->input->post('remark');
          if($mode=='1'){
             $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> '1',
               'to_type'=> '4',
               'to_info'=> $branch,
               'amount'=> $amount,
               'tran_type'=> $mode,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }
          else{
           $bank=$this->input->post('bank');
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '7',
               'from_info'=> $bank,
               'to_type'=> '4',
               'to_info'=> $branch,
               'amount'=> $amount,
               'tran_type'=> $mode,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }



          $data['green_alert']="Balance Transfered to Branch";
        }

	    $query1=$this->db->query("select *,(select bm.branch from tbl_branch_master bm where bm.id=to_info) branch_name,(select bnm.bank_name from tbl_bank_master bnm where bnm.id=from_info) bank_name from ledger where (from_type='1' or from_type='7') and to_type='4'");
        $data['query1']=$query1;
        $q3=$this->db->query("select id,branch from tbl_branch_master");
        $data['q3']=$q3;
        $query3=$this->db->query("select * from tbl_bank_master");
        $data['query3']=$query3;
		$this->load->view('adm_transfer_branch',$data);
	}
    public function get_lr_no($booking_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select  lr_no from bl_booking_lr_list where booking_id='$booking_id'");
        foreach($query->result() as $row){
        $loading_str=$loading_str.$row->lr_no."<br/>";
        }
        return $loading_str;
	}
	public function get_loading_point($route_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select (select CONCAT(address1,', ',address2) from tbl_load_unload_master where id=point_id and point_type='1') loading_point from tbl_route_list where route_id='$route_id'");
        foreach($query->result() as $row){
        if($row->loading_point!=""){
        $loading_str=$loading_str.$row->loading_point."<br/>";
        }
        }
        return $loading_str;
	}
	public function get_unloading_point($route_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select (select address1 from tbl_load_unload_master where id=point_id and point_type='2') loading_point from tbl_route_list where route_id='$route_id'");
        foreach($query->result() as $row){
        $loading_str=$loading_str.$row->loading_point."<br/>";
        }
        return $loading_str;
	}
	public function get_com_invoice_amount_ttl($inv_id=null,$particular_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $anexture_amount=0;
	    $query =$this->db->query("select  sum(com_inv_amt) anexture_amount from anexture_listing where com_inv_id='$inv_id' and particular_id='$particular_id'");
        foreach($query->result() as $row){
        $anexture_amount=$row->anexture_amount;
        }
        return $anexture_amount;
	}
	public function get_invoice_amount_ttl($inv_id=null,$particular_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $anexture_amount=0;
	    $query =$this->db->query("select  sum(lr_amount) lr_amount from anexture_listing where invoice_id='$inv_id' and particular_id='$particular_id'");
        foreach($query->result() as $row){
        $anexture_amount=$row->lr_amount;
        }
        return $anexture_amount;
	}
	public function get_bank_bal($bank_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $anexture_amount=0;
	    $query =$this->db->query("select  sum(amount) debit_bal from ledger where from_type='7' and from_info='$bank_id'");
        foreach($query->result() as $row){
        $debit_bal=$row->debit_bal;
        }
        $query =$this->db->query("select  sum(amount) credit_bal from ledger where to_type='7' and to_info='$bank_id'");
        foreach($query->result() as $row){
        $credit_bal=$row->credit_bal;
        }
        $close=$credit_bal-$debit_bal;
        echo "Current Bank Balance: ".$close;
	}

}
