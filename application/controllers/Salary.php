<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Salary extends CI_Controller {


	public function attendance_entry()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
	    if($this->input->post('save_submit')){
           $gen_count=$this->input->post('get_count');
           $at_date=$this->input->post('at_date');

           for($i=1;$i<$gen_count;$i++){
               $emp=$this->input->post('emp'.$i);
               $pre=$this->input->post('pre'.$i);
               $value=array(
               'att_date'=> $at_date,
               'employee_id'=> $emp,
               'status'=> $pre
               );

               $this->db->insert('attendance',$value);
           }
         $data['green_alert']="Attendance done for date $at_date.";
        }
        if($this->input->post('att_date')){
          $att_date=$this->input->post('att_date');
          $q=$this->db->query("select count(0) cnt from attendance where att_date='$att_date'");
          foreach($q->result() as $rr){
           $cnt=$rr->cnt;
          }
          if($cnt>0){
           $data['red_alert']="Attendance for $att_date is done.";
          }
          else{
           $query =$this->db->query("select * from tbl_employee_master where status='0'");
           $data['query']=$query;
           $data['att_date']=$att_date;
          }
        }
		$this->load->view('attendance_entry',$data);
	}
	public function day_wise_attendance()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        if($this->input->post('att_date')){
          $att_date=$this->input->post('att_date');
          $q=$this->db->query("select count(0) cnt from attendance where att_date='$att_date'");
          foreach($q->result() as $rr){
           $cnt=$rr->cnt;
          }
          if($cnt>0){
            $query =$this->db->query("select *,(select em.emp_name from tbl_employee_master em where em.id=employee_id) emp_name from attendance");
            $data['query']=$query;
            $data['att_date']=$att_date;
          }
          else{
           $data['red_alert']="No Attendance for $att_date.";
          }
        }
		$this->load->view('day_wise_attendance',$data);
	}
	public function month_wise_attendance()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";

        if($this->input->post('month')&&$this->input->post('year')){
          $month=$this->input->post('month');
          $year=$this->input->post('year');
          $query =$this->db->query("select em.emp_name,(select count(0) from attendance at where at.employee_id=em.id and at.status='1' and MONTH(at.att_date)='$month' and YEAR(at.att_date)='$year') presnt_count,(select count(0) from attendance at where at.employee_id=em.id and at.status='2' and MONTH(at.att_date)='$month' and YEAR(at.att_date)='$year') absent_count,(select count(0) from attendance at where at.employee_id=em.id and at.status='3' and MONTH(at.att_date)='$month' and YEAR(at.att_date)='$year') leave_count from tbl_employee_master em");

          $data['query']=$query;

        }
		$this->load->view('month_wise_attendance',$data);
	}
    public function process_salary()
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        if(!isset($_SESSION['mangala_username'])){
          redirect(base_url(""));
        }
	    $data['title']="Maa Mangala Road Transport";
        if($this->input->post('salary_submit')){
          $get_count=$this->input->post('get_count');

          for($i=1;$i<$get_count;$i++){
            if($this->input->post('prssal'.$i)){
              $prsal_id=$this->input->post('prssal'.$i);
              $q =$this->db->query("select * from salary_muster where id='$prsal_id'");
              foreach($q->result() as $r){
                $sal_id=$r->id;
                $value=array(
                 'date'=> date('Y-m-d'),
                 'from_type'=> '1',
                 'from_info'=> '1',
                 'to_type'=> '5',
                 'to_info'=> $r->emp_id,
                 'amount'=> $r->amount,
                 'identity'=> 'salary',
                 'remark'=> 'For the month of '.$r->for_month."-".$r->for_year,
                );
                $this->db->insert('ledger',$value);
                
                $value=array(
                  'status'=> '1'
                );
                $this->db->where('id',$sal_id);
                $this->db->update('salary_muster',$value);
              }
            }
          }
         $data['green_alert']="Salary Processed";
        }
        if($this->input->post('month')&&$this->input->post('year')){
          $month=$this->input->post('month');
          $year=$this->input->post('year');

          $q =$this->db->query("select count(0) cnt from salary_muster where for_month='$month' and for_year='$year'");
          foreach($q->result() as $r){
           $cnt=$r->cnt;
          }
          if($cnt>0){
           $this->db->query("delete from salary_muster where for_month='$month' and for_year='$year'");
          }
          if($cnt==0){
            $qry =$this->db->query("select * from tbl_employee_master where status='0'");
            foreach($qry->result() as $rw){
              $emp_id=$rw->id;
              $sal_amt=$rw->salary;
              $ttl_workdays_cnt=$this->get_total_workdays_count($emp_id,$month,$year);
              $get_att_count=$this->get_attendance_count($emp_id,$month,$year);
              //echo "$ttl_workdays_cnt $get_att_count<br>";

              if($ttl_workdays_cnt!=0){
              $month_sal=($sal_amt/$ttl_workdays_cnt)*$get_att_count;
              $value=array(
               'for_month'=> $month,
               'for_year'=> $year,
               'process_date'=> date('Y-m-d'),
               'emp_id'=> $emp_id,
               'amount'=> $month_sal,
               'status'=> '0'
               );

             $this->db->insert('salary_muster',$value);
             }

            }
            //die();
          }
          $query =$this->db->query("select *,(select em.emp_name from tbl_employee_master em where em.id=emp_id and em.status='0') emp_name from salary_muster where for_month='$month' and for_year='$year' and status='0'");
          $data['query']=$query;

        }
		$this->load->view('process_salary',$data);
	}
    public function get_attendance_count($emp_id,$month,$year)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        $q =$this->db->query("select count(0) cnt from attendance where employee_id='$emp_id' and MONTH(att_date)='$month' and YEAR(att_date)='$year' and (status='1' or status='3')");
          foreach($q->result() as $r){
           $cnt=$r->cnt;
          }
       return $cnt;
    }
    public function get_total_workdays_count($emp_id,$month,$year)
	{
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
        $q =$this->db->query("select count(0) cnt from attendance where employee_id='$emp_id' and MONTH(att_date)='$month' and YEAR(att_date)='$year'");

          foreach($q->result() as $r){
           $cnt=$r->cnt;
          }
        return $cnt;
    }

}
