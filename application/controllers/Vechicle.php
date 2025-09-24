<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vechicle extends CI_Controller {


	public function vech_expence()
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
          $mode=$this->input->post('mode');
          if($mode==1){
           $value=array(
               'truck_id'=> $truck,
               'valid_form'=> $from_date,
               'valid_upto'=> $to_date,
               'amount'=> $amount,
               'expence_id'=> $exp_type,
               'info'=> $remark,
               'payment_mode'=> $mode

          );
          $this->db->insert('tbl_vechile_expence',$value);
          $exp_id=$this->db->insert_id();
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> '1',
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $amount,
               'identity'=> $exp_id,
               'tran_type'=>$mode,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }
          elseif($mode==2){
          $bank=$this->input->post('bank');
          $tran_id=$this->input->post('tran_id');
           $value=array(
               'truck_id'=> $truck,
               'valid_form'=> $from_date,
               'valid_upto'=> $to_date,
               'amount'=> $amount,
               'expence_id'=> $exp_type,
               'info'=> $remark,
               'payment_mode'=> $mode,
               'bank'=> $bank,
               'tran_id'=> $tran_id

          );
          $this->db->insert('tbl_vechile_expence',$value);
          $exp_id=$this->db->insert_id();
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '7',
               'from_info'=> $bank,
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $amount,
               'identity'=> $exp_id,
               'tran_type'=>$mode,
               'tran_id'=>$tran_id,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }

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
        $query1=$this->db->query("select id,truck_number from tbl_truck_master");
        $data['query1']=$query1;
        $query2=$this->db->query("select id,particular_name from tbl_particular_master");
        $data['query2']=$query2;
        $query3=$this->db->query("select * from tbl_bank_master");
        $data['query3']=$query3;
		$this->load->view('vech_expence',$data);
	}
	public function vech_maintenance()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($this->input->post('truck')&&$this->input->post('exp')&&$this->input->post('exp_date')&&$this->input->post('amount')&&$this->input->post('remark')){
          $truck=$this->input->post('truck');
          $exp=$this->input->post('exp');
          $exp_date=$this->input->post('exp_date');
          $amount=$this->input->post('amount');
          $remark=$this->input->post('remark');
          $mode=$this->input->post('mode');
          
          if($mode==1){
           $value=array(
               'truck_id'=> $truck,
               'expences'=> $exp,
               'expence_date'=> $exp_date,
               'amount'=> $amount,
               'remark'=> $remark,
               'payment_mode'=> $mode

          );
          $this->db->insert('tbl_vechile_maintainance',$value);
          $exp_id=$this->db->insert_id();
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> '1',
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $amount,
               'identity'=> $exp_id,
               'tran_type'=>$mode,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }
          elseif($mode==2){
          $bank=$this->input->post('bank');
          $tran_id=$this->input->post('tran_id');
           $value=array(
               'truck_id'=> $truck,
               'expences'=> $exp,
               'expence_date'=> $exp_date,
               'amount'=> $amount,
               'remark'=> $remark,
               'payment_mode'=> $mode,
               'bank'=> $bank,
               'tran_id'=> $tran_id

          );
          $this->db->insert('tbl_vechile_maintainance',$value);
          $exp_id=$this->db->insert_id();
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '7',
               'from_info'=> $bank,
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $amount,
               'identity'=> $exp_id,
               'remark'=> $remark,
               'tran_type'=>$mode,
               'tran_id'=>$tran_id

          );
          $this->db->insert('ledger',$value);
          }
          
          
          $data['green_alert']="Expence Entry Done";
        }
        if($this->input->post('edit_truck')&&$this->input->post('edit_exp')&&$this->input->post('edit_exp_date')&&$this->input->post('edit_amount')&&$this->input->post('edit_remark')){
          $truck=$this->input->post('edit_truck');
          $exp=$this->input->post('edit_exp');
          $exp_date=$this->input->post('edit_exp_date');
          $amount=$this->input->post('edit_amount');
          $remark=$this->input->post('edit_remark');
          $exp_id=$this->input->post('exp_id');
          $value=array(
               'truck_id'=> $truck,
               'expences'=> $exp,
               'expence_date'=> $exp_date,
               'amount'=> $amount,
               'remark'=> $remark

          );
          $this->db->where('id',$exp_id);
          $this->db->update('tbl_vechile_maintainance',$value);

          $data['green_alert']="Expence Updated";
        }
        $query=$this->db->query("select vm.*,(select tm.truck_number from tbl_truck_master tm where tm.id=vm.truck_id) truck_number,(select tm.truck_name from tbl_truck_master tm where tm.id=vm.truck_id) truck_name from tbl_vechile_maintainance vm");
        $data['query']=$query;
        $query1=$this->db->query("select id,truck_number from tbl_truck_master");
        $data['query1']=$query1;
        $query3=$this->db->query("select * from tbl_bank_master");
        $data['query3']=$query3;
		$this->load->view('vech_maintenance',$data);
	}

}
