<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bill extends CI_Controller {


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
		$this->load->view('party_invoice',$data);
	}
    public function company_invoice()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($this->input->post('tds')&&$this->input->post('discount')){
         $inv_id=$this->input->post('inv_id');
         $tds=$this->input->post('tds');
         $discount=$this->input->post('discount');
         $gstin=$this->input->post('gstin');
         $tax=$this->input->post('tax');
         $q=$this->db->query("select count(0) cnt from company_deduction where invoice_id='$inv_id'");
         foreach($q->result() as $rr){
          $cnt=$rr->cnt;
         }
         if($cnt>0){
          $value=array(
               'tds_value'=> $tds,
               'discount_value'=> $discount,
               'gstin'=> $gstin,
               'tax'=> $tax

          );
          $this->db->where('invoice_id',$inv_id);
          $this->db->update('company_deduction',$value);
         }
         else{
          $value=array(
               'invoice_id'=> $inv_id,
               'tds_value'=> $tds,
               'discount_value'=> $discount,
               'gstin'=> $gstin,
               'tax'=> $tax

          );
          $this->db->insert('company_deduction',$value);
         }
        }
        if($this->input->post('ddit')&&$this->input->post('tit')&&$this->input->post('non_rep')&&$this->input->post('other')){
         $inv_id=$this->input->post('inv_id');
         $ddit=$this->input->post('ddit');
         $tit=$this->input->post('tit');
         $non_rep=$this->input->post('non_rep');
         $other=$this->input->post('other');
         $extra_remark=$this->input->post('remark');
         $q=$this->db->query("select count(0) cnt from company_deduction where invoice_id='$inv_id'");
         foreach($q->result() as $rr){
          $cnt=$rr->cnt;
         }
         if($cnt>0){
          $value=array(
               'ddit'=> $ddit,
               'tit'=> $tit,
               'non_rep'=> $non_rep,
               'other'=> $other,
               'extra_remark'=> $extra_remark

          );
          $this->db->where('invoice_id',$inv_id);
          $this->db->update('company_deduction',$value);
          $q=$this->db->query("select company_id from tbl_booking_truck where id in (select booking_id from anexture_listing where com_inv_id='$inv_id' )");
          foreach($q->result() as $rr){
          $company_id=$rr->company_id;
          }
          $ttl_amt=$ddit+$tit+$non_rep+$other;
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> '1',
               'to_type'=> '2',
               'to_info'=> $company_id,
               'amount'=> $ttl_amt,
               'identity'=> $inv_id,
               'remark'=> "DDIT, TIT, Non Replacement, Other Deduction fro Invoice $inv_id"

          );
          $this->db->insert('ledger',$value);
         }

        }
        if($this->input->post('amount')&&$this->input->post('pay_type')){
         $amount=$this->input->post('amount');
         $real_amount=$this->input->post('real_amount');
         $pay_type=$this->input->post('pay_type');
         $inv_id=$this->input->post('inv_id');
         $query=$this->db->query("select company_id from tbl_booking_truck where id in (select booking_id from anexture_listing where com_inv_id='$inv_id')");
         foreach($query->result() as $row){
          $company_id=$row->company_id;
         }


         if($pay_type==1){

          if($amount>$real_amount){
          $rest_amt=$amount-$real_amount;
          $this->db->query("update anexture_listing set rec_status='1' where com_inv_id='$inv_id'");
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '1',
               'to_info'=> '1',
               'amount'=> $rest_amt,
               'identity'=> 'com_adv',
               'tran_type'=> $pay_type

          );
          $this->db->insert('ledger',$value);
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '1',
               'to_info'=> '1',
               'amount'=> $real_amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'remark'=> "Payment in Cash for $inv_id"

          );
          $this->db->insert('ledger',$value);
         }
         else{
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '1',
               'to_info'=> '1',
               'amount'=> $amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'remark'=> "Payment in Cash for $inv_id"

          );
          $this->db->insert('ledger',$value);
         }
         }
         elseif($pay_type==2){
          $tran_id=$this->input->post('tran_id');
          $bank_id=$this->input->post('bank_id');
          if($amount>$real_amount){
          $rest_amt=$amount-$real_amount;
          $this->db->query("update anexture_listing set rec_status='1' where com_inv_id='$inv_id'");
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '7',
               'to_info'=> $bank_id,
               'amount'=> $amount,
               'identity'=> 'com_adv',
               'tran_type'=> $pay_type,
               'tran_id'=> $tran_id

          );
          $this->db->insert('ledger',$value);
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '7',
               'to_info'=> $bank_id,
               'amount'=> $real_amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'tran_id'=> $tran_id,
               'remark'=> "Payment in Bank for $inv_id and Tran Id $tran_id"

          );
          $this->db->insert('ledger',$value);
         }
         else{
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '7',
               'to_info'=> $bank_id,
               'amount'=> $amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'tran_id'=> $tran_id,
               'remark'=> "Payment in Bank for $inv_id and Tran Id $tran_id"

          );
          $this->db->insert('ledger',$value);
         }
         }
         elseif($pay_type==3){
           $bank_id=$this->input->post('bank_id');
           $chk_dt=$this->input->post('chk_dt');
           $chk_no=$this->input->post('chk_no');

          if($amount>$real_amount){
          $rest_amt=$amount-$real_amount;
          $this->db->query("update anexture_listing set rec_status='1' where com_inv_id='$inv_id'");
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '7',
               'to_info'=> $bank_id,
               'amount'=> $amount,
               'identity'=> 'com_adv',
               'tran_type'=> $pay_type,
               'chk_date'=> $chk_dt,
               'chk_no'=> $chk_no

          );
          $this->db->insert('ledger',$value);
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '7',
               'to_info'=> $bank_id,
               'amount'=> $real_amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'chk_date'=> $chk_dt,
               'chk_no'=> $chk_no,
               'remark'=> "Payment in Cheque for $inv_id Cheque No $chk_no"

          );
          $this->db->insert('ledger',$value);
         }
         else{
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '2',
               'from_info'=> $company_id,
               'to_type'=> '7',
               'to_info'=> $bank_id,
               'amount'=> $amount,
               'identity'=> $inv_id,
               'tran_type'=> $pay_type,
               'chk_date'=> $chk_dt,
               'chk_no'=> $chk_no,
               'remark'=> "Payment in Cheque for $inv_id Cheque No $chk_no"

          );
          $this->db->insert('ledger',$value);
         }
         }
         if($real_amount==$amount){
          $this->db->query("update anexture_listing set rec_status='1' where com_inv_id='$inv_id'");
         }
        }
        $query =$this->db->query("select (select cd.tax from company_deduction cd where cd.invoice_id=com_inv_id) tax,(select cd.extra_remark from company_deduction cd where cd.invoice_id=com_inv_id) extra_remark,(select cd.gstin from company_deduction cd where cd.invoice_id=com_inv_id) gstin,(select cd.tds_value from company_deduction cd where cd.invoice_id=com_inv_id) tds_value,(select cd.discount_value from company_deduction cd where cd.invoice_id=com_inv_id) discount_value,(select cd.ddit from company_deduction cd where cd.invoice_id=com_inv_id) ddit,(select cd.tit from company_deduction cd where cd.invoice_id=com_inv_id) tit,(select cd.non_rep from company_deduction cd where cd.invoice_id=com_inv_id) non_rep,(select cd.other from company_deduction cd where cd.invoice_id=com_inv_id) other,booking_id,gen_type,anx_date,com_inv_id,count(0) no_lr,sum(lr_amount) ttl_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where com_inv_id!='' and rec_status='0'  group by com_inv_id");
        $query1 =$this->db->query("select * from anexture_particular_master");

           foreach($query->result() as $rwone){
           

           $q=$this->db->query("select company_name from tbl_company_master where id in (select company_id from tbl_booking_truck where id='".$rwone->booking_id."')");
           foreach($q->result() as $rr){
            $rwone->company_name=$rr->company_name;
           }
           
           $q=$this->db->query("select sum(amount) paid_amt from ledger where identity='".$rwone->com_inv_id."'");
           foreach($q->result() as $rr){
            $rwone->paid_amt=$rr->paid_amt;
           }
           $ttl=0;
           foreach($query1->result() as $rwparti){
            $particular_name=$rwparti->particular_name;
            $party_type=$rwparti->party_type;
            if($rwone->gen_type=="1"){
             $ttl=$ttl+$this->get_com_invoice_amount_ttl($rwone->com_inv_id,$rwparti->id);
            }
            else{
            if($party_type=='P'){
            $ttl=$ttl+$this->get_com_invoice_amount_ttl($rwone->com_inv_id,$rwparti->id);
            }
            if($party_type=='N'){
            $ttl=$ttl-$this->get_com_invoice_amount_ttl($rwone->com_inv_id,$rwparti->id);
            }
            }
           }
           $rwone->ttl_amt=  $ttl;
           }
        $data['query']=$query;

	    $data['query1']=$query1;
        $query2=$this->db->query("select * from tbl_bank_master");
        $data['query2']=$query2;
		$this->load->view('company_invoice',$data);
	}
    public function freight_difference(){
     $this->load->helper('url');
     $this->load->library('session');
     $this->load->database();
     $query =$this->db->query("select *,(select (select tcm.company_name from tbl_company_master tcm where tcm.id=bt.company_id) from tbl_booking_truck bt where bt.id=booking_id) company_name,(select bt.route_id from tbl_booking_truck bt where bt.id=booking_id) route_id,(select bt.lr_date from tbl_booking_truck bt where bt.id=booking_id) lr_date,(select bt.shipment_no from tbl_booking_truck bt where bt.id=booking_id) shipment_no from anexture_listing where (anexture_amount-com_inv_amt)>'0' and com_inv_id!=''");
     foreach($query->result() as $row){
       $row->loading_point=$this->get_loading_point($row->route_id);
       $row->unloading_point=$this->get_unloading_point($row->route_id);
       $row->lr_no=$this->get_lr_no($row->booking_id);
     }
     $data['query']=$query;
     $this->load->view('freight_difference',$data);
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
