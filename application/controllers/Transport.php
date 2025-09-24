<?php
ini_set('default_socket_timeout', 6000000000);
set_time_limit(6000000000);
defined('BASEPATH') OR exit('No direct script access allowed');

class Transport extends CI_Controller {

	public function route_access_managment()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('route_name')&&$this->input->post('user')){
          $route_name=$this->input->post('route_name');
          $user=$this->input->post('user');
          $value=array(
           'route_id'=> $route_name,
           'user_id'=> $user,
           'route_book_status'=> '1',
           'created_by'=> '1',
           'created_date'=> date('Y-m-d H:i:s')
          );
          $this->db->insert('tbl_branch_route_access',$value);
        }
	    $query =$this->db->query("select bra.*,(select (select tcm.company_name from tbl_company_master tcm where tcm.id=rm.company_id) from tbl_route_master rm where rm.id=bra.route_id) company_name,(select rm.description from tbl_route_master rm where rm.id=bra.route_id) route_name,(select u.email from tbl_users u where u.id=bra.user_id) user_mail from tbl_branch_route_access bra where bra.route_book_status='1'");
	    $data['query']=$query;
        $query1 =$this->db->query("select * from tbl_route_master where id in (select route_id from tbl_route_list where point_type='2')");
	    $data['query1']=$query1;
	    $query2 =$this->db->query("select * from tbl_users where status='0' and user_type!='admin'");
	    $data['query2']=$query2;

		if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_route_access']==1){
          $this->load->view('route_access_managment',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }
	}
	public function booking_truck($order_type=null,$book_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($_SESSION['mangala_user_type']=="admin"){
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
	    if($this->input->post('edit_sub')){
          $booking_id=$this->input->post('booking_id');
          $own_part_truck_type=$this->input->post('own_part_truck_type');
          $shipment_no=$this->input->post('edit_shipment_no');
          $waybill_no=$this->input->post('edit_waybill_no');
          $truck_size=$this->input->post('edit_truck_size');
          

          if($own_part_truck_type==1){
          $truck_number=$this->input->post('edit_truck_number1');
          $driver=$this->input->post('edit_driver1');
          $fuel_adv=$this->input->post('edit_fuel_adv1');
          $hand_charge=$this->input->post('edit_hand_charge1');
          $exp_charge=$this->input->post('edit_exp_charge1');
          $driver_number=$this->input->post('edit_driver_number1');
          $value=array(
           'shipment_no'=> $shipment_no,
           'waybill_no'=> $waybill_no,
           'truck_type_id'=> $truck_size,
           'own_party_truck'=> $own_part_truck_type,
           'party_truck_number'=> $truck_number,
           'driver_id'=> $driver,
           'driver_number'=> $driver_number,
           'fuel_advance'=> $fuel_adv,
           'own_handling_charge'=> $hand_charge,
           'own_exp_charge'=> $exp_charge,
          );
          $this->db->where('id',$booking_id);
          $this->db->update('tbl_booking_truck',$value);
          
          $value=array(
               'amount'=> $fuel_adv
           );
           $this->db->where('identity',$booking_id);
           $this->db->like('remark',"Fuel Advance");
           $this->db->update('ledger',$value);
           
          $value=array(
               'amount'=> $hand_charge
           );
           $this->db->where('identity',$booking_id);
           $this->db->like('remark',"Handling Charge");
           $this->db->update('ledger',$value);

          $value=array(
               'amount'=> $exp_charge
           );
           $this->db->where('identity',$booking_id);
           $this->db->like('remark',"Own Expence");
           $this->db->update('ledger',$value);
          
          }
          else{
          $truck_number=$this->input->post('edit_truck_number2');
          $party=$this->input->post('edit_party2');
          $party_freight=$this->input->post('edit_party_freight2');
          $advance=$this->input->post('edit_advance2');
          $hand_charge=$this->input->post('edit_hand_charge2');
          $driver_number=$this->input->post('edit_driver_number2');
          $value=array(
           'shipment_no'=> $shipment_no,
           'waybill_no'=> $waybill_no,
           'truck_type_id'=> $truck_size,
           'own_party_truck'=> $own_part_truck_type,
           'party_truck_number'=> $truck_number,
           'driver_number'=> $driver_number,
           'party_id'=> $party,
           'own_handling_charge'=> $hand_charge,
           'party_freight'=> $party_freight,
           'advance'=> $advance
          );
          $this->db->where('id',$booking_id);
          $this->db->update('tbl_booking_truck',$value);
          
          $value=array(
               'amount'=> $advance
           );
           $this->db->where('identity',$booking_id);
           $this->db->like('remark',"Party Advance");
           $this->db->update('ledger',$value);
           
          $value=array(
               'amount'=> $hand_charge
           );
           $this->db->where('identity',$booking_id);
           $this->db->like('remark',"Handling Charge");
           $this->db->update('ledger',$value);
          }
          $data['green_alert']="Booking Updated";
        }
	    
	    
	    
        if($order_type=='del'&&$book_id!=null){
         $this->db->query("delete from tbl_lrwise_unit_entry where lr_id in (select id from bl_booking_lr_list where booking_id='$book_id')");
         $this->db->query("delete from bl_booking_lr_list where booking_id='$book_id'");
         $this->db->query("delete from tbl_booking_truck where id='$book_id'");
         $this->db->query("delete from ledger where identity='$book_id'");
        }
        if($order_type=='get_entry'&&$book_id!=null){
         $this->db->query("update tbl_booking_truck set get_entry_status='1' where id='$book_id'");

        }
        if($order_type=='fol'&&$book_id!=null){

         $this->db->query("update tbl_booking_truck set status='1',dep_status='0' where id='$book_id'");
        }
        if($this->input->post('admin_route')&&$this->input->post('shipment_no')&&$this->input->post('truck_size')){
          $admin_route=$this->input->post('admin_route');
          $shipment_no=$this->input->post('shipment_no');
          $waybill_no=$this->input->post('waybill_no');
          //$company=$this->input->post('company');
          $truck_size=$this->input->post('truck_size');
          $owner_type=$this->input->post('owner_type');
          $q=$this->db->query("select company_id from tbl_route_master where id='$admin_route'");
          foreach($q->result() as $rw){
           $company=$rw->company_id;
          }
          if($owner_type==1){
          $truck_number=$this->input->post('truck_number1');
          $driver=$this->input->post('driver1');
          $fuel_adv=$this->input->post('fuel_adv1');
          $hand_charge=$this->input->post('hand_charge1');
          $exp_charge=$this->input->post('exp_charge1');
          $driver_number=$this->input->post('driver_number1');
          $party="";
          $party_freight="";
          $advance="";
          }
          else{
          $truck_number=$this->input->post('truck_number2');
          $driver="";
          $fuel_adv="";
          $exp_charge="";
          $party=$this->input->post('party2');
          $party_freight=$this->input->post('party_freight2');
          $advance=$this->input->post('advance2');
          $hand_charge=$this->input->post('hand_charge2');
          $driver_number=$this->input->post('driver_number2');
          }
          $q=$this->db->query("select freight_amount from tbl_route_freight where route_id='$admin_route' and truck_type_id='$truck_size'");
          foreach($q->result() as $rw){
           $freight_amount=$rw->freight_amount;
          }
          $value=array(
           'lr_date'=> date('Y-m-d'),
           'shipment_no'=> $shipment_no,
           'waybill_no'=> $waybill_no,
           'company_id'=> $company,
           'route_id'=> $admin_route,
           'truck_type_id'=> $truck_size,
           'own_party_truck'=> $owner_type,
           'party_truck_number'=> $truck_number,
           'driver_id'=> $driver,
           'driver_number'=> $driver_number,
           'party_id'=> $party,
           'fuel_advance'=> $fuel_adv,
           'own_handling_charge'=> $hand_charge,
           'refundable_handling'=>'0',
           'own_exp_charge'=> $exp_charge,
           'party_freight'=> $party_freight,
           'companyfreight'=> $freight_amount,
           'advance'=> $advance

          );
          $this->db->insert('tbl_booking_truck',$value);
          $booking_id=$this->db->insert_id();
          
          $brnch_id_db=$this->db->query("select id from tbl_branch_master where company_id='$company'")->row()->id;
          $Truck_Type=$this->db->query("select truck_type from tbl_truck_type_master where id='$truck_size'")->row()->truck_type;
          if($owner_type==1){
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '4',
               'from_info'=> $brnch_id_db,
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $fuel_adv,
               'tran_type'=> '1',
               'identity'=>$booking_id,
               'remark'=> "Fuel Advance Own Truck. Truck Type: $Truck_Type and Unloading Point: ".$this->get_unloading_point($admin_route)

           );
           $this->db->insert('ledger',$value);
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '4',
               'from_info'=> $brnch_id_db,
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $hand_charge,
               'tran_type'=> '1',
               'identity'=>$booking_id,
               'remark'=> "Handling Charge for Own Truck. Truck Type: $Truck_Type and Unloading Point: ".$this->get_unloading_point($admin_route)

           );
           $this->db->insert('ledger',$value);

          }
          else{
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '4',
               'from_info'=> $brnch_id_db,
               'to_type'=> '3',
               'to_info'=> $party,
               'amount'=> $advance,
               'tran_type'=> '1',
               'identity'=>$booking_id,
               'remark'=> "Party Advance. Truck Type: $Truck_Type and Unloading Point: ".$this->get_unloading_point($admin_route)

           );
           $this->db->insert('ledger',$value);
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '4',
               'from_info'=> $brnch_id_db,
               'to_type'=> '3',
               'to_info'=> $party,
               'amount'=> $hand_charge,
               'tran_type'=> '1',
               'identity'=>$booking_id,
               'remark'=> "Handling Charge for Party Truck. Truck Type: $Truck_Type and Unloading Point: ".$this->get_unloading_point($admin_route)

           );
           $this->db->insert('ledger',$value);
          }
          //$max_lr_no="0000";
          //$q=$this->db->query("select max(SUBSTRING(lr_no,9,4)) max_lr_no from bl_booking_lr_list");
          /*foreach($q->result() as $rw){
            $max_lr_no=$rw->max_lr_no;
          } */
          //$max_lr_no++;

          $q=$this->db->query("select point_id from tbl_route_list where route_id='$admin_route' and point_type='2'");
          foreach($q->result() as $rw){
          //$new_lr_str=str_pad($_SESSION['mangala_branch_id'], 2, '0', STR_PAD_LEFT).date('ymd').str_pad($max_lr_no, 4, '0', STR_PAD_LEFT);
           $point_id=$rw->point_id;
           $value=array(
           'booking_id'=> $booking_id,
           //'lr_no'=> $new_lr_str,
           'point_id'=> $point_id
           );
           $this->db->insert('bl_booking_lr_list',$value);
           //$max_lr_no++;
          }
          $query =$this->db->query("select id from anexture_particular_master");
         foreach($query->result() as $row){
          if($row->id==1){
           $value=array(
           'particular_id'=> $row->id,
           'booking_id'=> $booking_id,
           'lr_amount'=> $party_freight,
           'anexture_amount'=> $freight_amount,
           'status'=> '1'
           );
           $this->db->insert('anexture_listing',$value);
          }
          elseif($row->id==2){
           $value=array(
           'particular_id'=> $row->id,
           'booking_id'=> $booking_id,
           'lr_amount'=> $advance,
           'anexture_amount'=> '0',
           'status'=> '1'
           );
           $this->db->insert('anexture_listing',$value);
          }
          elseif($row->id==3){
           $value=array(
           'particular_id'=> $row->id,
           'booking_id'=> $booking_id,
           'lr_amount'=> $hand_charge,
           'anexture_amount'=> '0',
           'status'=> '1'
           );
           $this->db->insert('anexture_listing',$value);
          }
          else{
          $value=array(
           'particular_id'=> $row->id,
           'booking_id'=> $booking_id
           );
           $this->db->insert('anexture_listing',$value);
          }
         }
          $_SESSION['green_alert']="Booking Done";
          //die();
          redirect(base_url("Transport/booking_truck"));
        }





        if($this->input->post('lr_create_submit')){
          $count=$this->input->post('lr_count');
          $status_booking_id=$this->input->post('status_booking_id');

          $max_lr_no="0000";
          $q=$this->db->query("select max(SUBSTRING(lr_no,8,4)) max_lr_no from bl_booking_lr_list where SUBSTRING(lr_no,2,2)='".str_pad($_SESSION['mangala_branch_id'], 2, '0', STR_PAD_LEFT)."'");
          foreach($q->result() as $rw){
            $max_lr_no=$rw->max_lr_no;
          }
          for($i=1;$i<=$count;$i++){
           if($this->input->post('seq'.$i)!=null){
           $new_max_lr_no=$max_lr_no+$this->input->post('seq'.$i);
           if(date('m')<4){
             $fin_year=(date('y')-1).date('y');
           }
           else{
             $fin_year=date('y').(date('y')+1);
           }
           $new_lr_str="1".str_pad($_SESSION['mangala_branch_id'], 2, '0', STR_PAD_LEFT).$fin_year.str_pad($new_max_lr_no, 4, '0', STR_PAD_LEFT);
           $value=array(
           'lr_no'=> $new_lr_str
           );
           $this->db->where('id',$this->input->post('bklistid'.$i));
           $this->db->update('bl_booking_lr_list',$value);
           }
          }
          $this->db->query("update tbl_booking_truck set dep_status='1' where id='$status_booking_id'");
          $_SESSION['green_alert']="LR Creation Done";
          $reg_token="";
          $reg_token_q=$this->db->query("select reg_token from tbl_employee_master where id=(select driver_id from tbl_booking_truck where id='$status_booking_id')");
          foreach($reg_token_q->result() as $reg_token_r){
           $reg_token=$reg_token_r->reg_token;
          }
          $branch_name_data=$this->db->query("select branch from tbl_branch_master where company_id=(select company_id from tbl_booking_truck where id='$status_booking_id')")->row()->branch;
          $this->push_notification_driver($reg_token,"New Booking","Please go to Loading Point $branch_name_data",'1');
          redirect(base_url("Transport/booking_truck"));
        }
        if($this->input->post('set_handling')){
          $refund_handling=$this->input->post('refund_handling');
          $shipment_no=$this->input->post('shipment_no');
          $waybill_no=$this->input->post('waybill_no');
          $status_booking_id=$this->input->post('status_booking_id');
          $query=$this->db->query("select bt.*,(select t.truck_type from tbl_truck_type_master t where t.id=bt.truck_type_id) truck_type,(select b.id from tbl_branch_master b where b.company_id=bt.company_id) brnch_id_db from tbl_booking_truck bt where bt.id='$status_booking_id'");
          foreach($query->result() as $row){
           $own_party_truck=$row->own_party_truck;
           $brnch_id_db=$row->brnch_id_db;
           $party_id=$row->party_id;
           $truck_type=$row->truck_type;
           $route_id=$row->route_id;
          }
          $this->db->query("update tbl_booking_truck set shipment_no='$shipment_no',waybill_no='$waybill_no',refundable_handling='$refund_handling' where id='$status_booking_id'");
          //echo "update tbl_booking_truck set shipment_no='$shipment_no' and waybill_no='$waybill_no' and refundable_handling='$refund_handling' where id='$status_booking_id'";
          $value=array(

           'anexture_amount'=> $refund_handling
           );
           $this->db->where('particular_id','3');
           $this->db->where('booking_id',$status_booking_id);
           $this->db->update('anexture_listing',$value);
           if($own_party_truck==1){
            $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '4',
               'from_info'=> $brnch_id_db,
               'to_type'=> '8',
               'to_info'=> '1',
               'amount'=> $refund_handling,
               'tran_type'=> '1',
               'identity'=>$status_booking_id,
               'remark'=> "Refundable Handling Charge for Own Truck. Truck Type: $truck_type and Unloading Point: ".$this->get_unloading_point($route_id)

           );
           }
           else{
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '4',
               'from_info'=> $brnch_id_db,
               'to_type'=> '3',
               'to_info'=> $party_id,
               'amount'=> $refund_handling,
               'tran_type'=> '1',
               'identity'=>$status_booking_id,
               'remark'=> "Refundable Handling Charge for Party Truck. Truck Type: $truck_type and Unloading Point: ".$this->get_unloading_point($route_id)

           );
           }
           $this->db->insert('ledger',$value);

          $_SESSION['green_alert']="Handling Saved";
          //redirect(base_url("Transport/booking_truck"));
        }
        if($_SESSION['mangala_user_type']=='admin'){
	    $query =$this->db->query("select bt.id booking_id,bt.*,(select tn.truck_number from tbl_truck_master tn where tn.id=bt.party_truck_number) party_truck_number1,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.status='0' and is_deleted='0'");
	    }
	    else{
        $query =$this->db->query("select bt.id booking_id,bt.*,(select tn.truck_number from tbl_truck_master tn where tn.id=bt.party_truck_number) party_truck_number1,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.status='0' and company_id in (select tbm.company_id from tbl_branch_master tbm where tbm.id='".$_SESSION['mangala_branch_id']."') and is_deleted='0'");
        }
        foreach($query->result() as $row){
         $row->lr_str=$this->get_lr_no($row->id);
         $row->unit_str=$this->get_unit_qun($row->id);
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        $data['query']=$query;
        $query1 =$this->db->query("select * from tbl_route_master");
	    $data['query1']=$query1;
        $query2 =$this->db->query("select * from tbl_company_master");
	    $data['query2']=$query2;
	    $query3 =$this->db->query("select * from tbl_truck_type_master");
	    $data['query3']=$query3;
	    $query4 =$this->db->query("select * from tbl_truck_master");
	    $data['query4']=$query4;
	    $query5 =$this->db->query("select * from tbl_employee_master where designation='DRIVER'");
	    $data['query5']=$query5;
	    $query6 =$this->db->query("select * from tbl_party_master");
	    $data['query6']=$query6;
	    $query7 =$this->db->query("select *,(select lum.address1 from tbl_load_unload_master lum where lum.id=point_id) point_name from bl_booking_lr_list");
	    $data['query7']=$query7;
	    
	    $query8 =$this->db->query("select bra.*,(select rm.description from tbl_route_master rm where rm.id=bra.route_id) r_name from tbl_branch_route_access bra where bra.user_id='".$_SESSION['mangala_id']."' and bra.route_book_status='1'");
	    $data['query8']=$query8;
	    
	    $this->db->select('ttm.*,rf.route_id');
        $this->db->from('tbl_truck_type_master ttm');
        $this->db->join('tbl_route_freight rf', 'rf.truck_type_id = ttm.id');
        $query9 = $this->db->get();
        $data['query9']=$query9;
	    $max_lr_no="0000";
        $q=$this->db->query("select max(SUBSTRING(lr_no,8,4)) max_lr_no from bl_booking_lr_list where SUBSTRING(lr_no,2,2)='".str_pad($_SESSION['mangala_branch_id'], 2, '0', STR_PAD_LEFT)."'");
        //echo "select max(SUBSTRING(lr_no,7,4)) max_lr_no from bl_booking_lr_list where SUBSTRING(lr_no,1,2)='".str_pad($_SESSION['mangala_branch_id'], 2, '0', STR_PAD_LEFT)."'";

        foreach($q->result() as $rw){
            $max_lr_no=$rw->max_lr_no;
        }
        //echo $max_lr_no;
        $max_lr_no++;
        if(date('m')<4){
         $fin_year=(date('y')-1).date('y');
        }
        else{
         $fin_year=date('y').(date('y')+1);
        }
	    $data['new_lr_str']="1".str_pad($_SESSION['mangala_branch_id'], 2, '0', STR_PAD_LEFT).$fin_year.str_pad($max_lr_no, 4, '0', STR_PAD_LEFT);
	    //die();

		if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_booking_truck']==1){
          $this->load->view('booking_truck',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }
	}
	public function booking_truck_bill($book_id){
        $this->load->helper('url');
        $this->load->library('session');

        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    

	    
        $data['query']=$this->db->query("select *,(select CONCAT(lum.address1,', ',lum.address2) from tbl_load_unload_master lum where lum.id=point_id) unloading_point,(select tit from tbl_load_unload_master lum where lum.id=point_id) tit from bl_booking_lr_list where booking_id='$book_id'");
        $query1=$this->db->query("select *,(select tm.truck_number from tbl_truck_master tm where tm.id=party_truck_number) own_truck_data,(select ttm.truck_type from tbl_truck_type_master ttm where ttm.id=truck_type_id) truck_type_data,(select em.emp_name from tbl_employee_master em where em.id= driver_id) driver_name,(select pm.party_name from tbl_party_master pm where pm.id=party_id) party_name,(select cmm.company_name from tbl_company_master cmm where cmm.id=company_id) company_name from tbl_booking_truck where id='$book_id'");
        foreach($query1->result() as $row1){
         $row1->loading_str=$this->get_loading_point($row1->route_id);
        }
        $data['query1']=$query1;
        $data['query2']=$this->db->query("select *,(select um.unit from tbl_unit_master um where um.id=unit_type) unit_name from tbl_lrwise_unit_entry where lr_id in (select id from bl_booking_lr_list where booking_id='$book_id')");
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_booking_truck']==1){
          $this->load->view("party_bill",$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function booking_truck_unittruck($booking_id)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        $data['booking_id']=$booking_id;

        if($this->input->post('unit_submit')){
          $this->db->query("delete from tbl_lrwise_unit_entry where lr_id in (select id from bl_booking_lr_list where booking_id='$booking_id')");
          $count=$this->input->post('unit_count');
          $status_booking_id=$this->input->post('status_booking_id');
          for($i=1;$i<=$count;$i++){
           if($this->input->post('rowlrno'.$i)!=null){
            $value=array(
           'lr_id'=> $this->input->post('rowlrno'.$i),
           'unit_type'=> $this->input->post('rowunit'.$i),
           'weight'=> $this->input->post('rowwei'.$i),
           'quntity'=> $this->input->post('rowqun'.$i),
           'rate'=> $this->input->post('rowrate'.$i),
           'amount'=> $this->input->post('rowamt'.$i)
           );
           $this->db->insert('tbl_lrwise_unit_entry',$value);
           }
          }
          $this->db->query("update tbl_booking_truck set dep_status='2' where id='$status_booking_id'");
          $data['green_alert']="Unit Entry Done";
        }
        $query =$this->db->query("select *,(select (select address1 from tbl_load_unload_master where id=bll.point_id) unloading_point from bl_booking_lr_list bll where bll.id=lr_id) lr_no,(select um.unit from tbl_unit_master um where um.id=unit_type) unit from tbl_lrwise_unit_entry where lr_id in (select id from bl_booking_lr_list where booking_id='$booking_id')");
        $data['query']=$query;
        $query1 =$this->db->query("select * from tbl_unit_master");
	    $data['query1']=$query1;
	    $query2 =$this->db->query("select bll.*,(select address1 from tbl_load_unload_master where id=bll.point_id) unloading_point from bl_booking_lr_list bll where bll.booking_id='$booking_id'");
	    $data['query2']=$query2;

		if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_booking_truck']==1){
          $this->load->view('booking_truck_unittruck',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }
	}
	public function booking_followup($order_type=null,$book_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        if($order_type=='lrcl'&&$book_id!=null){

         

         $this->db->query("update tbl_booking_truck set status='2' where id='$book_id'");
        }
        if($this->input->post('date_time_submit')){
         $update_booking_id=$this->input->post('update_booking_id');
         $main_dep_date=$this->input->post('main_dep_date');
         $main_dep_time=$this->input->post('main_dep_time');
         $value=array(
           'deperature_date_time'=> $main_dep_date." ".$main_dep_time
           );
           $this->db->where('id',$update_booking_id);
           $this->db->update('tbl_booking_truck',$value);
         $lr_count=$this->input->post('lr_count');
         for($i=1;$i<=$lr_count;$i++){
           $lr_no=$this->input->post('lr_no'.$i);
           $value=array(
           'arrival_date_time'=> $this->input->post('arv_date'.$i)." ".$this->input->post('arv_time'.$i),
           'deperature_date_time'=> $this->input->post('dep_date'.$i)." ".$this->input->post('dep_time'.$i)
           );
           $this->db->where('lr_no',$lr_no);
           $this->db->update('bl_booking_lr_list',$value);

          }
        }

        if($_SESSION['mangala_user_type']=='admin'){
        $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.status='1' and is_deleted='0'");
	    }
	    else{
	    $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.status='1' and company_id in (select tbm.company_id from tbl_branch_master tbm where tbm.id='".$_SESSION['mangala_branch_id']."') and is_deleted='0'");
        }
        foreach($query->result() as $row){
         $row->lr_str=$this->get_lr_no($row->id);
         $row->unit_str=$this->get_unit_qun($row->id);
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        $data['query']=$query;
        $query1 =$this->db->query("select *,(select lum.address1 from tbl_load_unload_master lum where lum.id=point_id) point_name  from bl_booking_lr_list");
	    $data['query1']=$query1;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_booking_followup']==1){
          $this->load->view('booking_followup',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function lr_manage($order_type=null,$book_id=null)
	{

        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        $query_com =$this->db->query("select * from tbl_company_master");
	    $data['query_com']=$query_com;
	    $query_party =$this->db->query("select * from tbl_party_master");
	    $data['query_party']=$query_party;
        if($order_type=='percl'&&$book_id!=null){

         $this->db->query("update tbl_booking_truck set status='3' where id='$book_id'");
        }

        if($this->input->post('reset_filter')){
         unset($_SESSION['mangala_from_date']);
         unset($_SESSION['mangala_to_date']);
         unset($_SESSION['mangala_company']);
        }
        if($this->input->post('file_submit')){
         $lr_count=$this->input->post('lr_count');
         $status_booking_id=$this->input->post('status_booking_id');
         for($i=1;$i<=$lr_count;$i++){
            $lr_no=$this->input->post('lr_no'.$i);
            $config['upload_path']          = './uploads/';
            $config['allowed_types']        = '*';
            $config['max_size']             = 10485760;
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('lr_copy'.$i))
            {
             //var_dump($error);
             //die();
             $error = array('error' => $this->upload->display_errors());
            }
            else
            {
             $file_name=$this->upload->data('file_name');
             $value=array(
             'lr_copy'=> $file_name
             );
             $this->db->where('lr_no',$lr_no);
             $this->db->update('bl_booking_lr_list',$value);
            }
         }
         //$this->db->query("update tbl_booking_truck set dep_status=dep_status+'1' where id='$status_booking_id'");
         $this->db->query("update tbl_booking_truck set lr_slip_up='1',lr_slip_up_date='".date('Y-m-d')."' where id='$status_booking_id'");
         $data['green_alert']="LR Copy Uploaded";
        }

        if($this->input->post('anxlist_submit')){
         $lr_count=$this->input->post('lr_count');
         $status_booking_id=$this->input->post('status_booking_id');
         for($i=1;$i<=$lr_count;$i++){
             $anxlist_id=$this->input->post('anxlist_id'.$i);
             $part_id=$this->input->post('part_id'.$i);
             if($part_id!=1&&$part_id!=2&&$part_id!=3){
             $value=array(
             'lr_amount'=> $this->input->post('lr_amount'.$i),
             'anexture_amount'=> $this->input->post('lr_amount'.$i),
             'status'=> $this->input->post('status'.$i)
             );
             //var_dump($value);
             //echo "<br>".$anxlist_id;
             //echo "<br><br><br><br>";
             
             $this->db->where('id',$anxlist_id);
             $this->db->update('anexture_listing',$value);
             }
            else{
             $value=array(
             'lr_amount'=> $this->input->post('lr_amount'.$i),
             );
             //var_dump($value);
            //echo "<br>".$anxlist_id;
             //echo "<br><br><br><br>";
             $this->db->where('id',$anxlist_id);
             $this->db->update('anexture_listing',$value);
            }
         }
         //$this->db->query("update tbl_booking_truck set dep_status='1' where id='$status_booking_id'");
         //die();
         $data['green_alert']="Charges Submited";
        }
        if($this->input->post('from_date')&&$this->input->post('to_date')&&$this->input->post('company')&&$this->input->post('party')){
         $from_date=$this->input->post('from_date');
         $to_date=$this->input->post('to_date');
         $company=$this->input->post('company');
         $party=$this->input->post('party');
         $_SESSION['mangala_from_date']=$from_date;
         $_SESSION['mangala_to_date']=$to_date;
         $_SESSION['mangala_company']=$company;
         $_SESSION['mangala_party']=$party;
         $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.party_id='$party' and bt.company_id='$company' and  bt.lr_date>='$from_date' and bt.lr_date<='$to_date' and bt.status='2' and is_deleted='0'");
	    }
	    elseif(isset($_SESSION['mangala_from_date'])&&isset($_SESSION['mangala_to_date'])&&isset($_SESSION['mangala_company'])&&isset($_SESSION['mangala_party'])){
	     $from_date=$_SESSION['mangala_from_date'];
         $to_date=$_SESSION['mangala_to_date'];
         $company=$_SESSION['mangala_company'];
         $party=$_SESSION['mangala_party'];
         $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.party_id='$party' and bt.company_id='$company' and  bt.lr_date>='$from_date' and bt.lr_date<='$to_date' and bt.status='2' and is_deleted='0'");
        }
	    else{
        $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.status='2' and is_deleted='0'");
        }

        foreach($query->result() as $row){

         $row->lr_str=$this->get_lr_no($row->id);
         //$row->unit_str=$this->get_unit_qun($row->id);
         //$row->loading_point=$this->get_loading_point($row->route_id);
         //$row->unloading_point=$this->get_unloading_point($row->route_id);
         //$row->total_detention=$this->get_ttl_detention($row->id);
         //$row->total_tit=$this->get_ttl_tit($row->id);
        }
        $data['query']=$query;
        $query1 =$this->db->query("select *,(select lum.address1 from tbl_load_unload_master lum where lum.id=point_id) point_name  from bl_booking_lr_list");
	    $data['query1']=$query1;
	    


        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_lr_manage']==1){
          $this->load->view('lr_manage',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function lr_manage_new($order_type=null,$book_id=null)
	{

        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
        if($order_type!='percl'&&$order_type!=null){
         $page=$order_type;
        }
        else{
         $page=1;
        }
        $offset=30;
        $start_row=($page-1)*$offset;
        $data['current_page']=$page;
	    $data['title']="Maa Mangala Road Transport";
        $query_com =$this->db->query("select * from tbl_company_master");
	    $data['query_com']=$query_com;
	    $query_party =$this->db->query("select * from tbl_party_master");
	    $data['query_party']=$query_party;
        if($order_type=='percl'&&$book_id!=null){

         $this->db->query("update tbl_booking_truck set status='3' where id='$book_id'");
        }

        if($this->input->post('reset_filter')){
         unset($_SESSION['mangala_from_date']);
         unset($_SESSION['mangala_to_date']);
         unset($_SESSION['mangala_company']);
        }
        if($this->input->post('file_submit')){
         $lr_count=$this->input->post('lr_count');
         $status_booking_id=$this->input->post('status_booking_id');
         for($i=1;$i<=$lr_count;$i++){
            $lr_no=$this->input->post('lr_no'.$i);
            $config['upload_path']          = './uploads/';
            $config['allowed_types']        = '*';
            $config['max_size']             = 10485760;
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('lr_copy'.$i))
            {
             //var_dump($error);
             //die();
             $error = array('error' => $this->upload->display_errors());
            }
            else
            {
             $file_name=$this->upload->data('file_name');
             $value=array(
             'lr_copy'=> $file_name
             );
             $this->db->where('lr_no',$lr_no);
             $this->db->update('bl_booking_lr_list',$value);
            }
         }
         //$this->db->query("update tbl_booking_truck set dep_status=dep_status+'1' where id='$status_booking_id'");
         $this->db->query("update tbl_booking_truck set lr_slip_up='1',lr_slip_up_date='".date('Y-m-d')."' where id='$status_booking_id'");
         $data['green_alert']="LR Copy Uploaded";
        }

        if($this->input->post('anxlist_submit')){
         $lr_count=$this->input->post('lr_count');
         $status_booking_id=$this->input->post('status_booking_id');
         for($i=1;$i<=$lr_count;$i++){
             $anxlist_id=$this->input->post('anxlist_id'.$i);
             $part_id=$this->input->post('part_id'.$i);
             if($part_id!=1&&$part_id!=2&&$part_id!=3){
             $value=array(
             'lr_amount'=> $this->input->post('lr_amount'.$i),
             'anexture_amount'=> $this->input->post('lr_amount'.$i),
             'status'=> $this->input->post('status'.$i)
             );
             //var_dump($value);
             //echo "<br>".$anxlist_id;
             //echo "<br><br><br><br>";

             $this->db->where('id',$anxlist_id);
             $this->db->update('anexture_listing',$value);
             }
            else{
             $value=array(
             'lr_amount'=> $this->input->post('lr_amount'.$i),
             );
             //var_dump($value);
            //echo "<br>".$anxlist_id;
             //echo "<br><br><br><br>";
             $this->db->where('id',$anxlist_id);
             $this->db->update('anexture_listing',$value);
            }
         }
         //$this->db->query("update tbl_booking_truck set dep_status='1' where id='$status_booking_id'");
         //die();
         $data['green_alert']="Charges Submited";
        }
        if($this->input->post('from_date')&&$this->input->post('to_date')&&$this->input->post('company')&&$this->input->post('party')){
         $from_date=$this->input->post('from_date');
         $to_date=$this->input->post('to_date');
         $company=$this->input->post('company');
         $party=$this->input->post('party');
         $_SESSION['mangala_from_date']=$from_date;
         $_SESSION['mangala_to_date']=$to_date;
         $_SESSION['mangala_company']=$company;
         $_SESSION['mangala_party']=$party;
         $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.party_id='$party' and bt.company_id='$company' and  bt.lr_date>='$from_date' and bt.lr_date<='$to_date' and bt.status='2' and is_deleted='0' limit $start_row,$offset");
         $data['ttl_row_cnt'] =$this->db->query("select count(0) cnt from tbl_booking_truck bt where bt.party_id='$party' and bt.company_id='$company' and  bt.lr_date>='$from_date' and bt.lr_date<='$to_date' and bt.status='2' and is_deleted='0'")->row()->cnt;
	    }
	    elseif(isset($_SESSION['mangala_from_date'])&&isset($_SESSION['mangala_to_date'])&&isset($_SESSION['mangala_company'])&&isset($_SESSION['mangala_party'])){
	     $from_date=$_SESSION['mangala_from_date'];
         $to_date=$_SESSION['mangala_to_date'];
         $company=$_SESSION['mangala_company'];
         $party=$_SESSION['mangala_party'];
         $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.party_id='$party' and bt.company_id='$company' and  bt.lr_date>='$from_date' and bt.lr_date<='$to_date' and bt.status='2' and is_deleted='0' limit $start_row,$offset");
         $data['ttl_row_cnt'] =$this->db->query("select count(0) cnt from tbl_booking_truck bt where bt.party_id='$party' and bt.company_id='$company' and  bt.lr_date>='$from_date' and bt.lr_date<='$to_date' and bt.status='2' and is_deleted='0'")->row()->cnt;
        }
	    else{
        $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.status='2' and is_deleted='0' limit $start_row,$offset");
        $data['ttl_row_cnt'] =$this->db->query("select count(0) cnt from tbl_booking_truck bt where bt.status='2' and is_deleted='0'")->row()->cnt;
        }
        if($data['ttl_row_cnt']%$offset==0){
        $data['ttl_page_cnt']=$data['ttl_row_cnt']/$offset;
        }
        else{
        $data['ttl_page_cnt']=($data['ttl_row_cnt']/$offset)+1;
        }
        foreach($query->result() as $row){

         $row->lr_str=$this->get_lr_no($row->id);
         $row->unit_str=$this->get_unit_qun($row->id);
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
         //$row->total_detention=$this->get_ttl_detention($row->id);
         //$row->total_tit=$this->get_ttl_tit($row->id);
        }
        $data['query']=$query;
        $query1 =$this->db->query("select *,(select lum.address1 from tbl_load_unload_master lum where lum.id=point_id) point_name  from bl_booking_lr_list");
	    $data['query1']=$query1;



        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_lr_manage']==1){
          $this->load->view('lr_manage_new',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function set_charge()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if($this->input->post('id')){
        $bk_id=$this->input->post('id');
        $query =$this->db->query("select bt.* from tbl_booking_truck bt where id='$bk_id'");
        foreach($query->result() as $row){
        $row->lr_str=$this->get_lr_no($row->id);
        $row->unit_str=$this->get_unit_qun($row->id);
        $row->total_detention=$this->get_ttl_detention($row->id);
        $row->total_tit=$this->get_ttl_tit($row->id);
        $query2 =$this->db->query("select *,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name  from anexture_listing where booking_id='$bk_id'");
         echo "
          <form role=\"form\" action=\"\"  method=\"post\" >
            <input type=\"hidden\"  name=\"status_booking_id\" value=\"".$bk_id."\">
               <div class=\"col-lg-6\">
                   <div class=\"col-lg-6\" style=\"font-weight: 700;\">Particular</div>
                   <div class=\"col-lg-3\" style=\"font-weight: 700;\">LR Amount</div>
                   <div class=\"col-lg-3\" style=\"font-weight: 700;\">Status</div>";
        $srl=1;
                                                  foreach($query2->result() as $row2){
                                                    $qry=$this->db->query("select route_id from tbl_booking_truck where id='".$row2->booking_id."'");
                                                    foreach($qry->result() as $rwa){
                                                    $route_id=$rwa->route_id;
                                                    }
                                                    $loading_point=$this->get_loading_point($route_id);
                                                    $unloading_point=$this->get_unloading_point($route_id);
                                                    if($row2->booking_id==$bk_id){
                                                     echo "<div class=\"col-lg-6\">".$row2->particular_name."<input type=\"hidden\"  name=\"anxlist_id$srl\" value=\"".$row2->id."\"><input type=\"hidden\"  name=\"part_id$srl\" value=\"".$row2->particular_id."\"></div>
                                                           <div class=\"col-lg-3\">";
                                                       if($row2->particular_name=="Freight"||$row2->particular_name=="Advance"){
                                                       echo "<input type=\"text\" class=\"form-control\" value=\"".$row2->lr_amount."\" disabled>
                                                             <input type=\"hidden\" class=\"form-control\" name=\"lr_amount$srl\" value=\"".$row2->lr_amount."\" >";
                                                       }
                                                       else{
                                                       echo "<input type=\"text\" class=\"form-control\" name=\"lr_amount$srl\" value=\"".$row2->lr_amount."\">";
                                                       }
                                                     echo "</div>";
                                                     if($row2->particular_id!=1&&$row2->particular_id!=2&&$row2->particular_id!=3){
                                                     echo "<div class=\"col-lg-3\">
                                                             <select class=\"form-control\" name=\"status$srl\" required>";
                                                         if($row2->status==0){
                                                         echo "<option value=\"0\" selected>Not Active</option>
                                                               <option value=\"1\">Active</option>";
                                                         }
                                                         if($row2->status==1){
                                                         echo "<option value=\"0\">Not Active</option>
                                                               <option value=\"1\" selected>Active</option>";
                                                         }
                                                       echo "</select>
                                                            </div>";
                                                      }
                                                      echo "<div style=\"clear:both;\"></div>";
                                                    $srl++;
                                                    }
                                                  }

                                         echo "</div>
                                               <div class=\"col-lg-6\">
                                                 <div class=\"col-lg-6\">Loading Point</div><div class=\"col-lg-6\">$loading_point</div>
                                                 <div class=\"col-lg-12\" style=\"border-bottom:1px solid #aaa;\"></div>
                                                 <div class=\"col-lg-6\">Unloading Point</div><div class=\"col-lg-6\">$unloading_point</div>
                                                 <div class=\"col-lg-12\" style=\"border-bottom:1px solid #aaa;\"></div>
                                                 <div class=\"col-lg-6\">Lr Date</div><div class=\"col-lg-6\">".$row->lr_date."</div>
                                                 <div class=\"col-lg-12\" style=\"border-bottom:1px solid #aaa;\"></div>
                                                 <div class=\"col-lg-6\">Lr No</div><div class=\"col-lg-6\">".$row->lr_str."</div>
                                                 <div class=\"col-lg-12\" style=\"border-bottom:1px solid #aaa;\"></div>
                                                 <div class=\"col-lg-6\">Truck No</div><div class=\"col-lg-6\">".$row->party_truck_number."</div>
                                                 <div class=\"col-lg-12\" style=\"border-bottom:1px solid #aaa;\"></div>
                                                 <div class=\"col-lg-6\">Unit quantity</div><div class=\"col-lg-6\">".$row->unit_str."</div>
                                                 <div class=\"col-lg-12\" style=\"border-bottom:1px solid #aaa;\"></div>
                                                 <div class=\"col-lg-6\">Total Detention</div><div class=\"col-lg-6\">".$row->total_detention."</div>
                                                 <div class=\"col-lg-12\" style=\"border-bottom:1px solid #aaa;\"></div>
                                                 <div class=\"col-lg-6\">Total TIT</div><div class=\"col-lg-6\">".$row->total_tit."</div>
                                               </div>
                                               <div style=\"clear:both;\"></div>
                                               <div class=\"col-lg-6\">
                                                  <input type=\"hidden\"  name=\"lr_count\" value=\"".$srl."\">
                                                  <button class=\"btn btn-primary\" name=\"anxlist_submit\" value=\"1\">Save</button>
                                               </div>

                                               </form>
                                               <div style=\"clear:both;\"></div>

         ";

        //$data['query2']=$query2;
         }
        }
    }
    public function uploadlr()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if($this->input->post('id')){
         $bk_id=$this->input->post('id');
          echo "
           <form role=\"form\" action=\"\"  method=\"post\" enctype=\"multipart/form-data\">
             <input type=\"hidden\"  name=\"status_booking_id\" value=\"".$bk_id."\">
                <div class=\"col-lg-12\">
                  <div class=\"col-lg-4\" style=\"font-weight: 700;\">LR No</div>
                  <div class=\"col-lg-4\" style=\"font-weight: 700;\">Existing File</div>
                  <div class=\"col-lg-4\" style=\"font-weight: 700;\">Upload File</div>";
                  $srl=1;
                  $query1 =$this->db->query("select *,(select lum.address1 from tbl_load_unload_master lum where lum.id=point_id) point_name  from bl_booking_lr_list where booking_id='$bk_id'");
                   foreach($query1->result() as $row1){
                     if($row1->booking_id==$bk_id){

                                                  echo "<div class=\"col-lg-4\">".$row1->lr_no."<input type=\"hidden\"  name=\"lr_no$srl\" value=\"".$row1->lr_no."\"></div>
                                                        <div class=\"col-lg-4\"><a href=\"".base_url()."uploads/".$row1->lr_copy."\" download=\"lr_copy\" target=\"_BLANK\">".$row1->lr_copy."</a></div>
                                                        <div class=\"col-lg-4\"><input type=\"file\" class=\"form-control\" name=\"lr_copy$srl\" ></div>";

                     $srl++;
                     }
                   }
                   echo "
                   </div>
                   <input type=\"hidden\"  name=\"lr_count\" value=\"".$srl."\">
                   <button class=\"btn btn-primary\" name=\"file_submit\" value=\"1\">Save LR Copy</button>
               <div style=\"clear:both;\"></div>
             </form>

          ";
        }
    }
	public function genrate_anexture()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    
	    $query_com =$this->db->query("select * from tbl_company_master");
	    $data['query_com']=$query_com;
	    
        if($this->input->post('from_date')&&$this->input->post('to_date')){
          $from_date=$this->input->post('from_date');
          $to_date=$this->input->post('to_date');
          $gen_type=$this->input->post('gen_type');
          if($this->input->post('company')){
           $company=$this->input->post('company');
           $com_filter="company_id='$company' and ";
          }
          else{
           $com_filter="";
          }
          if($gen_type==1)
          {
          if($this->input->post('anx_type')){
          $anx_type=$this->input->post('anx_type');
          $query =$this->db->query("select *,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where anexture_id='' and status!='0' and particular_id='$anx_type' and booking_id in (select id from tbl_booking_truck where $com_filter lr_date>='$from_date' and lr_date<='$to_date')");
          //echo "select *,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where anexture_id='' and status!='0' and particular_id='$anx_type' and booking_id in (select id from tbl_booking_truck where $com_filter lr_date>='$from_date' and lr_date<='$to_date')";
          }
          else{
           $query =$this->db->query("select *,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where anexture_id='' and status!='0' and booking_id in (select id from tbl_booking_truck where $com_filter lr_date>='$from_date' and lr_date<='$to_date')");
          }
          foreach($query->result() as $row2){
          $qry=$this->db->query("select route_id from tbl_booking_truck where id='".$row2->booking_id."'");
          foreach($qry->result() as $rwa){
          $route_id=$rwa->route_id;
          }
          $row2->loading_point=$this->get_loading_point($route_id);
          $row2->unloading_point=$this->get_unloading_point($route_id);
          $row2->lr_str=$this->get_lr_no($row2->booking_id);
          }
          $data['query']=$query;
         }
         if($gen_type==2){
           $query_one =$this->db->query("select *,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where anexture_id='' and status!='0' and booking_id in (select id from tbl_booking_truck where $com_filter lr_date>='$from_date' and lr_date<='$to_date') group by booking_id");
           $query_parti =$this->db->query("select * from anexture_particular_master ");
           foreach($query_one->result() as $rwone){
           foreach($query_parti->result() as $rwparti){
            $particular_name=$rwparti->particular_name;
            $particular_name_gen=$particular_name."gen";
            $rwone->$particular_name=  $this->get_anexture_amount($rwone->booking_id,$rwparti->id);
            $rwone->$particular_name_gen=  $this->get_anexture_gen($rwone->booking_id,$rwparti->id);
            //echo $rwone->$particular_name_gen;
           }
           }
           //die();
          foreach($query_one->result() as $row2){
          $qry=$this->db->query("select route_id from tbl_booking_truck where id='".$row2->booking_id."'");
          foreach($qry->result() as $rwa){
          $route_id=$rwa->route_id;
          }
          $row2->loading_point=$this->get_loading_point($route_id);
          $row2->unloading_point=$this->get_unloading_point($route_id);
          $row2->lr_str=$this->get_lr_no($row2->booking_id);
          }
           
          $data['query_one']=$query_one;
         }
        }
        if($this->input->post('gen_submit')){
          $gen_count=$this->input->post('gen_count');
          $gen_type=$this->input->post('gen_type');
          if($gen_type==1){
          $max_anx_no="0000";
          $q=$this->db->query("select max(SUBSTRING(anexture_id,9,4)) max_anx_no from anexture_listing");
          foreach($q->result() as $rw){
            $max_anx_no=$rw->max_anx_no;
          }
          $max_anx_no++;
          $final_anx_id="MM".date('ymd').str_pad($max_anx_no, 4, '0', STR_PAD_LEFT);

          for($i=1;$i<=$gen_count;$i++){
           if($this->input->post('selectedanx'.$i)){
              $anxlist_id=$this->input->post('selectedanx'.$i);
              $anx_amt=$this->input->post('anx_amt'.$i);
              $value=array(
             'anx_date'=> date('Y-m-d'),
             'anexture_id'=> $final_anx_id,
             'anexture_amount'=> $anx_amt,
             'gen_type'=> $gen_type
             );

             $this->db->where('id',$anxlist_id);
             $this->db->update('anexture_listing',$value);
           }
          }
          }
          if($gen_type==2){
          
          $max_anx_no="0000";
          $q=$this->db->query("select max(SUBSTRING(anexture_id,9,4)) max_anx_no from anexture_listing");
          foreach($q->result() as $rw){
            $max_anx_no=$rw->max_anx_no;
          }
          $max_anx_no++;
          $final_anx_id="MM".date('ymd').str_pad($max_anx_no, 4, '0', STR_PAD_LEFT);
          
          for($i=1;$i<=$gen_count;$i++){
           if($this->input->post('selectedanx'.$i)){
              $booking_id=$this->input->post('selectedanx'.$i);
              $query_parti =$this->db->query("select * from anexture_particular_master ");
              foreach($query_parti->result() as $rwparti){
              $particular_name=$rwparti->particular_name;
              //$rwone->$particular_name=  $this->get_anexture_amount($rwone->booking_id,$rwparti->id);
               $anx_amt=$this->input->post('p'.$rwparti->id."inf".$i);
               $value=array(
               'anx_date'=> date('Y-m-d'),
               'anexture_id'=> $final_anx_id,
               'anexture_amount'=> $anx_amt,
               'gen_type'=> $gen_type
               );

               $this->db->where('booking_id',$booking_id);
               $this->db->where('particular_id',$rwparti->id);
               $this->db->update('anexture_listing',$value);
              
            }
           }
          }
          }
        }
        $query1 =$this->db->query("select * from anexture_particular_master");
	    $data['query1']=$query1;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_genrate_anexture']==1){
          $this->load->view('genrate_anexture',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function genrate_invoice()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($this->input->post('month')&&$this->input->post('party')){
          $month=$this->input->post('month');
          $party=$this->input->post('party');



           $query_one =$this->db->query("select *,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name,(select (select tpm.party_name from tbl_party_master tpm where tpm.id=tbt.party_id) from tbl_booking_truck tbt where tbt.id=booking_id) party_name from anexture_listing where invoice_id='' and booking_id in (select id from tbl_booking_truck where MONTH(lr_date)='$month' and party_id='$party' and lr_slip_up='1' and status='2') group by booking_id");
           //echo "select *,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name,(select (select tpm.party_name from tbl_party_master tpm where tpm.id=tbt.party_id) from tbl_booking_truck tbt where tbt.id=booking_id) party_name from anexture_listing where invoice_id='' and booking_id in (select id from tbl_booking_truck where MONTH(lr_date)='$month' and party_id='$party' and lr_slip_up='1' and (dep_status='1' or dep_status='2')) group by booking_id";
           //die();

           $query_parti =$this->db->query("select * from anexture_particular_master ");
           foreach($query_one->result() as $rwone){
           foreach($query_parti->result() as $rwparti){
            $particular_name=$rwparti->particular_name;
            $rwone->$particular_name=  $this->get_invoice_amount($rwone->booking_id,$rwparti->id);
           }
           }

          foreach($query_one->result() as $row2){
          $qry=$this->db->query("select route_id from tbl_booking_truck where id='".$row2->booking_id."'");
          foreach($qry->result() as $rwa){
          $route_id=$rwa->route_id;
          }
          $row2->loading_point=$this->get_loading_point($route_id);
          $row2->unloading_point=$this->get_unloading_point($route_id);
          $row2->lr_str=$this->get_lr_no($row2->booking_id);
          }

          $data['query_one']=$query_one;

        }
        if($this->input->post('gen_submit')){
          $gen_count=$this->input->post('gen_count');

          $max_anx_no="0000";
          $q=$this->db->query("select max(SUBSTRING(invoice_id,9,4)) max_anx_no from anexture_listing");
          foreach($q->result() as $rw){
            $max_anx_no=$rw->max_anx_no;
          }
          $max_anx_no++;
          $final_anx_id="IN".date('ymd').str_pad($max_anx_no, 4, '0', STR_PAD_LEFT);

          for($i=1;$i<=$gen_count;$i++){
           if($this->input->post('selectedanx'.$i)){
              $booking_id=$this->input->post('selectedanx'.$i);
              $query_parti =$this->db->query("select * from anexture_particular_master ");
              foreach($query_parti->result() as $rwparti){
              $particular_name=$rwparti->particular_name;
              //$rwone->$particular_name=  $this->get_anexture_amount($rwone->booking_id,$rwparti->id);
               $anx_amt=$this->input->post('p'.$rwparti->id."inf".$i);
               $value=array(
               'inv_date'=> date('Y-m-d'),
               'invoice_id'=> $final_anx_id,

               );

               $this->db->where('booking_id',$booking_id);
               $this->db->where('particular_id',$rwparti->id);
               $this->db->update('anexture_listing',$value);

            }
           }
          }

        }
        $query1 =$this->db->query("select * from anexture_particular_master");
	    $data['query1']=$query1;
        $query2 =$this->db->query("select * from tbl_party_master");
	    $data['query2']=$query2;

		if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_genrate_invoice']==1){
          $this->load->view('genrate_invoice',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }
	}
	public function view_anexture_ind()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        $query =$this->db->query("select anx_date,anexture_id,com_inv_id,count(0) no_lr,sum(anexture_amount) ttl_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where anexture_id!='0' and gen_type='1' group by anexture_id");
        //echo $this->db->last_query();
        //die();
        $data['query']=$query;


		if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_genrate_anexture']==1){
          $this->load->view('view_anexture_ind',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }
	}
	public function anexture_ind_export_excel($anx_id=null)
	{
	  $this->load->helper('url');
      $this->load->library('session');
      $this->load->database();
      $this->load->library(array("excel"));
	  $object = new PHPExcel();
	  $object->setActiveSheetIndex(0);
      $query =$this->db->query("select * from anexture_listing where anexture_id='$anx_id'");
      foreach($query->result() as $row){
         $row->truck_type="";
         $booking_id=$row->booking_id;
         $query1 =$this->db->query("select * from tbl_booking_truck where id='$booking_id'");
         foreach($query1->result() as $row1){
          $row->lr_date=$row1->lr_date;
          $row->shipment_no=$row1->shipment_no;
          $row->truck_type_id=$row1->truck_type_id;
          $row->own_party_truck=$row1->own_party_truck;
          $row->party_truck_number=$row1->party_truck_number;
          $row->route_id=$row1->route_id;
         }
         $row->lr_no=$this->get_lr_no($row->booking_id);
         $row->unloading_point=$this->get_unloading_point_with_add($row->route_id);
         $row->unit_qun=$this->get_unit_qun($row->booking_id);
         
         if($row->own_party_truck==1){
            $q=$this->db->query("select truck_number from tbl_truck_master where id='".$row->party_truck_number."'");
            foreach($q->result() as $r){
              $row->party_truck_number=$r->truck_number;
            }
         }
         $q=$this->db->query("select truck_type from tbl_truck_type_master where id='".$row->truck_type_id."'");
         foreach($q->result() as $r){
           $row->truck_type=$r->truck_type;
         }
         $q=$this->db->query("select particular_name from anexture_particular_master where id='".$row->particular_id."'");
         foreach($q->result() as $r){
           $row->particular_name=$r->particular_name;
         }
      }

      $table_columns = array("Sl No.","LR Date","LR No","Unloading Point","Unit","Shipment No","Truck Type","Truck Number","Particular","Amount");
      $i=8;

	  $column = 0;
	  foreach($table_columns as $field)
	  {
	   $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
	   $column++;
	  }

	  $excel_row = 2;
	  if($query->num_rows()>0){
	  	$ii = 1;
	  	foreach($query->result() as $row)
		  {
		   $ttl=0;
		   //$districtName = $this->Custom_model->get_district_name($row->district_id);
		   //$schoolName = $this->Custom_model->get_school_name($row->school_id);
		   //$hostelName = $this->Custom_model->get_hostel_name($row->hostel_id);

		   $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $ii);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row->lr_date);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row->lr_no);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, str_replace("<br/>"," ",$row->unloading_point));
		   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, str_replace("<br/>"," ",$row->unit_qun));
		   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row->shipment_no);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row->truck_type);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row->party_truck_number);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $row->particular_name);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row->anexture_amount);


		   $excel_row++;
		   $ii++;
		  }
	  }
	  $file_name = time().".xls";
	  $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
	  header('Content-Type: application/vnd.ms-excel');
	  header('Content-Disposition: attachment;filename='.$file_name);
	  $object_writer->save('php://output');
    }
	public function view_anexture_com()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";


        $query =$this->db->query("select booking_id,anx_date,com_inv_id,anexture_id,count(0) no_lr,sum(anexture_amount) ttl_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where anexture_id!='' and gen_type='2' group by anexture_id");
        $query1 =$this->db->query("select * from anexture_particular_master");
        foreach($query->result() as $rwone){
           foreach($query1->result() as $rwparti){
            $particular_name=$rwparti->particular_name;
            $rwone->$particular_name=  $this->get_anexture_amount_ttl($rwone->anexture_id,$rwparti->id);
           }
        }
        $data['query']=$query;

	    $data['query1']=$query1;
        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_genrate_anexture']==1){
          $this->load->view('view_anexture_com',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function anexture_com_export_excel($anx_id=null)
	{
	  $this->load->helper('url');
      $this->load->library('session');
      $this->load->database();
      $this->load->library(array("excel"));
	  $object = new PHPExcel();
	  $object->setActiveSheetIndex(0);

      $query =$this->db->query("select bt.route_id,al.booking_id,al.anexture_id,bt.lr_date,bt.shipment_no,bt.truck_type_id,bt.own_party_truck,bt.party_truck_number from anexture_listing al,tbl_booking_truck bt where al.booking_id=bt.id and al.anexture_id!='' and al.gen_type='2' and al.anexture_id='$anx_id' group by booking_id");
        //echo $this->db->last_query();
        //die();
        $query1 =$this->db->query("select * from anexture_particular_master");
        foreach($query->result() as $rwone){
           $rwone->lr_no=$this->get_lr_no($rwone->booking_id);
           $rwone->unloading_point=$this->get_unloading_point_with_add($rwone->route_id);
           $rwone->unit_qun=$this->get_unit_qun($rwone->booking_id);
           if($rwone->own_party_truck==1){
            $q=$this->db->query("select truck_number from tbl_truck_master where id='".$rwone->party_truck_number."'");
            foreach($q->result() as $r){
              $rwone->party_truck_number=$r->truck_number;
            }
           }
           $q=$this->db->query("select truck_type from tbl_truck_type_master where id='".$rwone->truck_type_id."'");
            foreach($q->result() as $r){
              $rwone->truck_type=$r->truck_type;
            }
           foreach($query1->result() as $rwparti){
            $particular_name=$rwparti->particular_name;
            $rwone->$particular_name=  $this->get_anexture_amount($rwone->booking_id,$rwparti->id);
           }
        }
        $data['query']=$query;

	    $data['query1']=$query1;
      $table_columns = array("Sl No.","LR Date","LR No","Unloading Point","Unit","Shipment No","Truck Type","Truck Number");
      $i=8;
      foreach($query1->result() as $rw){
      $table_columns[$i]=$rw->particular_name;
      $i++;
      }
      $table_columns[$i]="Total";
	  $column = 0;
	  foreach($table_columns as $field)
	  {
	   $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
	   $column++;
	  }

	  $excel_row = 2;
	  if($query->num_rows()>0){
	  	$ii = 1;
	  	foreach($query->result() as $row)
		  {
		   $ttl=0;
		   //$districtName = $this->Custom_model->get_district_name($row->district_id);
		   //$schoolName = $this->Custom_model->get_school_name($row->school_id);
		   //$hostelName = $this->Custom_model->get_hostel_name($row->hostel_id);

		   $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $ii);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row->lr_date);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $row->lr_no);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, str_replace("<br/>"," ",$row->unloading_point));
		   $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, str_replace("<br/>"," ",$row->unit_qun));
		   $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row->shipment_no);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row->truck_type);
		   $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row->party_truck_number);
		   $parti_sl=8;
		   foreach($query1->result() as $rw){

            $particular_name=$rw->particular_name;
            $com_type=$rw->com_type;
            if($com_type=='P'){
              $ttl=$ttl+$row->$particular_name;
            }
            if($com_type=='N'){
              $ttl=$ttl-$row->$particular_name;
            }
            $object->getActiveSheet()->setCellValueByColumnAndRow($parti_sl, $excel_row, $row->$particular_name);
            $parti_sl++;
           }
		   $object->getActiveSheet()->setCellValueByColumnAndRow($parti_sl, $excel_row, $ttl);


		   $excel_row++;
		   $ii++;
		  }
	  }
	  $file_name = time().".xls";
	  $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
	  header('Content-Type: application/vnd.ms-excel');
	  header('Content-Disposition: attachment;filename='.$file_name);
	  $object_writer->save('php://output');
    }
	public function create_company_invoice_combine($anx_id)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        $data['anx_id']=$anx_id;
        
        if($this->input->post('gen_submit')){
          $gen_count=$this->input->post('gen_count');
          $anx_id_data=$this->input->post('anx_id_data');
          $com_inv_date=$this->input->post('com_inv_date');


          $max_anx_no="0000";
          $q=$this->db->query("select max(SUBSTRING(com_inv_id,9,4)) max_anx_no from anexture_listing");
          foreach($q->result() as $rw){
            $max_anx_no=$rw->max_anx_no;
          }
          $max_anx_no++;
          $final_anx_id="MI".date('ymd').str_pad($max_anx_no, 4, '0', STR_PAD_LEFT);

          for($i=1;$i<=$gen_count;$i++){
           if($this->input->post('selectedanx'.$i)){
              $booking_id=$this->input->post('selectedanx'.$i);

              $query_parti =$this->db->query("select * from anexture_particular_master ");
              foreach($query_parti->result() as $rwparti){
              $particular_name=$rwparti->particular_name;
              $input_part=$this->input->post('input_part_'.$particular_name.$i);
              $remrk=$this->input->post('remark'.$i);
              //echo $this->input->post('selectedanx'.$i);
              //echo $this->input->post('input_part_'.$particular_name.$i);
              //$rwone->$particular_name=  $this->get_anexture_amount($rwone->booking_id,$rwparti->id);
               $value=array(
               'anx_date'=> $com_inv_date,
               'com_inv_id'=> $final_anx_id,
               'com_inv_amt'=> $input_part,
               'remark'=>$remrk
               );

               $this->db->where('booking_id',$booking_id);
               $this->db->where('particular_id',$rwparti->id);
               $this->db->update('anexture_listing',$value);

            }
           }

          }
          //die();
          $value=array(
               'anx_date'=> "0000-00-00",
               'anexture_id'=> "",
               'gen_type'=> "0"
          );

          $this->db->where('anexture_id',$anx_id_data);
          $this->db->where('com_inv_id','');
          $this->db->update('anexture_listing',$value);
        }
        
        $query =$this->db->query("select * from anexture_listing where anexture_id='$anx_id' and com_inv_id='' group by booking_id");
        $query1 =$this->db->query("select * from anexture_particular_master");
        foreach($query->result() as $rwone){
           $q=$this->db->query("select route_id from tbl_booking_truck where id='".$rwone->booking_id."'");
           foreach($q->result() as $rr){
            $route_id=$rr->route_id;
           }
           $rwone->lr_str=$this->get_lr_no($rwone->booking_id);
           $rwone->unit_str=$this->get_unit_qun($rwone->booking_id);
           $rwone->unloading_point=$this->get_unloading_point($route_id);
        
           foreach($query1->result() as $rwparti){
            $particular_name=$rwparti->particular_name;
            $rwone->$particular_name=  $this->get_anexture_amount($rwone->booking_id,$rwparti->id);
           }
        }
        $data['query']=$query;

	    $data['query1']=$query1;

        $this->load->view('create_company_invoice_combine',$data);


	}
	public function create_company_invoice_individual($anx_id)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        $data['anx_id']=$anx_id;


        if($this->input->post('gen_submit')){
          $gen_count=$this->input->post('gen_count');
          $anx_id_data=$this->input->post('anx_id_data');
          $com_inv_date=$this->input->post('com_inv_date');
          $max_anx_no="0000";
          $q=$this->db->query("select max(SUBSTRING(com_inv_id,9,4)) max_anx_no from anexture_listing");
          foreach($q->result() as $rw){
            $max_anx_no=$rw->max_anx_no;
          }
          $max_anx_no++;
          $final_anx_id="MI".date('ymd').str_pad($max_anx_no, 4, '0', STR_PAD_LEFT);

          for($i=1;$i<=$gen_count;$i++){
           if($this->input->post('selectedanx'.$i)){
             $main_id=$this->input->post('selectedanx'.$i);
             
               $input_part=$this->input->post('input_part_'.$i);
               $remark=$this->input->post('remark'.$i);
               $value=array(
               'anx_date'=> $com_inv_date,
               'com_inv_id'=> $final_anx_id,
               'com_inv_amt'=> $input_part,
               'remark'=>$remark
               );

               $this->db->where('id',$main_id);
               $this->db->update('anexture_listing',$value);
             
           }

          }
          $value=array(
               'anx_date'=> "0000-00-00",
               'anexture_id'=> "",
               'gen_type'=> "0"
          );

          $this->db->where('anexture_id',$anx_id_data);
          $this->db->where('com_inv_id','');
          $this->db->update('anexture_listing',$value);
        }
        $query =$this->db->query("select *,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where anexture_id='$anx_id' and com_inv_id='' group by booking_id");
        $query1 =$this->db->query("select * from anexture_particular_master");
        foreach($query->result() as $rwone){
           $q=$this->db->query("select route_id from tbl_booking_truck where id='".$rwone->booking_id."'");
           foreach($q->result() as $rr){
            $route_id=$rr->route_id;
           }
           $rwone->lr_str=$this->get_lr_no($rwone->booking_id);
           $rwone->unit_str=$this->get_unit_qun($rwone->booking_id);
           $rwone->unloading_point=$this->get_unloading_point($route_id);


        }
        $data['query']=$query;

	    $data['query1']=$query1;

        $this->load->view('create_company_invoice_individual',$data);


	}

	public function view_invoice_com()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";


        $query =$this->db->query("select pay_status,booking_id,inv_date,invoice_id	,count(0) no_lr,sum(lr_amount) ttl_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name,(select (select tpm.party_name from tbl_party_master tpm where tpm.id=tbt.party_id) from tbl_booking_truck tbt where tbt.id=booking_id) party_name from anexture_listing where invoice_id!=''  group by invoice_id");
        $query1 =$this->db->query("select * from anexture_particular_master");
        foreach($query->result() as $rwone){
          $plr_amount =$this->db->query("select  COALESCE(sum(lr_amount),0) lr_amount from anexture_listing where invoice_id='".$rwone->invoice_id."' and particular_id in (select id from anexture_particular_master where party_type='P')")->row()->lr_amount;
          $nlr_amount =$this->db->query("select  COALESCE(sum(lr_amount),0) lr_amount from anexture_listing where invoice_id='".$rwone->invoice_id."' and particular_id in (select id from anexture_particular_master where party_type='N')")->row()->lr_amount;
          $rwone->ttl_amt=$plr_amount-$nlr_amount;
        }
        /*
        foreach($query->result() as $rwone){
         $ttl=0;
         foreach($query1->result() as $rwparti){
          $particular_name=$rwparti->particular_name;
          $party_type=$rwparti->party_type;
          $lr_amount =$this->db->query("select  COALESCE(sum(lr_amount),0) lr_amount from anexture_listing where invoice_id='".$rwone->invoice_id."' and particular_id='".$rwparti->id."'")->row()->lr_amount;
          if($party_type=='P'){
            $ttl=$ttl+$lr_amount;
          }
          if($party_type=='N'){
            $ttl=$ttl-$lr_amount;
          }
         }
         $rwone->ttl_amt=  $ttl;
        } */

        $data['query']=$query;
	    $data['query1']=$query1;

        $this->load->view('view_invoice_com',$data);


	}
	public function print_invoice($inv_no=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";


        $query =$this->db->query("select apm.inv_date,(select party_name from tbl_party_master where id=(select party_id from tbl_booking_truck where id=apm.booking_id)) party_name from anexture_listing apm where apm.invoice_id='$inv_no' group by apm.invoice_id");
	    $data['query']=$query;
	    $query1 =$this->db->query("select al.booking_id,(select route_id from tbl_booking_truck where id=al.booking_id) route_id,(select lr_date from tbl_booking_truck where id=al.booking_id) lr_date,(select shipment_no from tbl_booking_truck where id=al.booking_id) shipment_no,(select party_truck_number from tbl_booking_truck where id=al.booking_id) party_truck_number from anexture_listing al where al.invoice_id='$inv_no' group by booking_id");
        $query_parti =$this->db->query("select * from anexture_particular_master ");
        foreach($query1->result() as $rwone){
           $rwone->lr_str=$this->get_lr_no($rwone->booking_id);
           $rwone->unloading_point=$this->get_unloading_point($rwone->route_id);
           foreach($query_parti->result() as $rwparti){
            $particular_name="col".$rwparti->id;
            $rwone->$particular_name=  $this->get_invoice_amount($rwone->booking_id,$rwparti->id);
           }
        }
        //var_dump($query1);
        //die();
        $data['query1']=$query1;
        $data['query_parti']=$query_parti;
        $data['inv_no']=$inv_no;
        $query2 =$this->db->query("select * from ledger where identity='$inv_no'");
        $data['query2']=$query2;
        $this->load->view('print_invoice',$data);

	}
	public function print_cominvoice($inv_no=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";


        $query =$this->db->query("select apm.anx_date,(select company_name from tbl_company_master where id=(select company_id from tbl_booking_truck where id=apm.booking_id)) company_name from anexture_listing apm where apm.com_inv_id='$inv_no' group by apm.com_inv_id");
	    $data['query']=$query;
	    $query1 =$this->db->query("select al.booking_id,(select route_id from tbl_booking_truck where id=al.booking_id) route_id,(select lr_date from tbl_booking_truck where id=al.booking_id) lr_date,(select shipment_no from tbl_booking_truck where id=al.booking_id) shipment_no,(select party_truck_number from tbl_booking_truck where id=al.booking_id) party_truck_number from anexture_listing al where al.com_inv_id='$inv_no' group by booking_id");
        $query_parti =$this->db->query("select * from anexture_particular_master ");
        foreach($query1->result() as $rwone){
           $rwone->lr_str=$this->get_lr_no($rwone->booking_id);
           $rwone->unloading_point=$this->get_unloading_point($rwone->route_id);
           foreach($query_parti->result() as $rwparti){
            $particular_name="col".$rwparti->id;
            $rwone->$particular_name=  $this->get_com_invoice_amount($rwone->booking_id,$rwparti->id);
           }
        }
        //var_dump($query1);
        //die();
        $data['query1']=$query1;
        $data['query_parti']=$query_parti;
        $data['inv_no']=$inv_no;


        $this->load->view('print_cominvoice',$data);

	}
	public function print_cominvoice_ex($inv_no=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        $this->load->library(array("excel"));
	    $object = new PHPExcel();
	    $object->setActiveSheetIndex(0);
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
        $table_columns = array("LR No","LR Date","Unloading Point","Shipment No","Truck Number");
        $i=5;
        $query1 =$this->db->query("select * from anexture_particular_master ");
        foreach($query1->result() as $rw){
        $table_columns[$i]=$rw->particular_name;
        $i++;
        }
        $table_columns[$i]="Total";


        $query =$this->db->query("select apm.anx_date,(select company_name from tbl_company_master where id=(select company_id from tbl_booking_truck where id=apm.booking_id)) company_name from anexture_listing apm where apm.com_inv_id='$inv_no' group by apm.com_inv_id");
	    $data['query']=$query;
	    $query1 =$this->db->query("select al.booking_id,(select route_id from tbl_booking_truck where id=al.booking_id) route_id,(select lr_date from tbl_booking_truck where id=al.booking_id) lr_date,(select shipment_no from tbl_booking_truck where id=al.booking_id) shipment_no,(select party_truck_number from tbl_booking_truck where id=al.booking_id) party_truck_number from anexture_listing al where al.com_inv_id='$inv_no' group by booking_id");
        $query_parti =$this->db->query("select * from anexture_particular_master ");
        foreach($query1->result() as $rwone){
           $rwone->lr_str=$this->get_lr_no($rwone->booking_id);
           $rwone->unloading_point=$this->get_unloading_point($rwone->route_id);
           foreach($query_parti->result() as $rwparti){
            $particular_name="col".$rwparti->id;
            $rwone->$particular_name=  $this->get_com_invoice_amount($rwone->booking_id,$rwparti->id);
           }
        }
        //var_dump($query1);
        //die();
        $data['query1']=$query1;
        $data['query_parti']=$query_parti;
        $data['inv_no']=$inv_no;
        
        if(isset($query)){
        foreach($query->result() as $row){
        
        $object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, "Invoice No");
        $object->getActiveSheet()->setCellValueByColumnAndRow(1, 1, $inv_no);
        $object->getActiveSheet()->setCellValueByColumnAndRow(0, 2, "Invoice Date");
        $object->getActiveSheet()->setCellValueByColumnAndRow(1, 2, $row->anx_date);
        $object->getActiveSheet()->setCellValueByColumnAndRow(0, 3, "Company Name");
        $object->getActiveSheet()->setCellValueByColumnAndRow(1, 3, $row->company_name);
        $column = 0;
	    foreach($table_columns as $field)
	    {
	     $object->getActiveSheet()->setCellValueByColumnAndRow($column, 5, $field);
	     $column++;
        }

        $sl=6;
        if(isset($query1)){
        $final_ttl=0;
        foreach($query1->result() as $row1){
        $ttl=0;
        $object->getActiveSheet()->setCellValueByColumnAndRow(0, $sl, $row1->lr_str);
        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $sl, $row1->lr_date);
        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $sl, str_replace("<br/>"," ",$row1->unloading_point));
        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $sl, $row1->shipment_no);
        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $sl, $row1->party_truck_number);


        $i=5;
        foreach($query_parti->result() as $rw){
        $particular_name="col".$rw->id;
        $party_type=$rw->party_type;
        if($party_type=='P'){
        $ttl=$ttl+$row1->$particular_name;
       // $ttl_ary[$i]=$ttl_ary[$i]+$row1->$particular_name;
        }
        if($party_type=='N'){
        $ttl=$ttl-$row1->$particular_name;
        //$ttl_ary[$i]=$ttl_ary[$i]+$row1->$particular_name;
        }
        $object->getActiveSheet()->setCellValueByColumnAndRow($i, $sl, $row1->$particular_name);
        $i++;
        }
        $object->getActiveSheet()->setCellValueByColumnAndRow($i, $sl, $ttl);
       $final_ttl=$final_ttl+$ttl;
       $sl++;
       }}
       }}
       $file_name = time().".xls";
	   $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
	   header('Content-Type: application/vnd.ms-excel');
	   header('Content-Disposition: attachment;filename='.$file_name);
	   $object_writer->save('php://output');
        //$this->load->view('print_cominvoice',$data);

	}
	public function print_cominvoice_ind($inv_no=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";


        $query =$this->db->query("select apm.anx_date,(select company_name from tbl_company_master where id=(select company_id from tbl_booking_truck where id=apm.booking_id)) company_name from anexture_listing apm where apm.com_inv_id='$inv_no' group by apm.com_inv_id");
	    $data['query']=$query;
	    $query1 =$this->db->query("select com_inv_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=al.particular_id) particular_name,al.booking_id,(select route_id from tbl_booking_truck where id=al.booking_id) route_id,(select lr_date from tbl_booking_truck where id=al.booking_id) lr_date,(select shipment_no from tbl_booking_truck where id=al.booking_id) shipment_no,(select party_truck_number from tbl_booking_truck where id=al.booking_id) party_truck_number from anexture_listing al where al.com_inv_id='$inv_no' group by booking_id");

        foreach($query1->result() as $rwone){
           $rwone->lr_str=$this->get_lr_no($rwone->booking_id);
           $rwone->unloading_point=$this->get_unloading_point($rwone->route_id);

        }
        //var_dump($query1);
        //die();
        $data['query1']=$query1;

        $data['inv_no']=$inv_no;


        $this->load->view('print_cominvoice_ind',$data);

	}
	public function print_cominvoice_ind_ex($inv_no=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        $this->load->library(array("excel"));
	    $object = new PHPExcel();
	    $object->setActiveSheetIndex(0);
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
        $table_columns = array("LR No","LR Date","Unloading Point","Shipment No","Truck Number","Particular","Amount");



        $query =$this->db->query("select apm.anx_date,(select company_name from tbl_company_master where id=(select company_id from tbl_booking_truck where id=apm.booking_id)) company_name from anexture_listing apm where apm.com_inv_id='$inv_no' group by apm.com_inv_id");
	    $data['query']=$query;
	    $query1 =$this->db->query("select com_inv_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=al.particular_id) particular_name,al.booking_id,(select route_id from tbl_booking_truck where id=al.booking_id) route_id,(select lr_date from tbl_booking_truck where id=al.booking_id) lr_date,(select shipment_no from tbl_booking_truck where id=al.booking_id) shipment_no,(select party_truck_number from tbl_booking_truck where id=al.booking_id) party_truck_number from anexture_listing al where al.com_inv_id='$inv_no' group by booking_id");

        foreach($query1->result() as $rwone){
           $rwone->lr_str=$this->get_lr_no($rwone->booking_id);
           $rwone->unloading_point=$this->get_unloading_point($rwone->route_id);

        }
        //var_dump($query1);
        //die();
        $data['query1']=$query1;

        $data['inv_no']=$inv_no;
        
        if(isset($query)){
        foreach($query->result() as $row){

        $object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, "Invoice No");
        $object->getActiveSheet()->setCellValueByColumnAndRow(1, 1, $inv_no);
        $object->getActiveSheet()->setCellValueByColumnAndRow(0, 2, "Invoice Date");
        $object->getActiveSheet()->setCellValueByColumnAndRow(1, 2, $row->anx_date);
        $object->getActiveSheet()->setCellValueByColumnAndRow(0, 3, "Company Name");
        $object->getActiveSheet()->setCellValueByColumnAndRow(1, 3, $row->company_name);
        $column = 0;
	    foreach($table_columns as $field)
	    {
	     $object->getActiveSheet()->setCellValueByColumnAndRow($column, 5, $field);
	     $column++;
        }

        $sl=6;
        if(isset($query1)){
        $final_ttl=0;
        foreach($query1->result() as $row1){
        $ttl=0;
        $object->getActiveSheet()->setCellValueByColumnAndRow(0, $sl, $row1->lr_str);
        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $sl, $row1->lr_date);
        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $sl, str_replace("<br/>"," ",$row1->unloading_point));
        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $sl, $row1->shipment_no);
        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $sl, $row1->party_truck_number);
        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $sl, $row1->particular_name);
        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $sl, $row1->com_inv_amt);
       $final_ttl=$final_ttl+$ttl;
       $sl++;
       }}
       }}
        $file_name = time().".xls";
	    $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
	    header('Content-Type: application/vnd.ms-excel');
	    header('Content-Disposition: attachment;filename='.$file_name);
	    $object_writer->save('php://output');
        //$this->load->view('print_cominvoice_ind',$data);

	}
	public function edit_annexture(){
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('anx_no')){
          $anx_no=$this->input->post('anx_no');
          $query=$this->db->query("select booking_id,invoice_id from anexture_listing where invoice_id='$anx_no' group by booking_id");
          foreach($query->result() as $row){
            $route_id=$this->db->query("select route_id from tbl_booking_truck where id='".$row->booking_id."'")->row()->route_id;
            $row->loading_point=$this->get_loading_point($route_id);
            $row->unloading_point=$this->get_unloading_point($route_id);
          }
          $data['query']=$query;
        }
	    $this->load->view('edit_annexture',$data);
    }
    public function edit_annexture_detail($inv_no,$booking_id){
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
        if($inv_no==""||$booking_id==""){
         redirect(base_url("Transport/edit_annexture"));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('file_submit')){
         $parti_count=$this->input->post('parti_count');
         for($i=1;$i<$parti_count;$i++){
          $anx_real_id=$this->input->post('anx_real_id'.$i);
          $anx_amt=$this->input->post('anx_amt'.$i);
          $this->db->query("update anexture_listing set lr_amount='$anx_amt' where id='$anx_real_id'");
         }
         $data['green_alert']="Annexture Data Saved";
        }
        $query=$this->db->query("select *,(select p.particular_name from anexture_particular_master p where p.id=particular_id) particular_name from anexture_listing where invoice_id='$inv_no' and booking_id='$booking_id'");
        $data['query']=$query;
	    $this->load->view('edit_annexture_detail',$data);
    }
	public function closed_booking($order_type=null,$book_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

	    $query =$this->db->query("select bt.*,(select bll.lr_no from bl_booking_lr_list bll where bll.booking_id=bt.id order by bll.id asc limit 0,1) primary_lr,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select emp_name from tbl_employee_master where id=bt.driver_id) driver_name,(select party_name from tbl_party_master where id=bt.party_id) party_name from tbl_booking_truck bt where bt.status='3' and is_deleted='0'");
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        $data['query']=$query;
        $query1 =$this->db->query("select * from tbl_route_master");
	    $data['query1']=$query1;
        $query2 =$this->db->query("select * from tbl_company_master");
	    $data['query2']=$query2;
	    $query3 =$this->db->query("select * from tbl_truck_type_master");
	    $data['query3']=$query3;
	    $query4 =$this->db->query("select * from tbl_truck_master");
	    $data['query4']=$query4;
	    $query5 =$this->db->query("select * from tbl_employee_master where designation='DRIVER'");
	    $data['query5']=$query5;
	    $query6 =$this->db->query("select * from tbl_party_master");
	    $data['query6']=$query6;

		if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_booking_history']==1){
          $this->load->view('closed_booking',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }
	}
	public function get_anexture_amount($booking_id=null,$particular_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $anexture_amount=0;
	    $query =$this->db->query("select  anexture_amount from anexture_listing where booking_id='$booking_id' and particular_id='$particular_id'");
        foreach($query->result() as $row){
        $anexture_amount=$row->anexture_amount;
        }
        return $anexture_amount;
	}
	public function get_anexture_gen($booking_id=null,$particular_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $gen_type=0;
	    $query =$this->db->query("select  gen_type from anexture_listing where booking_id='$booking_id' and particular_id='$particular_id'");
        foreach($query->result() as $row){
        $gen_type=$row->gen_type;
        }
        return $gen_type;
	}
	public function get_anexture_amount_ttl($anx_id=null,$particular_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $anexture_amount=0;
	    $query =$this->db->query("select  sum(anexture_amount) anexture_amount from anexture_listing where anexture_id='$anx_id' and particular_id='$particular_id'");
        foreach($query->result() as $row){
        $anexture_amount=$row->anexture_amount;
        }
        return $anexture_amount;
	}
	public function get_invoice_amount($booking_id=null,$particular_id=null)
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
	public function get_lr_no_ajaxbased($booking_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select  lr_no from bl_booking_lr_list where booking_id='$booking_id'");
        foreach($query->result() as $row){
        $loading_str=$loading_str.$row->lr_no."<br/>";
        }
        echo $loading_str;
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
	public function get_unloading_point_with_add($route_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select (select CONCAT(address1,' ',address2) from tbl_load_unload_master where id=point_id and point_type='2') loading_point from tbl_route_list where route_id='$route_id'");
        foreach($query->result() as $row){
        $loading_str=$loading_str.$row->loading_point."<br/>";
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
    public function get_truck_size($route_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select * from tbl_truck_type_master where id in (select truck_type_id from tbl_route_freight where route_id='$route_id')");
	    //echo $this->db->last_query();
        echo "<label>Truck Size</label>
              <select class=\"form-control\" name=\"truck_size\" onchange=\"set_truck_list(this.value)\" id=\"truck_size_id\">
              <option value=\"\"></option>";
              foreach($query->result() as $row){
              echo "<option value=\"".$row->id."\">".$row->truck_type."</option>";
              }
        echo "</select>";

	}
	public function get_dparty_freight($route_id=null,$truck_type=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $default_party_freight =$this->db->query("select default_party_freight from tbl_route_freight where route_id='$route_id' and truck_type_id='$truck_type'")->row()->default_party_freight;
        echo $default_party_freight;

	}
	public function get_truck_size1($acc_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select * from tbl_truck_type_master where id in (select truck_type_id from tbl_route_freight where route_id=(select route_id from tbl_branch_route_access where id='$acc_id'))");
	    //echo $this->db->last_query();
        echo "<label>Truck Size</label>
              <select class=\"form-control\" name=\"truck_size\">
              <option value=\"\"></option>";
              foreach($query->result() as $row){
              echo "<option value=\"".$row->id."\">".$row->truck_type."</option>";
              }
        echo "</select>";

	}
	public function get_fuel_dtls($route_id=null,$truck_id=null,$truck_size_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select route_distance from tbl_route_master where id='$route_id'");
        foreach($query->result() as $row){
          $route_distance=$row->route_distance;
        }
        $query =$this->db->query("select mileage from tbl_truck_master where id='$truck_id'");
        foreach($query->result() as $row){
          $mileage=$row->mileage;
        }

        if($mileage!=0){
         $fule_req=$route_distance/$mileage;
        }
        else{
         $fule_req=0;
        }
        $fule_price =$this->db->query("select price from fuel_price where date='".date('Y-m-d')."'")->row()->price;
        $adv=round($fule_req*$fule_price,2);
        echo "Distance in KM ".$route_distance."<br/>Truck Mileage ".$mileage."<br/>Fuel Required $fule_req <br/> Fuel Advance $adv";
        echo "#$adv";
        $non_refund_handling =$this->db->query("select non_refund_handling from tbl_route_freight where route_id='$route_id' and truck_type_id='$truck_size_id'")->row()->non_refund_handling;
        //echo "select non_refund_handling from tbl_route_freight where route_id='$route_id' and truck_type_id=(select truck_type_id from tbl_truck_master where id='$truck_id')";
        echo "#$non_refund_handling";
	}
	public function set_truck_list($truck_type=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        //$query =$this->db->query("select id,truck_number from tbl_truck_master where truck_type_id='$truck_type'");
        $query =$this->db->query("select id,truck_number from tbl_truck_master ");
        echo "<label>Truck Number</label>";
        echo "<select class=\"form-control\" name=\"truck_number1\" onchange=\"show_calc(this.value)\">
                <option value=\"\"></option>";
                 foreach($query->result() as $row){
                   echo "<option value=\"".$row->id."\">".$row->truck_number."</option>";
                 }
        echo "</select>";
	}
	public function get_fuel_dtls1($acc_id=null,$truck_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

        $loading_str="";
	    $query =$this->db->query("select route_distance from tbl_route_master where id=(select route_id from tbl_branch_route_access where id='$acc_id')");
        foreach($query->result() as $row){
          $route_distance=$row->route_distance;
        }
        $query =$this->db->query("select mileage from tbl_truck_master where id='$truck_id'");
        foreach($query->result() as $row){
          $mileage=$row->mileage;
        }
        $query =$this->db->query("select fule_price from fuel_master");
        foreach($query->result() as $row){
          $fule_price=$row->fule_price;
        }
        if($mileage!=0){
         $fule_req=$route_distance/$mileage;
        }
        else{
         $fule_req=0;
        }
        $adv=$fule_req*$fule_price;
        echo "Distance in KM ".$route_distance."<br/>Truck Mileage ".$mileage."<br/>Fuel Required $fule_req <br/> Fuel Aproximate Advance $adv";

	}
	public function get_ttl_detention($booking_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();


        $days=0;
        $hour=0;
        $minute=0;
        $second=0;
	    $query =$this->db->query("select * from bl_booking_lr_list where booking_id='$booking_id'");
        foreach($query->result() as $row){
          if($row->arrival_date_time!="0000-00-00 00:00:00" && $row->deperature_date_time!="0000-00-00 00:00:00"){
            $start_date = new DateTime($row->arrival_date_time);
            $since_start = $start_date->diff(new DateTime($row->deperature_date_time));
            $detention=$since_start->d." days<br/>".$since_start->h." hours<br/>".$since_start->i." minutes<br/>".$since_start->s." seconds";
            $second=$second+$since_start->s;
            if($second>60){
             $minute=$minute+((int)$second/60);
             $second=$second%60;
            }
            $minute=$minute+$since_start->i;
            if($minute>60){
             $hour=$hour+((int)$minute/60);
             $minute=$minute%60;
            }
            $hour=$hour+$since_start->h;
            if($hour>24){
             $days=$days+((int)$hour/24);
             $hour=$hour%60;
            }
            $days=$days+$since_start->d;
          }
        }
       return "$days days $hour hour $minute minute $second second";
	}
	public function get_ttl_tit($booking_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        $query =$this->db->query("select deperature_date_time from tbl_booking_truck where id='$booking_id'");
        foreach($query->result() as $row){
        $dep_date=$row->deperature_date_time;
        }
        $query =$this->db->query("select MAX(arrival_date_time) last_arival from bl_booking_lr_list where booking_id='$booking_id'");
        foreach($query->result() as $row){
        $last_arival=$row->last_arival;
        }
        if($dep_date!="0000-00-00 00:00:00" && $last_arival!="0000-00-00 00:00:00"){
         $start_date = new DateTime($dep_date);
         $since_start = $start_date->diff(new DateTime($last_arival));
         $tit=$since_start->d." days ".$since_start->h." hours ".$since_start->i." minutes ".$since_start->s." seconds";
        }
        else{
         $tit="";
        }
       return $tit;

	}

	public function reset_data()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

	    $this->db->query("TRUNCATE TABLE anexture_listing");
	    $this->db->query("TRUNCATE TABLE bl_booking_lr_list");
	    $this->db->query("TRUNCATE TABLE tbl_booking_truck");
	    $this->db->query("TRUNCATE TABLE tbl_branch_route_access");
	    $this->db->query("TRUNCATE TABLE tbl_lrwise_unit_entry");
	    $this->db->query("TRUNCATE TABLE tbl_route_freight");
	    $this->db->query("TRUNCATE TABLE tbl_route_list");
	    $this->db->query("TRUNCATE TABLE tbl_route_master");
	    $this->db->query("TRUNCATE TABLE ledger");


	}
	public function set_permission()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();

	    $q=$this->db->query("select * from tbl_users");
        foreach($q->result() as $rr){
         $user_id=$rr->id;
         $value=array(
           'user_id'=> $user_id
          );
          $this->db->insert('user_permission',$value);
        }


	}
	public function transporter_list($type=null,$del_id=null)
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
               'status'=> '2'
          );
          $this->db->where('sl',$del_id);
          $this->db->update('extra_user',$value);
          $data['red_alert']="Transporter Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '1'
          );
          $this->db->where('sl',$del_id);
          $this->db->update('extra_user',$value);
          $data['info_alert']="Transporter Unblocked";
        }
        if($type!=null&&$type=='rest_pass'&&$del_id!=null){

	      $value=array(
               'password'=> '123456'
          );
          $this->db->where('sl',$del_id);
          $this->db->update('extra_user',$value);
          $data['info_alert']="Employee Password Reset Done";
        }
        if($type!=null&&$type=='approve'&&$del_id!=null){

          $query=$this->db->query("select * from extra_user where sl='$del_id'");
          foreach($query->result() as $rw){
          $value=array(
               'party_name'=> $rw->transporter_name,
               'address'=> $rw->address,
               'phone'=> $rw->driver_mobile,
               'alt_phone'=> '',
               'email'=> '',
               'account_no'=> '',
               'bank'=> '',
               'IFSC'=> '',
               'holder_name'=> ''
          );
          }
          $this->db->insert('tbl_party_master',$value);
          $value=array(
               'status'=> '1'
          );
          $this->db->where('sl',$del_id);
          $this->db->update('extra_user',$value);
          $data['info_alert']="Transporter Approved";
        }
        if($this->input->post('transporter_name')){

          $transporter_name=$this->input->post('transporter_name');
          $driver_name=$this->input->post('driver_name');
          $driver_mobile=$this->input->post('driver_mobile');
          $pass=$this->input->post('pass');
          $truck_no=$this->input->post('truck_no');
          $address=$this->input->post('address');
          $pan_no=$this->input->post('pan_no');
          $aadhar_no=$this->input->post('aadhar_no');
          $cnt =$this->db->query("select count(0) cnt from extra_user where driver_mobile='$driver_mobile'")->row()->cnt;
          if($cnt==0){
          $value=array(
               'transporter_name' => $transporter_name,
               'driver_name'      => $driver_name,
               'driver_mobile'    => $driver_mobile,
               'password'         => $pass,
               'truck_no'         => $truck_no,
               'address'          => $address,
               'pan_no'           => $pan_no,
               'aadhar_no'        => $aadhar_no,
               'status'           => '1'
          );
          $this->db->insert('extra_user',$value);
          $data['green_alert']="New Transporter Added";
          }
          else{
          $data['green_alert']="Mobile No already exist";
          }
        }

        $query=$this->db->query("select * from extra_user order by sl desc");
        $data['query']=$query;

        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'){
          $this->load->view('transporter_list',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function bid_list($advt_list=null,$type=null,$del_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($type!=null&&$type=='select'&&$del_id!=null){
          $sta=$this->db->query("select status from advt_bidding where sl='$del_id'")->row()->status;
          $reg_token=$this->db->query("select reg_token from extra_user where sl=(select extra_user_sl from advt_bidding where sl='$del_id')")->row()->reg_token;
          if($sta==0){
          $this->db->query("update advt_bidding set status='0' where advt_id='$advt_list' and status='1' or status='2' or status='3'");
	      $value=array(
               'status'=> '1'
          );
          $this->db->where('sl',$del_id);
          $this->db->update('advt_bidding',$value);
          $data['green_alert']="Bid Selected";
          $this->push_notification($reg_token,'Your Bid Has Been Selected','Please Provide Driver and Truck Details in Application','1');
          }
        }
        if($type!=null&&$type=='accept'&&$del_id!=null){
          $sta=$this->db->query("select status from advt_bidding where sl='$del_id'")->row()->status;
          $reg_token=$this->db->query("select reg_token from extra_user where sl=(select extra_user_sl from advt_bidding where sl='$del_id')")->row()->reg_token;
          if($sta==2){
          $value=array(
               'status'=> '3'
          );
          $this->db->where('sl',$del_id);
          $this->db->update('advt_bidding',$value);
          $data['green_alert']="Bid Accepted";
          $this->push_notification($reg_token,'Your Bid Has Been Accepted','Please Ready for Transportation','2');
          }
        }
        if($type!=null&&$type=='reject'&&$del_id!=null){
          $sta=$this->db->query("select status from advt_bidding where sl='$del_id'")->row()->status;
          $reg_token=$this->db->query("select reg_token from extra_user where sl=(select extra_user_sl from advt_bidding where sl='$del_id')")->row()->reg_token;
          if($sta==2){
          $value=array(
               'status'=> '4'
          );
          $this->db->where('sl',$del_id);
          $this->db->update('advt_bidding',$value);
          $data['green_alert']="Bid Rjected";
          $this->push_notification($reg_token,'Your Bid Has Been Rejected','Please Try later','3');
          }
        }
        if($advt_list!=""){
        $query=$this->db->query("select *,(select e.transporter_name from extra_user e where e.sl=extra_user_sl) transporter_name from advt_bidding where advt_id='$advt_list' order by sl desc");
        $data['query']=$query;

        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'){
          $this->load->view('bid_list',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }
        }
	}
	public function booking_advt($type=null,$del_id=null)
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
          $this->db->where('sl',$del_id);
          $this->db->update('extra_user',$value);
          $data['red_alert']="Transporter Blocked";
        }
        if($type!=null&&$type=='unblock'&&$del_id!=null){

	      $value=array(
               'status'=> '0'
          );
          $this->db->where('sl',$del_id);
          $this->db->update('extra_user',$value);
          $data['info_alert']="Transporter Unblocked";
        }
        if($this->input->post('admin_route')){
          $admin_route=$this->input->post('admin_route');
          $truck_size=$this->input->post('truck_size');
          $lr_date=$this->input->post('lr_date');
          $party_freight=$this->input->post('party_freight');
          $advance=$this->input->post('advance');
          $non_refundable_handling=$this->input->post('non_refundable_handling');
          $from_date=$this->input->post('from_date');
          $to_date=$this->input->post('to_date');
          $q=$this->db->query("select company_id from tbl_route_master where id='$admin_route'");
          foreach($q->result() as $rw){
           $company=$rw->company_id;
          }
          $value=array(
               'lr_date'       => $lr_date,
               'company_id'    => $company,
               'route_id'      => $admin_route,
               'truck_type_id' => $truck_size,
               'party_freight' => $party_freight,
               'advance'       => $advance,
               'non_refund_handling'=> $non_refundable_handling,
               'from_date'     => $from_date,
               'to_date'       => $to_date,
               'status'        => '0'
          );
          $this->db->insert('tbl_booking_advt',$value);
          $data['green_alert']="New Advt Added";
        }
        $query1 =$this->db->query("select * from tbl_route_master");
	    $data['query1']=$query1;
        $query =$this->db->query("select bt.*,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type from tbl_booking_advt bt where bt.status='0'");
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        $data['query']=$query;

        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'){
          $this->load->view('booking_advt',$data);
		}
		else{
         echo "<h2>You are Not Authorize to Access This Page</h2>";
        }

	}
	public function branch_advt($type=null,$advt_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('truck_no_verify')){
         $advt_id=$this->input->post('advt_id');
         $bid_sl=$this->input->post('bid_sl');
         $db_truck_no=$this->db->query("select truck_no from advt_bidding where sl='$bid_sl'")->row()->truck_no;
         $truck_no_verify=$this->input->post('truck_no_verify');
         $reg_token=$this->db->query("select reg_token from extra_user where sl=(select extra_user_sl from advt_bidding where sl='$bid_sl')")->row()->reg_token;
         if($db_truck_no==$truck_no_verify){


         $value=array(
               'status'=> '5'
          );
          $this->db->where('sl',$bid_sl);
          $this->db->update('advt_bidding',$value);
          $this->push_notification($reg_token,'Truck No verfication Done','Truck No verfication Done','4');
          }
          else{
            echo "<script>alert('Truck no Invalid')</script>";
            $this->push_notification($reg_token,'Truck No Invalid. Please update valid truck no.','Truck No verfication Done','4');
          }
        }
        if($this->input->post('verfy_truck')){

         $bid_sl=$this->input->post('bid_sl');
         $reg_token=$this->db->query("select reg_token from extra_user where sl=(select extra_user_sl from advt_bidding where sl='$bid_sl')")->row()->reg_token;
         $value=array(
               'status'=> '6'
          );
          $this->db->where('sl',$bid_sl);
          $this->db->update('advt_bidding',$value);
          $this->push_notification($reg_token,'Truck Verfication','Truck Verfication for sould Condition Done','5');
        }
        if($this->input->post('confirm_Booking')){
          $advt_id=$this->input->post('advt_id');
          $bid_sl=$this->input->post('bid_sl');
          //$shipment_no=$this->input->post('shipment_no');
          //$waybill_no=$this->input->post('waybill_no');

          $q=$this->db->query("select * from tbl_booking_advt where id='$advt_id'");
          foreach($q->result() as $r){

          $admin_route=$r->route_id;
          $truck_size=$r->truck_type_id;
          $lr_date=$r->lr_date;
          $company=$r->company_id;
          $non_refund_handling=$r->non_refund_handling;
          }
          $q1=$this->db->query("select * from advt_bidding where advt_id='$advt_id' and status='6'");
          foreach($q1->result() as $r1){
          $extra_user_sl=$r1->extra_user_sl;
          $party_freight=$r1->party_freight;
          $advance=$r1->advance;
          $driver_name=$r1->driver_name;
          $driver_no=$r1->driver_no;
          $truck_no=$r1->truck_no;
          }
          $q2=$this->db->query("select driver_mobile from extra_user where sl='$extra_user_sl'");
          foreach($q2->result() as $r2){
          $driver_mobile=$r2->driver_mobile;
          }
          //echo "select id from tbl_party_master where phone='$driver_mobile'";
          $q3=$this->db->query("select id from tbl_party_master where phone='$driver_mobile'");
          foreach($q3->result() as $r3){
          $party_id=$r3->id;
          }
          $q4=$this->db->query("select freight_amount from tbl_route_freight where route_id='$admin_route' and truck_type_id='$truck_size'");
          foreach($q4->result() as $r4){
          $companyfreight=$r4->freight_amount;
          }
          $value=array(
               'status'=> '7'
          );
          $this->db->where('sl',$bid_sl);
          $this->db->update('advt_bidding',$value);
          $shipment_no=$truck_no;
          $waybill_no="";
          $value=array(
               'lr_date'            => $lr_date,
               'shipment_no'        => $shipment_no,
               'waybill_no'         => $waybill_no,
               'company_id'         => $company,
               'route_id'           => $admin_route,
               'truck_type_id'      => $truck_size,
               'own_party_truck'    => '2',
               'party_truck_number' => $truck_no,
               'driver_id'          => '0',
               'driver_number'      => $driver_no,
               'party_id'           => $party_id,
               'fuel_advance'       => '0',
               'own_handling_charge'=> $non_refund_handling,
               'refundable_handling'=> '0',
               'own_exp_charge'     => '0',
               'party_freight'      => $party_freight,
               'companyfreight'     => $companyfreight,
               'advance'            => $advance,
               'status'             => '0',
               'dep_status'         => '0',
               'bookedby_branch_id' => $_SESSION['mangala_branch_id'],
               'created_by'         => $_SESSION['mangala_id'],
               'created_on'         => date('Y-m-d')
          );
          $this->db->insert('tbl_booking_truck',$value);
          $booking_id=$this->db->insert_id();
          $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> '1',
               'to_type'=> '3',
               'to_info'=> $party_id,
               'amount'=> $advance,
               'tran_type'=> '1',
               'identity'=>$booking_id,
               'remark'=> "Party Advance For Shipment No $shipment_no"

           );
           $this->db->insert('ledger',$value);
           $value=array(
               'date'=> date('Y-m-d'),
               'from_type'=> '1',
               'from_info'=> '1',
               'to_type'=> '3',
               'to_info'=> $party_id,
               'amount'=> $non_refund_handling,
               'tran_type'=> '1',
               'identity'=>$booking_id,
               'remark'=> "Handling Charge for Party Truck Shipment No $shipment_no"

           );
           $this->db->insert('ledger',$value);
           
           
           
           $q=$this->db->query("select point_id from tbl_route_list where route_id='$admin_route' and point_type='2'");
          foreach($q->result() as $rw){
          //$new_lr_str=str_pad($_SESSION['mangala_branch_id'], 2, '0', STR_PAD_LEFT).date('ymd').str_pad($max_lr_no, 4, '0', STR_PAD_LEFT);
           $point_id=$rw->point_id;
           $value=array(
           'booking_id'=> $booking_id,
           //'lr_no'=> $new_lr_str,
           'point_id'=> $point_id
           );
           $this->db->insert('bl_booking_lr_list',$value);
           //$max_lr_no++;
          }
          $query =$this->db->query("select id from anexture_particular_master");
         foreach($query->result() as $row){
          if($row->id==1){
           $value=array(
           'particular_id'=> $row->id,
           'booking_id'=> $booking_id,
           'lr_amount'=> $party_freight,
           'anexture_amount'=> $companyfreight,
           'status'=> '1'
           );
           $this->db->insert('anexture_listing',$value);
          }
          elseif($row->id==2){
           $value=array(
           'particular_id'=> $row->id,
           'booking_id'=> $booking_id,
           'lr_amount'=> $advance,
           'anexture_amount'=> '0',
           'status'=> '1'
           );
           $this->db->insert('anexture_listing',$value);
          }
          elseif($row->id==3){
           $value=array(
           'particular_id'=> $row->id,
           'booking_id'=> $booking_id,
           'lr_amount'=> $non_refund_handling,
           'anexture_amount'=> '0',
           'status'=> '1'
           );
           $this->db->insert('anexture_listing',$value);
          }
          else{
          $value=array(
           'particular_id'=> $row->id,
           'booking_id'=> $booking_id
           );
           $this->db->insert('anexture_listing',$value);
          }
         }
           
           
          $this->db->query("update advt_bidding set status='5' where advt_id='$advt_id' and status='3'");

          $_SESSION['green_alert']="Booking Confirmed";
          $reg_token=$this->db->query("select reg_token from extra_user where sl=(select extra_user_sl from advt_bidding where sl='$bid_sl')")->row()->reg_token;
          $this->push_notification($reg_token,'Truck Booking Confirmed','Your Truck Booked and Loading process ongoing','6');
          redirect(base_url("Transport/branch_advt"));
        }

        $query =$this->db->query("select bt.id advt_id,bt.*,(select bid.party_freight from advt_bidding bid where bid.advt_id=bt.id and (bid.status='3' or bid.status='5' or bid.status='6')) bd_party_freight,(select bid.advance from advt_bidding bid where bid.advt_id=bt.id and (bid.status='3' or bid.status='5' or bid.status='6')) bd_advance,(select bid.sl from advt_bidding bid where bid.advt_id=bt.id and (bid.status='3' or bid.status='5' or bid.status='6')) bid_sl,(select bid.status from advt_bidding bid where bid.advt_id=bt.id and (bid.status='3' or bid.status='5' or bid.status='6')) bid_status,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name,(select truck_type from tbl_truck_type_master where id=bt.truck_type_id) truck_type,(select driver_name from advt_bidding where (status='3' or status='5' or status='6') and advt_id=bt.id) driver_name,(select driver_no from advt_bidding where (status='3' or status='5' or status='6') and advt_id=bt.id) driver_no,(select truck_no from advt_bidding where (status='3' or status='5' or status='6') and advt_id=bt.id) truck_no from tbl_booking_advt bt where bt.route_id in (select id from tbl_route_master where company_id=(select company_id from tbl_branch_master where id='".$_SESSION['mangala_branch_id']."')) and bt.id in (select advt_id from advt_bidding where status='3' or status='5' or status='6')");
        foreach($query->result() as $row){
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        }
        $data['query']=$query;


        $this->load->view('branch_advt',$data);


	}
	public function edit_lrno($type=null,$advt_id=null)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($this->input->post('status_lr_id')){
         $status_lr_id=$this->input->post('status_lr_id');
         $lr_no=$this->input->post('lr_no');
         $value=array(
               'lr_no'=> $lr_no
          );
          $this->db->where('id',$status_lr_id);
          $this->db->update('bl_booking_lr_list',$value);
        }
        /*$query =$this->db->query("select bt.*,(select cm.company_name from tbl_company_master cm where cm.id=bt.company_id) company_name from tbl_booking_truck bt where bt.status='0' and bt.dep_status='1'");
        foreach($query->result() as $row){
         $row->lr_str=$this->get_lr_no($row->id);
         $row->unit_str=$this->get_unit_qun($row->id);
         $row->loading_point=$this->get_loading_point($row->route_id);
         $row->unloading_point=$this->get_unloading_point($row->route_id);
        } */
        
        $query =$this->db->query("select bl.*,(select address1 from tbl_load_unload_master where id=bl.point_id) point,(select shipment_no from tbl_booking_truck where id=bl.booking_id) shipment_no,(select lr_date from tbl_booking_truck where id=bl.booking_id) lr_date from bl_booking_lr_list bl where bl.booking_id in (select id from tbl_booking_truck where status='0' and dep_status!='0')");
        $data['query']=$query;
	    $this->load->view('edit_lrno',$data);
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
