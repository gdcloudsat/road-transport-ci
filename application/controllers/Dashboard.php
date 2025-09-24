<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function index()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('fuel_price')){
         $fuel_price=$this->input->post('fuel_price');
         $value=array(
               'date'=> date('Y-m-d'),
               'price'=> $fuel_price
         );
         $this->db->insert('fuel_price',$value);
        }
	    $fuel_status=$this->db->query("select count(0) cnt from fuel_price where date='".date('Y-m-d')."'")->row()->cnt;
        if($_SESSION['mangala_user_type']=='admin'&&$fuel_status==0){
         $data['fuel_price_update']=0;
        }
        elseif($_SESSION['mangala_user_type']=='admin'||$_SESSION['mangala_user_type']=='superadmin'){
          $query=$this->db->query("select * from tbl_branch_master");
          foreach($query->result() as $row){
            $row->booking=$this->db->query("select count(0) cnt from tbl_booking_truck where company_id='".$row->company_id."' and status='0' and lr_date=CURDATE()")->row()->cnt;
            $row->followup=$this->db->query("select count(0) cnt from tbl_booking_truck where company_id='".$row->company_id."' and status='1' and lr_date=CURDATE()")->row()->cnt;
            $row->companyfreight_sum=$this->db->query("select COALESCE(sum(companyfreight),0) companyfreight_sum from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->companyfreight_sum;
            $row->party_freight_sum=$this->db->query("select COALESCE(sum(party_freight),0) party_freight_sum from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->party_freight_sum;
            $row->party_adv=$this->db->query("select COALESCE(sum(advance),0) party_adv from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->party_adv;
            $row->own_v_exp=$this->db->query("select COALESCE(sum(fuel_advance+own_handling_charge+refundable_handling),0) own_v_exp from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->own_v_exp;
            $row->cash_transfer=$this->db->query("select COALESCE(sum(amount),0) cash_transfer from ledger where (from_type='1' or from_type='7') and to_type='4' and to_info='".$row->id."' and date=CURDATE()")->row()->cash_transfer;
            
            
            
            $row->direct_exp=$this->db->query("select COALESCE(sum(fuel_advance+own_handling_charge+own_exp_charge+advance),0) direct_exp from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->direct_exp;
            $row->pl=$row->companyfreight_sum-$this->db->query("select COALESCE(sum(fuel_advance+own_handling_charge+party_freight),0) direct_exp from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->direct_exp;
            $row->indirect_exp=$this->db->query("select COALESCE(sum(amount),0) indirect_exp from ledger where from_type='4' and from_info='".$row->id."' and to_type='8' and date=CURDATE()")->row()->indirect_exp;
            
            
            $q=$this->db->query("select sum(amount) credit_bal from ledger where to_type='4' and to_info='".$row->id."'");
            foreach($q->result() as $r){
              $credit_bal=$r->credit_bal;
            }
            $q=$this->db->query("select sum(amount) debit_bal from ledger where from_type='4' and from_info='".$row->id."'");
            foreach($q->result() as $r){
            $debit_bal=$r->debit_bal;
            }
            $row->closing=$credit_bal-$debit_bal;
          }
          $data['query']=$query;


         /* $chrt_str="";
          $q13=$this->db->query("SELECT MONTH(lr_date) lr_month,YEAR(lr_date) lr_year,count(0) cnt FROM `tbl_booking_truck` group by MONTH(lr_date),YEAR(lr_date) order by YEAR(lr_date),MONTH(lr_date)")->result();
          foreach($q13 as $rw){
           $chrt_str=$chrt_str."{ label: \"".$rw->lr_month."-".$rw->lr_year."\", y: ".$rw->cnt." },";
          }
          $data['chrt_str']= $chrt_str;  */
          $chrt_str="";
          $amt=array(7);

          for($i=1;$i<=12;$i++){
           if($i<10){
            $j="0".$i;
           }
           else{
            $j=$i;
           }
           $q_chrt=$this->db->query("select * from tbl_branch_master where status='0'");
           foreach($q_chrt->result() as $r){
            $branch_id=$r->id;
            $branch_name=$r->branch;
            $q2_chrt =$this->db->query("select * from anexture_particular_master");
            foreach($q2_chrt->result() as $r2){
             $amt[$r2->id]=0;
            }
            $q1_chrt=$this->db->query("select sum(com_inv_amt) com_inv_amt,particular_id from anexture_listing where pay_status='0' and booking_id in (select id from tbl_booking_truck where Month(lr_date)='$j' and company_id in (select tb.company_id from tbl_branch_master tb where tb.id='$branch_id')) group by particular_id");
            //echo $this->db->last_query()."<br/>";
            foreach($q1_chrt->result() as $r1){
              $amt[$r1->particular_id]=$r1->com_inv_amt;
            }
            //var_dump($q1_chrt->result());
            $ttl=0;
            foreach($q2_chrt->result() as $r2){
             if($r2->party_type=='P'){
             $ttl=$ttl+$amt[$r2->id];
             }
             else{
             $ttl=$ttl-$amt[$r2->id];
             }
            }
            $chrt_str=$chrt_str."{ label: \"".$j."-".$branch_id."\", y: ".$ttl." },";
           }
          }
          //echo $chrt_str;
          //die();
          $data['chrt_str']= $chrt_str;
          $q_party=$this->db->query("select DATEDIFF(inv_date,CURDATE()) date_diff,booking_id,inv_date,invoice_id,count(0) no_lr,sum(lr_amount) ttl_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where booking_id in (select tbtw.id from tbl_booking_truck tbtw where tbtw.dep_status='1') and invoice_id!='' and pay_status='0'  group by invoice_id");
          $query1 =$this->db->query("select * from anexture_particular_master");

          foreach($q_party->result() as $rwone){
           $bk_id=$rwone->booking_id;
           $ttl=0;
           $q=$this->db->query("select tpm.party_name from tbl_party_master tpm where tpm.id in (select party_id from tbl_booking_truck where id='$bk_id')");
           foreach($q->result() as $rr){
            $rwone->party_name=$rr->party_name;
           }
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
          $data['q_party']= $q_party;
          $q_company =$this->db->query("select DATEDIFF(anx_date,CURDATE()) date_diff,booking_id,gen_type,anx_date,com_inv_id,count(0) no_lr,sum(com_inv_amt) ttl_amt,(select apm.particular_name from anexture_particular_master apm where apm.id=particular_id) particular_name from anexture_listing where com_inv_id!='' and rec_status='0'  group by com_inv_id");
          foreach($q_company->result() as $rwone){
           $bk_id=$rwone->booking_id;

           $q=$this->db->query("select tpm.company_name from tbl_company_master tpm where tpm.id in (select company_id from tbl_booking_truck where id='$bk_id')");
           foreach($q->result() as $rr){
            $rwone->company_name=$rr->company_name;
           }
          }
          $data['q_company']= $q_company;
          $q_att=$this->db->query("select *,(select em.emp_name from tbl_employee_master em where em.id=employee_id) emp_name from attendance where att_date=CURDATE() and status='2'");
          $data['q_att']= $q_att;
          $frtydaysbfr=date('Y-m-d', strtotime(' - 40 days'));
          $fivedaysbfr=date('Y-m-d', strtotime(' - 5 days'));
          $today_day=date('Y-m-d');

          $q_not=$this->db->query("select * from tbl_vechile_expence where '$today_day' between DATE_SUB(valid_upto, INTERVAL 40 DAY) and valid_upto");
          //echo "select * from tbl_vechile_expence where '$today_day' between DATE_SUB(valid_upto, INTERVAL 40 DAY) and valid_upto";
          //die();
          $data['q_not']= $q_not;
          $q_not1=$this->db->query("select * from loan_list where '$today_day' between DATE_SUB(emi_date, INTERVAL 5 DAY) and emi_date");
          //echo "select * from loan_list where '$today_day' between '$fivedaysbfr' and emi_date";
          //die();
          $data['q_not1']= $q_not1;
          
        }
        else{
          $query=$this->db->query("select * from tbl_branch_master where id='".$_SESSION['mangala_branch_id']."'");
          foreach($query->result() as $row){
            $row->booking=$this->db->query("select count(0) cnt from tbl_booking_truck where company_id='".$row->company_id."' and status='0' and lr_date=CURDATE()")->row()->cnt;
            $row->followup=$this->db->query("select count(0) cnt from tbl_booking_truck where company_id='".$row->company_id."' and status='1' and lr_date=CURDATE()")->row()->cnt;
            $row->companyfreight_sum=0;
            $row->party_freight_sum=$this->db->query("select COALESCE(sum(party_freight),0) party_freight_sum from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->party_freight_sum;
            $row->pl=0;

            $row->cash_transfer=$this->db->query("select COALESCE(sum(amount),0) cash_transfer from ledger where (from_type='1' or from_type='7') and to_type='4' and to_info='".$row->id."' and date=CURDATE()")->row()->cash_transfer;
            $row->direct_exp=$this->db->query("select COALESCE(sum(fuel_advance+own_handling_charge+own_exp_charge+advance),0) direct_exp from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->direct_exp;
            $row->party_adv=$this->db->query("select COALESCE(sum(advance),0) party_adv from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->party_adv;
            $row->own_v_exp=$this->db->query("select COALESCE(sum(fuel_advance+own_exp_charge),0) own_v_exp from tbl_booking_truck where company_id='".$row->company_id."' and lr_date=CURDATE()")->row()->own_v_exp;
            $row->indirect_exp=$this->db->query("select COALESCE(sum(amount),0) indirect_exp from ledger where from_type='4' and from_info='".$row->id."' and to_type='8' and date=CURDATE()")->row()->indirect_exp;
            $q=$this->db->query("select sum(amount) credit_bal from ledger where to_type='4' and to_info='".$row->id."'");
            foreach($q->result() as $r){
              $credit_bal=$r->credit_bal;
            }
            $q=$this->db->query("select sum(amount) debit_bal from ledger where from_type='4' and from_info='".$row->id."'");
            foreach($q->result() as $r){
            $debit_bal=$r->debit_bal;
            }
            $row->closing=$credit_bal-$debit_bal;
          }
          $data['query']=$query;
          $chrt_str="";
          $q13=$this->db->query("SELECT MONTH(lr_date) lr_month,YEAR(lr_date) lr_year,count(0) cnt FROM `tbl_booking_truck` group by MONTH(lr_date),YEAR(lr_date) order by YEAR(lr_date),MONTH(lr_date)")->result();
          foreach($q13 as $rw){
           $chrt_str=$chrt_str."{ label: \"".$rw->lr_month."-".$rw->lr_year."\", y: ".$rw->cnt." },";
          }
          $data['chrt_str']= $chrt_str;
        }
		$this->load->view('mis-home',$data);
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
}
