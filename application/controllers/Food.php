<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Food extends CI_Controller {


	public function disp_fooding()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
        if($this->input->post('employee')&&$this->input->post('year')&&$this->input->post('month')){
         $employee=$this->input->post('employee');
         $year=$this->input->post('year');
         $month=$this->input->post('month');
         //$last_date=$year."-".$month."-01";
         $last_date=date("t", strtotime($year."-".$month."-01"));
         $data['employee']=$employee;
         $data['year']=$year;
         $data['month']=$month;
         //$sta['0']=0;
         for($i=1;$i<=$last_date;$i++){
          if($i<10){
           $j="0".$i;
          }
          else{
           $j=$i;
          }
          $sta[$i]=0;
          $cnt=$this->db->query("select count(0) cnt from emp_food_exp where emp_id='$employee' and food_date='$year-$month-$j'")->row()->cnt;
          if($cnt>0){
           $sta[$i]=$this->db->query("select status from emp_food_exp where emp_id='$employee' and food_date='$year-$month-$j'")->row()->status;
          }
         }
         $data['sta']=$sta;
         //var_dump($sta);
         //die();
         $data['last_date']=$last_date;
        }
        if($this->input->post('emp_tbl')&&$this->input->post('year_tbl')&&$this->input->post('month_tbl')){
         $employee=$this->input->post('emp_tbl');
         $year=$this->input->post('year_tbl');
         $month=$this->input->post('month_tbl');
         //$last_date=$year."-".$month."-01";
         $food_charge=$this->db->query("select food_charge from tbl_employee_master where id='$employee'")->row()->food_charge;
         $last_date=date("t", strtotime($year."-".$month."-01"));
         for($i=1;$i<=$last_date;$i++){
           if($i<10){
            $j="0".$i;
           }
           else{
            $j=$i;
           }
           if($this->input->post('chk'.$i)){
             $this->db->query("insert into emp_food_exp (emp_id,food_date,amount,otp,status) values ('$employee','$year-$month-$j','$food_charge','','1')");
           }
         }
         //$data['last_date']=$last_date;
        }
        $q=$this->db->query("select id,emp_name from tbl_employee_master where status='0' and designation='DRIVER'");
        $data['q']=$q;
		$this->load->view('disp_fooding',$data);
	}
	public function fooding_payment()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
        if($this->input->post('employee')&&$this->input->post('year')&&$this->input->post('month')){
         $employee=$this->input->post('employee');
         $year=$this->input->post('year');
         $month=$this->input->post('month');
         //$last_date=$year."-".$month."-01";
         $last_date=date("t", strtotime($year."-".$month."-01"));
         $data['employee']=$employee;
         $data['year']=$year;
         $data['month']=$month;
         //$sta['0']=0;
         for($i=1;$i<=$last_date;$i++){
          if($i<10){
           $j="0".$i;
          }
          else{
           $j=$i;
          }
          $sta[$i]=0;
          $cnt=$this->db->query("select count(0) cnt from emp_food_exp where emp_id='$employee' and food_date='$year-$month-$j'")->row()->cnt;
          if($cnt>0){
           $sta[$i]=$this->db->query("select status from emp_food_exp where emp_id='$employee' and food_date='$year-$month-$j'")->row()->status;
          }
         }
         $data['sta']=$sta;
         //var_dump($sta);
         //die();
         $data['last_date']=$last_date;
        }
        if($this->input->post('emp_tbl')&&$this->input->post('year_tbl')&&$this->input->post('month_tbl')){
         $employee=$this->input->post('emp_tbl');
         $year=$this->input->post('year_tbl');
         $month=$this->input->post('month_tbl');
         //$last_date=$year."-".$month."-01";
         $food_charge=$this->db->query("select food_charge from tbl_employee_master where id='$employee'")->row()->food_charge;
         $last_date=date("t", strtotime($year."-".$month."-01"));
         for($i=1;$i<=$last_date;$i++){
           if($i<10){
            $j="0".$i;
           }
           else{
            $j=$i;
           }
           if($this->input->post('chk'.$i)){
             $this->db->query("insert into emp_food_exp (emp_id,food_date,amount,otp,status) values ('$employee','$year-$month-$j','$food_charge','','1')");
           }
         }
         //$data['last_date']=$last_date;
        }
        $q=$this->db->query("select id,emp_name from tbl_employee_master where status='0' and designation='DRIVER'");
        $data['q']=$q;
		$this->load->view('fooding_payment',$data);
	}
	public function update_payment($emp_id,$date)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
          $otp=rand(100000,999999);
          $value=array(
           'otp'=> $otp
          );
          $this->db->where('emp_id',$emp_id);
          $this->db->where('food_date',$date);
          $this->db->update('emp_food_exp',$value);



          $reg_token=$this->db->query("select reg_token from tbl_employee_master where id='$emp_id'")->row()->reg_token;

          $this->push_notification_driver($reg_token,"Food Payment","Food For Date $date has been added and OTP is $otp",'2');
          echo $otp;
    }
    public function payment_done($emp_id,$date)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
          $otp=rand(100000,999999);
          $value=array(
           'status'=> '2'
          );
          $this->db->where('emp_id',$emp_id);
          $this->db->where('food_date',$date);
          $this->db->update('emp_food_exp',$value);
          
          
          
          $amount=$this->db->query("select amount from emp_food_exp where emp_id='$emp_id' and food_date='$date'")->row()->amount;
          if($_SESSION['mangala_user_type']=="admin"){
           $frm_type="1";
           $frm_info="1";
          }
          else{
           $frm_type="4";
           $frm_info=$_SESSION['mangala_branch_id'];
          }
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> $frm_type,
               'from_info'=> $frm_info,
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $amount,
               'tran_type'=> '1',
               'identity'=>$emp_id,
               'remark'=> "Fooding Charges Given to Employee"

           );
           $this->db->insert('ledger',$value);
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
