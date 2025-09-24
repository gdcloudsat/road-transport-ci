<?php
header('Access-Control-Allow-Origin: *');
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Kolkata');
class Api extends CI_Controller {

    public function login_auth($username,$password,$reg_token=null)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query=$this->db->query("select * from extra_user where driver_mobile='$username'");
        $sl=0;
		foreach($query->result() as $row){

           if($row->status=='0'){
            $json['error']="User Not Approved";
            $myJSON = json_encode($json);
            echo $myJSON;
           }
           elseif($row->status=='2'){
            $json['error']="Blocked by admin";
            $myJSON = json_encode($json);
            echo $myJSON;
           }
           elseif($row->driver_mobile==$username&&$row->password==$password){
            if($row->reg_token!=$reg_token){
             $this->db->query("update extra_user set reg_token='$reg_token' where driver_mobile='$username'");
            }
            //$this->push_notification($reg_token,'Login Done','test Message','5');
            $json['login']="done";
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
        $query =$this->db->query("update extra_user set password='$new_pass' where driver_mobile='$mobile_no'");
        $json['succ']="password_changed";
        $myJSON = json_encode($json);
        echo $myJSON;
	}
	public function register($transporter_name,$driver_mobile,$password,$address,$pan_no,$aadhar_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $cnt =$this->db->query("select count(0) cnt from extra_user where driver_mobile='$driver_mobile'")->row()->cnt;
        $transporter_name=utf8_decode(urldecode($transporter_name));
        $address=utf8_decode(urldecode($address));
        if($cnt==0){
        $query=$this->db->query("insert into extra_user (transporter_name,driver_mobile,password,address,pan_no,aadhar_no) values ('$transporter_name','$driver_mobile','$password','$address','$pan_no','$aadhar_no')");
        $myJSON = json_encode($query);
        }
        else{
         $json['error']="This User Already Exist";
         $myJSON = json_encode($json);
        }
        echo $myJSON;
	}
	public function disp_advt($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
		$user_sl =$this->db->query("select sl from extra_user where driver_mobile='$mobile_no'")->row()->sl;
        $query =$this->db->query("select bt.*,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type from tbl_booking_advt bt where id NOT IN (select advt_id from advt_bidding where extra_user_sl='$user_sl') and bt.status='0' and bt.from_date<='".date('Y-m-d')."' and bt.to_date>='".date('Y-m-d')."'");
        //echo "select bt.*,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type from tbl_booking_advt bt where id NOT IN (select advt_id from advt_bidding where extra_user_sl='$user_sl') and bt.status='0' and bt.from_date<='".date('Y-m-d')."' and bt.to_date>='".date('Y-m-d')."'";
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
         $q =$this->db->query("select party_freight from advt_bidding where advt_id='".$row->id."' order by sl");
         foreach($q->result() as $r){
          $row->last_party_freight=$r->party_freight;
         }
         //echo "select party_freight from advt_bidding where advt_id='".$row->id."' order by sl desc limit 0,1";
        }
        
        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
	public function bid_for_advt($mobile_no,$advt_sl,$party_freight,$advance)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $user_sl =$this->db->query("select sl from extra_user where driver_mobile='$mobile_no'")->row()->sl;
        
        $cnt =$this->db->query("select count(0) cnt from advt_bidding where advt_id='$advt_sl' and extra_user_sl='$user_sl'")->row()->cnt;
        if($cnt==0){
        $query=$this->db->query("insert into advt_bidding (advt_id,extra_user_sl,party_freight,advance) values ('$advt_sl','$user_sl','$party_freight','$advance')");
        $myJSON = json_encode($query);
        }
        else{
         $json['error']="This Bidding Already Done";
         $myJSON = json_encode($json);
        }
        echo $myJSON;
	}
	public function bid_for_advt_update($mobile_no,$advt_sl,$party_freight,$advance)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $user_sl =$this->db->query("select sl from extra_user where driver_mobile='$mobile_no'")->row()->sl;
        $query=$this->db->query("update advt_bidding set party_freight='$party_freight',advance='$advance' where advt_id='$advt_sl' and extra_user_sl='$user_sl'");
        $myJSON = json_encode($query);

        echo $myJSON;
	}
	public function bid_advt_list($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("select bt.*,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type from tbl_booking_advt bt where bt.id=(select bid.advt_id from advt_bidding bid where bid.status='0' and bid.extra_user_sl=(select sl from extra_user where driver_mobile='$mobile_no'))");
        foreach($query->result() as $row){
         $query1 =$this->db->query("select party_freight,advance from advt_bidding where advt_id='".$row->id."' and extra_user_sl=(select sl from extra_user where driver_mobile='$mobile_no')");
         foreach($query1->result() as $row1){
          $row->bid_party_freight=$row1->party_freight;
          $row->bid_advance=$row1->advance;
          $q =$this->db->query("select min(party_freight) party_freight_min from advt_bidding where advt_id='".$row->id."' order by sl desc");
          foreach($q->result() as $r){
           $row->last_party_freight=$r->party_freight_min;
          }
         }
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
	public function acc_advt_list($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("select bt.*,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type from tbl_booking_advt bt where bt.id in (select bid.advt_id from advt_bidding bid where bid.status='1' and bid.extra_user_sl=(select sl from extra_user where driver_mobile='$mobile_no'))");
        //echo "select bt.*,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type from tbl_booking_advt bt where bt.id in (select advt_id from advt_bidding where status='1' and extra_user_sl=(select sl from extra_user where driver_mobile='$mobile_no'))";
        foreach($query->result() as $row){
         $query1 =$this->db->query("select party_freight,advance from advt_bidding where advt_id='".$row->id."' and extra_user_sl=(select sl from extra_user where driver_mobile='$mobile_no')");
         foreach($query1->result() as $row1){
          $row->bid_party_freight=$row1->party_freight;
          $row->bid_advance=$row1->advance;
         }
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
	public function bidupdate_for_advt($mobile_no,$advt_sl,$driver_name,$driver_no,$truck_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
		$driver_name =utf8_decode(urldecode($driver_name));
		$driver_name=strtoupper($driver_name);
		$truck_no =utf8_decode(urldecode($truck_no));
		$truck_no =str_replace(' ', '', $truck_no);
		$truck_no=strtoupper($truck_no);
        $user_sl =$this->db->query("select sl from extra_user where driver_mobile='$mobile_no'")->row()->sl;
        $query=$this->db->query("update advt_bidding set status='2',driver_name='$driver_name',driver_no='$driver_no',truck_no='$truck_no' where advt_id='$advt_sl' and extra_user_sl='$user_sl'");
        $myJSON = json_encode($query);

        echo $myJSON;
	}


	public function fin_advt_list($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("select bt.*,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type from tbl_booking_advt bt where bt.id=(select advt_id from advt_bidding where status='3' and extra_user_sl=(select sl from extra_user where driver_mobile='$mobile_no'))");

        foreach($query->result() as $row){
         $query1 =$this->db->query("select status,party_freight,advance,driver_name,driver_no,truck_no from advt_bidding where advt_id='".$row->id."' and extra_user_sl=(select sl from extra_user where driver_mobile='$mobile_no')");
         foreach($query1->result() as $row1){
          $row->bid_party_freight=$row1->party_freight;
          $row->bid_advance=$row1->advance;
          $row->driver_name=$row1->driver_name;
          $row->driver_no=$row1->driver_no;
          $row->truck_no=$row1->truck_no;
          $row->bid_status=$row1->status;
         }
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
	public function change_truckno($advt_id,$mobile_no,$truck_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
		$this->db->query("update advt_bidding set truck_no='$truck_no' where advt_id='$advt_id' and extra_user_sl=(select sl from extra_user where driver_mobile='$mobile_no')");
	}
	public function booking_history($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $query =$this->db->query("SELECT b.*,(select lr_no from bl_booking_lr_list where booking_id=b.id) lr_number,(select truck_type from tbl_truck_type_master where id=b.truck_type_id) truck_type,(select cm.company_name from tbl_company_master cm where cm.id=b.company_id) company_name,(select lr_amount from anexture_listing a where a.booking_id=b.id and a.particular_id='1') frt,(select lr_amount from anexture_listing a where a.booking_id=b.id and a.particular_id='2') adv,(select pay_status from anexture_listing a where a.booking_id=b.id and a.particular_id='1') pay_status FROM `tbl_booking_truck` b WHERE MONTH(b.lr_date)=MONTH(CURDATE()) and b.party_id in (select id from tbl_party_master where phone='$mobile_no')");
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        //$data['query']=$query;
        //$query=$this->db->query("select * from tbl_booking_advt ")->result();
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
	public function profile_data($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');

        $query =$this->db->query("select * from extra_user where driver_mobile='$mobile_no'");
        $query1 =$this->db->query("select * from tbl_party_master where phone='$mobile_no'");
        foreach($query->result() as $row){
         foreach($query1->result() as $row1){
          $row->account_no=$row1->account_no;
          $row->bank=$row1->bank;
          $row->IFSC=$row1->IFSC;
          $row->holder_name=$row1->holder_name;
          
         }
        }
        $myJSON = json_encode($query->result());
        echo $myJSON;
	}
	public function save_profile_data($mobile_no,$transporter_name,$pan_no,$aadhar_no,$account_no,$bank,$IFSC,$holder_name)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $transporter_name=utf8_decode(urldecode($transporter_name));
        $holder_name=utf8_decode(urldecode($holder_name));
        $query=$this->db->query("update extra_user set transporter_name='$transporter_name',pan_no='$pan_no',aadhar_no='$aadhar_no' where driver_mobile='$mobile_no'");
        $query=$this->db->query("update tbl_party_master set account_no='$account_no',bank='$bank',IFSC='$IFSC',holder_name='$holder_name' where phone='$mobile_no'");
        $myJSON = json_encode($query);

        echo $myJSON;
	}
	public function upload_file($mobile_no)
	{
	    header('Access-Control-Allow-Origin: *');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
        $config['upload_path']          = './uploads/';
        $config['allowed_types']        = '*';
        $config['max_size']             = 10485760;
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('pancard'))
        {
        $error = array('error' => $this->upload->display_errors());
        }
        else
        {
        $pan_card=$this->upload->data('file_name');
        }
        $config['upload_path']          = './uploads/';
        $config['allowed_types']        = '*';
        $config['max_size']             = 10485760;
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('aadhardl'))
        {
        $error = array('error' => $this->upload->display_errors());
        }
        else
        {
        $aadhardl=$this->upload->data('file_name');
        }
        $query =$this->db->query("update extra_user set pan_img='$pan_card',aadhar_img='$aadhardl' where driver_mobile='$mobile_no'");
        echo "done";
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
           $serverAPIKey = "AAAAkFh96VI:APA91bFZiYYqiu9KilgaDfKoNQbpaxCA39jCHlDBZKg5kYTHCMcvUl59TYX5284PQjyFHd6XxX4XrltTEF0SRIu3ZgBpi8fee517nbXSeVboCSJ7AAyVrHFZ9fdboBdBgVCjRKUE5hkb";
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
