<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account extends CI_Controller {


	public function ledger()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($_SESSION['mangala_user_type']=="admin"&&$_SESSION['mangala_user_type']=="superadmin"){
          $q=$this->db->query("select sum(amount) credit_bal from ledger where to_type='1' and to_info='1'");
          foreach($q->result() as $r){
            $credit_bal=$r->credit_bal;
          }
          $q=$this->db->query("select sum(amount) debit_bal from ledger where from_type='1' and from_info='1'");
          foreach($q->result() as $r){
            $debit_bal=$r->debit_bal;
          }
          $data['credit_bal']=$credit_bal;
          $data['debit_bal']=$debit_bal;
          $data['closeing_bal']=$credit_bal-$debit_bal;
        }
        else{
          $branch_id=$_SESSION['mangala_branch_id'];
          $q=$this->db->query("select sum(amount) credit_bal from ledger where to_type='4' and to_info='$branch_id'");
          foreach($q->result() as $r){
            $credit_bal=$r->credit_bal;
          }
          $q=$this->db->query("select sum(amount) debit_bal from ledger where from_type='4' and from_info='$branch_id'");
          foreach($q->result() as $r){
            $debit_bal=$r->debit_bal;
          }
          $data['credit_bal']=$credit_bal;
          $data['debit_bal']=$debit_bal;
          $data['closeing_bal']=$credit_bal-$debit_bal;
        }
	    if($this->input->post('ledger_type')){
          $led_type=$this->input->post('ledger_type');
          if($led_type==1){
           $company=$this->input->post('company');
           $q=$this->db->query("select company_name from tbl_company_master where id='$company'");
           foreach($q->result() as $r){
            $data['company_name']=$r->company_name;
           }
           $query1=$this->db->query("select * from ledger where (from_type='2' and from_info='$company') or (to_type='2' and to_info='$company')");
           $data['query1']=$query1;
          }
          if($led_type==2){
           $party=$this->input->post('party');
           $q=$this->db->query("select party_name from tbl_party_master where id='$party'");
           foreach($q->result() as $r){
            $data['party_name']=$r->party_name;
           }
           $query2=$this->db->query("select * from ledger where (from_type='3' and from_info='$party') or (to_type='3' and to_info='$party')");
           $data['query2']=$query2;
          }
          if($led_type==3){
           $branch=$this->input->post('branch');
           $q=$this->db->query("select branch from tbl_branch_master where id='$branch'");
           foreach($q->result() as $r){
            $data['branch']=$r->branch;
           }
           $query3=$this->db->query("select * from ledger where (from_type='4' and from_info='$branch') or (to_type='4' and to_info='$branch')");
           $data['query3']=$query3;
          }
          if($led_type==4){
           $employee=$this->input->post('employee');
           $q=$this->db->query("select emp_name from tbl_employee_master where id='$employee'");
           foreach($q->result() as $r){
            $data['emp_name']=$r->emp_name;
           }
           $query4=$this->db->query("select * from ledger where (from_type='5' and from_info='$employee') or (to_type='5' and to_info='$employee')");
           $data['query4']=$query4;
          }
        }
        $q1=$this->db->query("select id,company_name from tbl_company_master");
        $data['q1']=$q1;
        $q2=$this->db->query("select id,party_name from tbl_party_master");
        $data['q2']=$q2;
        $q3=$this->db->query("select id,branch from tbl_branch_master");
        $data['q3']=$q3;
        $q4=$this->db->query("select id,emp_name from tbl_employee_master");
        $data['q4']=$q4;
        
        
        $q_p_sal=$this->db->query("select sum(amount) ttl_sal from salary_muster where status='1' and wid_status='0'");
        foreach($q_p_sal->result() as $r_p_sal){
         $data['outstanding_sal']=$r_p_sal->ttl_sal;
        }


		$this->load->view('ledger',$data);
	}
	public function admin_cash()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
        $query=$this->db->query("select * from ledger where (from_type='1' and from_info='1') or (to_type='1' and to_info='1')");
        $data['query']=$query;
        $this->load->view('admin_cash',$data);
    }
	public function transfer_to_branch()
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
		$this->load->view('transfer_to_branch',$data);
	}
	public function salary_withdraw()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('employee')&&$this->input->post('amount')){
          $employee=$this->input->post('employee');
          $amount=$this->input->post('amount');
          $remark=$this->input->post('remark');
          if($this->input->post('year')&&$this->input->post('month')){
           $year=$this->input->post('year');
           $month=$this->input->post('month');
           $this->db->query("update salary_muster set wid_status='1' where status='1' and for_month='$month' and for_year='$year' and emp_id='$employee'");
          }
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '5',
               'from_info'=> $employee,
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $amount,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          $reg_token=$this->db->query("select reg_token from tbl_employee_master where id='$employee'")->row()->reg_token;
          $this->push_notification_driver($reg_token,"Salary Paid","Salary Paid for $remark of amount $amount",'3');
          $data['green_alert']="Withdraw Done";
        }

	    $query1=$this->db->query("select *,(select em.emp_name from tbl_employee_master em where em.id=from_info) emp_name from ledger where from_type='5' ");
        $data['query1']=$query1;
        $q4=$this->db->query("select id,emp_name from tbl_employee_master");
        $data['q4']=$q4;
		$this->load->view('salary_withdraw',$data);
	}
	public function exp_entry()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('branch')&&$this->input->post('amount')){
          $branch=$this->input->post('branch');
          $amount=$this->input->post('amount');
          $remark=$this->input->post('remark');
          if($branch=="admin"){
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> '1',
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $amount,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }
          else{
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '4',
               'from_info'=> $branch,
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $amount,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }

          $data['green_alert']="Expence Done";
        }
        if($_SESSION['mangala_user_type']=="admin"){
         $query1=$this->db->query("select *,(select bm.branch from tbl_branch_master bm where bm.id=from_info) branch_name from ledger where (from_type='1' or from_type='4') and to_type='8' ");
         $data['query1']=$query1;
        }
        else{
         $query1=$this->db->query("select *,(select bm.branch from tbl_branch_master bm where bm.id=from_info) branch_name from ledger where (from_type='4' and from_info='".$_SESSION['mangala_branch_id']."') and to_type='8' ");
         //echo $this->db->last_query();
         //die();
         $data['query1']=$query1;
        }

        $q3=$this->db->query("select id,branch from tbl_branch_master");
        $data['q3']=$q3;
		$this->load->view('exp_entry',$data);
	}
    public function bank_trasaction()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('tran_type')&&$this->input->post('amount')){
          $tran_type=$this->input->post('tran_type');
          $account=$this->input->post('account');
          $amount=$this->input->post('amount');
          $remark=$this->input->post('remark');
          if($tran_type=="deposite"){
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> '1',
               'to_type'=> '7',
               'to_info'=> $account,
               'amount'=> $amount,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }
          elseif($tran_type=="withdraw"){
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '7',
               'from_info'=> $account,
               'to_type'=> '1',
               'to_info'=> '1',
               'amount'=> $amount,
               'remark'=> $remark

          );
          $this->db->insert('ledger',$value);
          }

          $data['green_alert']="Trasaction Completed";
        }
        if($this->input->post('disp_account')){
         $disp_account=$this->input->post('disp_account');
         $query1=$this->db->query("select *,(select bm.bank_name from tbl_bank_master bm where bm.id=from_info) account1,(select bm.bank_name from tbl_bank_master bm where bm.id=to_info) account2 from ledger where (from_type='7' and from_info='$disp_account') or (to_type='7' and to_info='$disp_account')");
         $data['query1']=$query1;
        }

        $q4=$this->db->query("select id,bank_name from tbl_bank_master");
        $data['q4']=$q4;
		$this->load->view('bank_trasaction',$data);
	}
	
	public function get_emp_dtls($emp_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $anexture_amount=0;
        $query =$this->db->query("select * from ledger where (from_type='5' and from_info='$emp_id') or (to_type='5' and to_info='$emp_id')");
        $clsing_bal=0;
        foreach($query->result() as $row){
         if($row->from_type=="5"){
          $clsing_bal=$clsing_bal-$row->amount;
         }
         if($row->to_type=="5"){
          $clsing_bal=$clsing_bal+$row->amount;
         }
        }
        echo "Current Balance: ".$clsing_bal."<br>";
	    $query =$this->db->query("select * from tbl_employee_master where id='$emp_id'");
        foreach($query->result() as $row){
        echo "Account No: ".$row->account_no."<br>";
        echo "Bank Name: ".$row->bank_name."<br>";
        echo "Holder Name: ".$row->holder_name."<br>";
        echo "Ifsc Code: ".$row->ifsc_code."<br>";
        }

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
    public function push_notification_driver($reg_token=null,$title=null,$message=null,$android_channel_id=null)
	{
           $chnl_id="";
           $serverAPIKey = "AAAApwDD8CI:APA91bGQ7Yi_sPioTIoRsfAkZzuuocvBqKickOwusN63GNuhsbHQhaHp1yQQ2DBPsdLvegQsmRdN8tundGRG1htEb8mqoQlMDYLm7iDuYq8qHKUOTTFzOGxbx6-3cQ46WSIhyy5fUP2v";
           //$reg_token= "c7IVYw4Cj9o:APA91bF_ri9CLiDdZ3Cg787VdObyJ8v7bTeRH5LevVWx2WnbDoN6IkgNUFujkRiAHgIXnSAtLuFXhXNdWicQzknSs_XEpJbQedNfyzsWJJ1Hqt3ZlRMoDmZAFF8m96prJsQuBTf4ZSsN";

           $image= null;
           if($android_channel_id!=null)
           {
           $chnl_id=$android_channel_id;
	 	   }
	 	   //$chnl_id="123";
           $url = 'https://fcm.googleapis.com/fcm/send';

	        //building headers for the request
	        $headers = array(
	            'Authorization: key='. $serverAPIKey,
	            'Content-Type: application/json'
	        );

	        //Initializing curl to open a connection
	        $ch = curl_init();

	        //Setting the curl url
	        curl_setopt($ch, CURLOPT_URL, $url);

	        //setting the method as post
	        curl_setopt($ch, CURLOPT_POST, true);

	        //adding headers
	        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

	        //disabling ssl support
	        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

	        $gcmRegIds = array($reg_token);
	       // $messagearray = array("message" => $message , "title" => $title , "image" => $image);
	        $messagearray = array();
	        $messagearray['data']['title'] = $title;
	        $messagearray['data']['message'] = $message;
	        $messagearray['data']['image'] = $image;
	        if($chnl_id!="")
           {
           $messagearray['data']['channel_id'] = $chnl_id;
	 	   }
	        //adding the fields in json format
	         $fields = array(
	             'registration_ids' => $gcmRegIds,
	             'data' => $messagearray,
	        );

	        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

	        //finally executing the curl request
	        $result = curl_exec($ch);
	        if ($result === FALSE) {
	           die('Curl failed: ' . curl_error($ch));
	        }
	        curl_close($ch);
            //echo $result;
    }
}
