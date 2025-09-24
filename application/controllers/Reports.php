<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {


	public function gross_pl_report()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    
	    if($this->input->post('filter')){
          
          $this->db->select('*,(select tttm.truck_type from tbl_truck_type_master tttm where tttm.id=truck_type_id) truck_size');
          $this->db->from('tbl_booking_truck');
          if($this->input->post('filter_from_date')&&$this->input->post('filter_to_date')){
          $this->db->where('lr_date>=', $this->input->post('filter_from_date'));
          $this->db->where('lr_date<=', $this->input->post('filter_to_date'));
          }
          if($this->input->post('truck_type')){
          $this->db->where('own_party_truck', $this->input->post('truck_type'));
          }
          if($this->input->post('company')){
          $this->db->where('company_id', $this->input->post('company'));
          }
          if($this->input->post('filter_type')){
           $data['filter_type']=$this->input->post('filter_type');
          }
          $query = $this->db->get();
        }
        else{
        $query =$this->db->query("select *,(select tttm.truck_type from tbl_truck_type_master tttm where tttm.id=truck_type_id) truck_size from tbl_booking_truck order by lr_date desc");
        }
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
         $row->lr_no=$this->get_lr_no($row->id);
         $row->truck_no=$this->get_truck_no($row->id);
        }
        $data['query']=$query;
        $q=$this->db->query("select * from tbl_company_master");
        $data['q']=$q;
		$this->load->view('gross_pl_report',$data);
	}
    public function adv_payment_report()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('filter')){

          $this->db->select('*,(select tpm.party_name from tbl_party_master tpm where tpm.id=party_id) party_name');
          $this->db->from('tbl_booking_truck');
          $this->db->where('party_id!=', '0');
          if($this->input->post('filter_from_date')&&$this->input->post('filter_to_date')){
          $this->db->where('lr_date>=', $this->input->post('filter_from_date'));
          $this->db->where('lr_date<=', $this->input->post('filter_to_date'));
          }
          if($this->input->post('party')){
          $this->db->where('party_id', $this->input->post('party'));
          }
          if($this->input->post('company')){
          $this->db->where('company_id', $this->input->post('company'));
          }

          $query = $this->db->get();
        }
        else{
         $query =$this->db->query("select *,(select tpm.party_name from tbl_party_master tpm where tpm.id=party_id) party_name from tbl_booking_truck where party_id!='0' order by lr_date desc");
        }


        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
         $row->lr_no=$this->get_lr_no($row->id);
        }
        $data['query']=$query;
        $q=$this->db->query("select * from tbl_company_master");
        $data['q']=$q;
        $q1=$this->db->query("select * from tbl_party_master");
        $data['q1']=$q1;
		$this->load->view('adv_payment_report',$data);
	}
	public function gst_file()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('filter')){
	     $company=$this->input->post('company');
         $query =$this->db->query("select *,sum(com_inv_amt) ttl_com_inv_amt,(select cd.gstin from company_deduction cd where cd.invoice_id=com_inv_id) gstin,(select (select tcm.company_name from tbl_company_master tcm where tcm.id=tbt.company_id) from tbl_booking_truck tbt where tbt.id=booking_id) company_name from anexture_listing where com_inv_id!='' and booking_id in (select id from tbl_booking_truck tbt where tbt.company_id='$company') group by com_inv_id order by com_inv_id desc");
        }
        else{
        $query =$this->db->query("select *,sum(com_inv_amt) ttl_com_inv_amt,(select cd.gstin from company_deduction cd where cd.invoice_id=com_inv_id) gstin,(select (select tcm.company_name from tbl_company_master tcm where tcm.id=tbt.company_id) from tbl_booking_truck tbt where tbt.id=booking_id) company_name from anexture_listing where com_inv_id!='' group by com_inv_id order by com_inv_id desc");
        }
        $data['query']=$query;
        $q=$this->db->query("select * from tbl_company_master");
        $data['q']=$q;
        $this->load->view('gst_file',$data);
	}
	public function party_transaction_report()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('filter')){
          $data['paid_status']=$this->input->post('p_status');
          $this->db->select('bt.*,(select tpm.party_name from tbl_party_master tpm where tpm.id=bt.party_id) party_name,(select al.invoice_id from anexture_listing al where al.booking_id=bt.id limit 0,1) invoice_id');
          $this->db->from('tbl_booking_truck bt');
          $this->db->where('bt.party_id!=', '0');
          if($this->input->post('slip_status')!=""){
          $this->db->where('bt.lr_slip_up', $this->input->post('slip_status'));
          }
          if($this->input->post('filter_from_date')&&$this->input->post('filter_to_date')){
          $this->db->where('bt.lr_date>=', $this->input->post('filter_from_date'));
          $this->db->where('bt.lr_date<=', $this->input->post('filter_to_date'));
          }
          if($this->input->post('party')){
          $this->db->where('bt.party_id', $this->input->post('party'));
          }

          $query = $this->db->get();
          //echo $this->db->last_query();
          //die();
        }
        else{
        $query =$this->db->query("select bt.*,(select tpm.party_name from tbl_party_master tpm where tpm.id=bt.party_id) party_name,(select al.invoice_id from anexture_listing al where al.booking_id=bt.id limit 0,1) invoice_id from tbl_booking_truck bt where bt.party_id!='0' order by bt.lr_date desc");
        }
        $query1 =$this->db->query("select * from anexture_particular_master");
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
         $row->pay_status=$this->get_pay_status($row->invoice_id);
         $row->lr_no=$this->get_lr_no($row->id);
         foreach($query1->result() as $row1){
            $particular_name=$row1->particular_name;
            $row->$particular_name=$this->get_party_invoice_amount($row->id,$row1->id);
         }
        }
        $data['query']=$query;
        $data['query1']=$query1;
        
        $q_c=$this->db->query("select * from tbl_company_master");
        $data['q_c']=$q_c;
        $q_p=$this->db->query("select * from tbl_party_master");
        $data['q_p']=$q_p;
		$this->load->view('party_transaction_report',$data);
	}
	public function company_transaction_report()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('filter')){

          $this->db->select('bt.*,(select ttm.truck_number from tbl_truck_master ttm where ttm.id=bt.party_truck_number) truck_no,(select tcm.company_name from tbl_company_master tcm where tcm.id=bt.company_id) company_name,(select al.com_inv_id from anexture_listing al where al.booking_id=bt.id limit 0,1) invoice_id');
          $this->db->from('tbl_booking_truck bt');
          $this->db->where('bt.status', '2');
          if($this->input->post('filter_from_date')&&$this->input->post('filter_to_date')){
          $this->db->where('bt.lr_date>=', $this->input->post('filter_from_date'));
          $this->db->where('bt.lr_date<=', $this->input->post('filter_to_date'));
          }
          if($this->input->post('company')){
          $this->db->where('bt.company_id', $this->input->post('company'));
          }
          $query = $this->db->get();
        }
        else{
        $query =$this->db->query("select bt.*,(select ttm.truck_number from tbl_truck_master ttm where ttm.id=bt.party_truck_number) truck_no,(select tcm.company_name from tbl_company_master tcm where tcm.id=bt.company_id) company_name,(select al.com_inv_id from anexture_listing al where al.booking_id=bt.id limit 0,1) invoice_id from tbl_booking_truck bt where bt.status='2' order by bt.lr_date desc");
        }
        $query1 =$this->db->query("select * from anexture_particular_master");
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
         $row->rec_status=$this->get_rec_status($row->invoice_id);
         $row->lr_no=$this->get_lr_no($row->id);
         foreach($query1->result() as $row1){
            $particular_name=$row1->particular_name;
            $row->$particular_name=$this->get_com_invoice_amount($row->id,$row1->id);
         }
        }
        $data['query']=$query;
        $data['query1']=$query1;
        $q=$this->db->query("select * from tbl_company_master");
        $data['q']=$q;
		$this->load->view('company_transaction_report',$data);
	}
	public function company_payment_report()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        $query =$this->db->query("select anx_date,com_inv_id,COALESCE(sum(com_inv_amt),0) com_inv_amt,(select COALESCE(tds_value,0) from company_deduction where invoice_id=com_inv_id) tds_value,(select COALESCE(discount_value,0) from company_deduction where invoice_id=com_inv_id) discount_value from anexture_listing where com_inv_id!='' group by com_inv_id");
        $query1 =$this->db->query("select * from anexture_particular_master");

        $data['query']=$query;
        $data['query1']=$query1;
        $q=$this->db->query("select * from tbl_company_master");
        $data['q']=$q;
		$this->load->view('company_payment_report',$data);
	}
    public function lr_tracking()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('filter')){

          $this->db->select("bt.*,(select al.lr_amount from anexture_listing al where al.booking_id=bt.id and al.particular_id='1' limit 0,1) lr_amount,(select al.lr_amount from anexture_listing al where al.booking_id=bt.id and al.particular_id='2' limit 0,1) advance,(select al.com_inv_amt from anexture_listing al where al.booking_id=bt.id and al.particular_id='1' limit 0,1) com_inv_amt,(select al.com_inv_id from anexture_listing al where al.booking_id=bt.id and al.particular_id='1' limit 0,1) com_inv_id,(select al.rec_status from anexture_listing al where al.booking_id=bt.id and al.particular_id='1' limit 0,1) rec_status,(select al.invoice_id from anexture_listing al where al.booking_id=bt.id limit 0,1) invoice_id,(select al.pay_status from anexture_listing al where al.booking_id=bt.id limit 0,1) pay_status,(select tcm.company_name from tbl_company_master tcm where tcm.id=bt.company_id) company_name");
          $this->db->from('tbl_booking_truck bt');
          $this->db->where("(bt.status='2' or bt.status='3')");
          if($this->input->post('filter_from_date')&&$this->input->post('filter_to_date')){
          $this->db->where('bt.lr_date>=', $this->input->post('filter_from_date'));
          $this->db->where('bt.lr_date<=', $this->input->post('filter_to_date'));
          }
          if($this->input->post('company')){
          $this->db->where('bt.company_id', $this->input->post('company'));
          }
          $query = $this->db->get();
        }
        else{
        $query =$this->db->query("select bt.*,(select al.lr_amount from anexture_listing al where al.booking_id=bt.id and al.particular_id='1' limit 0,1) lr_amount,(select al.lr_amount from anexture_listing al where al.booking_id=bt.id and al.particular_id='2' limit 0,1) advance,(select al.com_inv_amt from anexture_listing al where al.booking_id=bt.id and al.particular_id='1' limit 0,1) com_inv_amt,(select al.com_inv_id from anexture_listing al where al.booking_id=bt.id and al.particular_id='1' limit 0,1) com_inv_id,(select al.rec_status from anexture_listing al where al.booking_id=bt.id and al.particular_id='1' limit 0,1) rec_status,(select al.invoice_id from anexture_listing al where al.booking_id=bt.id limit 0,1) invoice_id,(select al.pay_status from anexture_listing al where al.booking_id=bt.id limit 0,1) pay_status,(select tcm.company_name from tbl_company_master tcm where tcm.id=bt.company_id) company_name from tbl_booking_truck bt where (bt.status='2' or bt.status='3') order by bt.lr_date desc");
        }
        //echo $this->db->last_query();
        //die();
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);

         $row->lr_no=$this->get_lr_no($row->id);
        }
        $data['query']=$query;
        $q=$this->db->query("select * from tbl_company_master");
        $data['q']=$q;
		$this->load->view('lr_tracking',$data);
	}
	public function own_truck_pl_report()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        $query =$this->db->query("select ttm.*,(select sum((select sum(rm.route_distance) from tbl_route_master rm where rm.id=bt.route_id)) from tbl_booking_truck bt where bt.party_truck_number=ttm.id) distance,(select sum(companyfreight) from tbl_booking_truck bt where bt.party_truck_number=ttm.id) ttl_companyfreight,(select sum(fuel_advance+own_handling_charge+own_exp_charge) from tbl_booking_truck bt where bt.party_truck_number=ttm.id) ttl_run_exp from tbl_truck_master ttm");
        $data['query']=$query;
		$this->load->view('own_truck_pl_report',$data);
	}
	public function company_pl_report()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        $query =$this->db->query("select booking_id,inv_date,invoice_id	,count(0) no_lr,sum(lr_amount) ttl_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where invoice_id!='' and pay_status='0'  group by invoice_id");
        $data['query']=$query;
		$this->load->view('company_pl_report',$data);
	}
	public function get_rec_status($inv_id){
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->database();
      $status="Not Recieved";
      $query =$this->db->query("select  count(0) cnt from ledger where identity='$inv_id'");
        foreach($query->result() as $row){
        $cnt=$row->cnt;
        if($cnt>0){
         $status="partialy Recieved";
        }
      }
      $query =$this->db->query("select  rec_status from anexture_listing where com_inv_id='$inv_id'");
        foreach($query->result() as $row){
        $pay_status=$row->rec_status;
        if($pay_status==1){
         $status="Recieved";
        }
      }
     return $status;
    }
	public function get_pay_status($inv_id){
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->database();
      $status="Not Paid";
      $query =$this->db->query("select  count(0) cnt from ledger where identity='$inv_id'");
        foreach($query->result() as $row){
        $cnt=$row->cnt;
        if($cnt>0){
         $status="partialy Paid";
        }
      }
      $query =$this->db->query("select  pay_status from anexture_listing where invoice_id='$inv_id'");
        foreach($query->result() as $row){
        $pay_status=$row->pay_status;
        if($pay_status==1){
         $status="Paid";
        }
      }
     return $status;
    }
    public function get_com_invoice_amount($booking_id=null,$particular_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $anexture_amount=0;
	    $query =$this->db->query("select  com_inv_amt from anexture_listing where booking_id='$booking_id' and particular_id='$particular_id'");
        foreach($query->result() as $row){
        $anexture_amount=$row->com_inv_amt;
        }
        return $anexture_amount;
	}
	public function get_party_invoice_amount($booking_id=null,$particular_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $anexture_amount=0;
	    $query =$this->db->query("select  lr_amount from anexture_listing where booking_id='$booking_id' and particular_id='$particular_id'");
        foreach($query->result() as $row){
        $anexture_amount=$row->lr_amount;
        }
        return $anexture_amount;
	}
	public function get_unit_qun($booking_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $unit_str="";
	    $query =$this->db->query("SELECT `quntity`,(select unit from tbl_unit_master where id=unit_type) unit_name FROM `tbl_lrwise_unit_entry` WHERE lr_id in (select id from bl_booking_lr_list where booking_id='$booking_id')");
        foreach($query->result() as $row){
        $unit_str=$unit_str.$row->quntity." ".$row->unit_name."<br/>";
        }
        return $unit_str;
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
	public function get_truck_no($booking_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $truck_type =$this->db->query("select own_party_truck from tbl_booking_truck where id='$booking_id'")->row()->own_party_truck;
        if($truck_type=="1"){
         $truck_number =$this->db->query("select truck_number from tbl_truck_master where id in (select party_truck_number from tbl_booking_truck where id='$booking_id')")->row()->truck_number;
        }
        else{
         $truck_number =$this->db->query("select party_truck_number from tbl_booking_truck where id='$booking_id'")->row()->party_truck_number;
        }
        return $truck_number;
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
}
