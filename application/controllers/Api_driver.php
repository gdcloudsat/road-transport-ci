<?php
header('Access-Control-Allow-Origin: *');
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Kolkata');
class Api_driver extends CI_Controller {

    public function login_auth($username,$password,$reg_token)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query=$this->db->query("select * from tbl_employee_master where contact='$username'");
        $sl=0;
		foreach($query->result() as $row){

           if($row->status=='1'){
            $json['error']="User Not Approved";
            $myJSON = json_encode($json);
            echo $myJSON;
           }
           elseif($row->contact==$username&&$row->password==$password){
            $json['login']="done";
            $this->db->query("update tbl_employee_master set reg_token='$reg_token' where contact='$username'");
            $myJSON = json_encode($json);
            echo $myJSON;
           }
           else{
            $json['error']="Password Mismatch";
            $myJSON = json_encode($json);
            echo $myJSON;

           }
           $sl++;
        }
        if($sl>1){
            $json['error']="Ambigious User";
            $myJSON = json_encode($json);
            echo $myJSON;
        }
        if($sl==0){
            $json['error']="No User Found";
            $myJSON = json_encode($json);
            echo $myJSON;
        }
	}
  public function change_pass($mobile_no,$new_pass)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("update tbl_employee_master set password='$new_pass' where contact='$mobile_no'");
        $json['succ']="password_changed";
        $myJSON = json_encode($json);
        echo $myJSON;
	}
  public function disp_advt($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("select *,(select tm.truck_number from tbl_truck_master tm where tm.id=party_truck_number) truck,(select tt.truck_type from tbl_truck_type_master tt where tt.id=truck_type_id) truck_type,(select cm.company_name from tbl_company_master cm where cm.id=company_id) company_name from tbl_booking_truck where driver_id=(select id from tbl_employee_master where contact='$mobile_no') order by id desc");
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         //$row->unloading_point=$this->get_unloading_point($row->route_id);
         $query1 =$this->db->query("select lr_no,(select u.address1 from tbl_load_unload_master u where u.id=point_id) point,arrival_date_time,deperature_date_time from bl_booking_lr_list where booking_id='".$row->id."'");
         $row->unloading_point=$query1->result();
        }
        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
  public function update_first_deprature($booking_id)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $this->db->query("update tbl_booking_truck set deperature_date_time='".date('Y-m-d h:i:s')."' where id='$booking_id'");
        $json['succ']="done";
        $myJSON = json_encode($json);

        echo $myJSON;
	}
  public function update_arrival($lr_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $this->db->query("update bl_booking_lr_list set arrival_date_time='".date('Y-m-d h:i:s')."' where lr_no='$lr_no'");
        $json['succ']="done";
        $myJSON = json_encode($json);

        echo $myJSON;
	}
  public function update_loc_deprature($lr_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $this->db->query("update bl_booking_lr_list set deperature_date_time='".date('Y-m-d h:i:s')."' where lr_no='$lr_no'");
        $json['succ']="done";
        $myJSON = json_encode($json);

        echo $myJSON;
	}
  public function emp_ledger($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
		$employee =$this->db->query("select id from tbl_employee_master where contact='$mobile_no'")->row()->id;
        $query =$this->db->query("select * from ledger where (from_type='5' and from_info='$employee') or (to_type='5' and to_info='$employee')");

        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
  public function foodingdata($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("select * from emp_food_exp where emp_id=(select id from tbl_employee_master where contact='$mobile_no') order by sl desc");

        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
  public function attendance($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("select * from attendance where employee_id=(select id from tbl_employee_master where contact='$mobile_no') order by id desc");

        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
  public function get_profile($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("select * from tbl_employee_master where contact='$mobile_no'");

        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
  public function set_profile($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("select * from tbl_employee_master where contact='$mobile_no'");

        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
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
	public function push_notification($reg_token=null,$title=null,$message=null,$android_channel_id=null)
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

