<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class mis_allopp_model extends CI_Model {
    function get_bis_opp($biop_id=null)
    {
    if($biop_id==null)
    {
    /*$this->db->from('business_opportunity');
    $this->db->limit(10);
    return $this->db->get()->result();   */
    return $this->db->get('business_opportunity')->result();
    }
    else
    {
     return $this->db->get_where('business_opportunity', array('id' => $biop_id))->result();
    }
    }
    function get_bis_opp1($biop_id=null)
    {
     $date=date('Y-m-d');
     $query=$this->db->query("select * from business_opportunity bo where bo.status='1' and bo.eligible='1' and bo.date_submit > '$date' and NOT EXISTS(SELECT b.id FROM bidding b WHERE b.bo_id=bo.id AND b.status=1) order by date_submit")->result();
     return $query;
    }

    function get_notices($notice_id)
    {
    return $this->db->get_where('notices', array('notice_id' => $notice_id))->result();
    }
    function get_mode($mode_id)
    {
    return $this->db->get_where('modes', array('mode_id' => $mode_id))->result();
    }
    function get_country($country_id)
    {
    return $this->db->get_where('countries', array('country_id' => $country_id))->result();
    }
    function get_state($state_id)
    {
    return $this->db->get_where('states', array('state_id' => $state_id))->result();
    }
    function get_user($user_id)
    {
    return $this->db->get_where('users', array('user_id' => $user_id))->result();
    }
    function get_client($client_id)
    {
    return $this->db->get_where('clients', array('client_id' => $client_id))->result();
    }
    function get_ad_source($ad_source_id)
    {
    return $this->db->get_where('adv_source', array('id' => $ad_source_id))->result();
    }
    function get_ad_source_detail($ad_source_detail_id)
    {
    return $this->db->get_where('adv_source_detail', array('id' => $ad_source_detail_id))->result();
    }
    function get_sector($sector_id)
    {
    return $this->db->get_where('sectors', array('sector_id' => $sector_id))->result();
    }
     function get_fnction($fnction_id)
    {
    return $this->db->get_where('functions', array('function_id' => $fnction_id))->result();
    }
    function get_bid_status($bo_id)
    {
    return $this->db->get_where('bidding', array('bo_id' => $bo_id))->result();
    }
     function get_bid_result($result_id)
    {
    return $this->db->get_where('bid_result', array('id' => $result_id))->result();
    }
    function get_subject($subject_id)
    {
    return $this->db->get_where('subjects', array('subject_id' => $subject_id))->result();
    }
    function get_position($position_id)
    {
    return $this->db->get_where('positions', array('position_id' => $position_id))->result();
    }
    
    function get_bid_result1($op_id)
    {
    $this->db->select('b.status,br.name result',FALSE);
    $this->db->from('bidding b');
    $this->db->join('bid_result br','b.result=br.id','LEFT');
    $this->db->where('b.bo_id',$op_id);
    return $this->db->get()->result();
    //return $this->db->get_where('bidding', array('bo_id' => $op_id))->result();
    }
    function get_bid_info($bo_id)
    {
    return $this->db->get_where('bidding', array('bo_id' => $bo_id))->result();
    }
    
    
    
    	public function getBids($user_rank_id=null,$user_id=null) {
    	if($user_rank_id==1||$user_rank_id==2)
    	{
		$this->db->select('b.assigned_by as ass_user_id,b.attachment,b.attachment2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo','bo.id=b.bo_id','LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
 	    $this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
        if($user_id!='2'&&$user_id!='1')
		{
         $this->db->where('b.team_lead', $user_id);
        }
		$this->db->where('bo.status', 1);
		$this->db->where('bo.eligible', 1);
		$this->db->where('bo.date_submit >=', 'NOW()',FALSE);
		$this->db->where('b.status=1', NULL,FALSE);
		$this->db->order_by("bo.date_submit","Asc");
		return $this->db->get()->result();
		}
		elseif($user_rank_id==3||$user_rank_id==5||$user_rank_id==6)
		{

		if($user_rank_id==3)
		{
          $team_lead_id=$user_id;

        }
		else
		{
          $team_lead_id=$this->get_team($user_id);

        }

        $this->db->select('b.assigned_by as ass_user_id,b.attachment,b.attachment2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id and bo.team_lead='$team_lead_id'",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
        //$this->db->where('b.team_lead', $team_lead_id);
		$this->db->where('bo.status', 1);
		$this->db->where('bo.eligible', 1);
		$this->db->where('bo.date_submit >=', 'NOW()',FALSE);
		$this->db->where('b.status=1', NULL,FALSE);
		return $this->db->get()->result();
        }
	}
	
	public function getBids1($user_rank_id=null,$user_id=null) {
		$date = date('Y-m-d');
		$date = strtotime($date);
		$date = strtotime("-7 day", $date);
		$date = date('Y-m-d', $date);
        if($user_rank_id==1||$user_rank_id==2)
    	{
		$this->db->select('b.assigned_by as ass_user_id,b.attachment,b.attachment2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo','bo.id=b.bo_id','LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
 	    $this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
		if($user_id!='2')
		{
         $this->db->where('b.team_lead', $user_id);
        }
		$this->db->where('bo.status', 1);
		$this->db->where('bo.eligible', 1);
		$this->db->where('bo.date_submit >=', 'NOW()',FALSE);
		$this->db->where('b.status=1', NULL,FALSE);
		$this->db->order_by("bo.date_submit","Asc");
		return $this->db->get()->result();
		}
		elseif($user_rank_id==3||$user_rank_id==5||$user_rank_id==6)
		{

		if($user_rank_id==3)
		{
          $team_lead_id=$user_id;

        }
		else
		{
          $team_lead_id=$this->get_team($user_id);

        }

        $this->db->select('b.assigned_by as ass_user_id,b.attachment,b.attachment2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id and bo.team_lead='$team_lead_id'",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
        //$this->db->where('b.team_lead', $team_lead_id);
		$this->db->where('bo.status', 1);
		$this->db->where('bo.eligible', 1);
		$this->db->where('bo.date_submit >=', "'".$date."'",FALSE);
		$this->db->where('b.status=1', NULL,FALSE);
		return $this->db->get()->result();
        }
	}

	public function get_team($user_id)
     {
      $query8 = $this->db->query("select u.team_lead,r.rank_id from users u,roles r where u.role=r.role_id and u.user_id='$user_id'");
      foreach($query8->result() as $row)
      {
       $team_lead=$row->team_lead;
       if($row->rank_id==3)
       {

        return $user_id;
       }
       elseif($row->rank_id>3)
       {
         return $this->get_team($team_lead);
       }
      }
     }
  public function getProgress($project_id) {

		$this->db->where('bid_id',$project_id);
		return $this->db->get('bid_progress')->result();
	}

	//AllBidding
	public function getallBids($user_rank_id=null,$user_id=null) {
    	if($user_rank_id==1)
    	{
  $this->db->select('bo.remark bid_adive2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id ",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
		$this->db->where('b.bid_status', 2);

		return $this->db->get()->result();
		}
		elseif($user_rank_id==3||$user_rank_id==5||$user_rank_id==6)
		{
		if($user_rank_id==3)
		{
          $team_lead_id=$user_id;
        }
		else
		{
          $team_lead_id=$this->get_team($user_id);
        }
        $this->db->select('bo.remark bid_adive2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id and bo.team_lead='$team_lead_id'",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
		$this->db->where('bo.status', 1);
		$this->db->where('bo.eligible', 1);
		$this->db->where('b.status=1', NULL,FALSE);
        }
	}
	
	public function getallBids_year($user_rank_id=null,$user_id=null,$year=null) {
    	if($user_rank_id==1)
    	{
        $this->db->select('b.attachment att1,b.attachment2 att2,bo.remark bid_adive2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id ",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
        $this->db->where('b.bid_status', 2);
		$this->db->where('YEAR(bo.date_submit)', $year);
		//echo $this->db->last_query();
		return $this->db->get()->result();
		}
		elseif($user_rank_id==3||$user_rank_id==5||$user_rank_id==6)
		{
		if($user_rank_id==3)
		{
          $team_lead_id=$user_id;
        }
		else
		{
          $team_lead_id=$this->get_team($user_id);
        }
        $this->db->select('b.attachment att1,b.attachment2 att2,bo.remark bid_adive2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id and bo.team_lead='$team_lead_id'",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
		$this->db->where('bo.status', 1);
		$this->db->where('bo.eligible', 1);
		$this->db->where('YEAR(bo.date_submit)', $year);
		$this->db->where('b.status=1', NULL,FALSE);
		//echo $this->db->last_query();
		return $this->db->get()->result();
        }
	}
	
	public function getallBids_opid($user_rank_id=null,$user_id=null,$opid=null) {
    	if($user_rank_id==1)
    	{
  $this->db->select('b.attachment att1,b.attachment2 att2,bo.remark bid_adive2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id ",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
		$this->db->where('bo.id', $opid);
        $this->db->where('b.bid_status', 2);
        echo $this->db->last_query();
		return $this->db->get()->result();
		}
		elseif($user_rank_id==3||$user_rank_id==5||$user_rank_id==6)
		{
		if($user_rank_id==3)
		{
          $team_lead_id=$user_id;
        }
		else
		{
          $team_lead_id=$this->get_team($user_id);
        }
        $this->db->select('b.attachment att1,b.attachment2 att2,bo.remark bid_adive2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id and bo.team_lead='$team_lead_id'",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
		$this->db->where('bo.status', 1);
		$this->db->where('bo.id', $opid);
		$this->db->where('bo.eligible', 1);
		$this->db->where('b.status=1', NULL,FALSE);
		return $this->db->get()->result();
        }
	}
	
	
	public function getallBids_all($user_rank_id=null,$user_id=null,$opid=null,$year=null) {
    	if($user_rank_id==1)
    	{
  $this->db->select('b.attachment att1,b.attachment2 att2,bo.remark bid_adive2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id ",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');

		$this->db->where('YEAR(bo.date_submit)', $year);
		$this->db->where('bo.id', $opid);
        $this->db->where('b.bid_status', 2);
		return $this->db->get()->result();
		}
		elseif($user_rank_id==3||$user_rank_id==5||$user_rank_id==6)
		{
		if($user_rank_id==3)
		{
          $team_lead_id=$user_id;
        }
		else
		{
          $team_lead_id=$this->get_team($user_id);
        }
        $this->db->select('b.attachment att1,b.attachment2 att2,bo.remark bid_adive2,b.peer_reviewer,b.internal_deadline,b.bid_advice,fn.name fnction,sec.name sector,advsd.name ad_source_detail,advs.name ad_source,co.name country,b.attachment2 fatt,b.attachment tatt,b.bid_status,b.bo_id,bo.attachment attachment,cl.name as client,cl.address as address,cl.mobile as mobile,cl.email as email,bo.id,b.id as b_id,bo.name,nt.name as type,b.assigned_by,u1.first_name as tl_fn,u1.last_name as tl_ln,b.team_lead,b.internal_deadline,bo.date_submit,b.date_assigned,b.bid_advice,b.remark,u2.first_name as pr_fn,u2.last_name pr_ln,m1.name as submit_mode,s.name as state',FALSE);
		$this->db->from('bidding b');
		$this->db->join('business_opportunity bo',"bo.id=b.bo_id and bo.team_lead='$team_lead_id'",'LEFT');
		$this->db->join('modes m1','m1.mode_id=bo.submit_mode','left');
		$this->db->join('clients cl','cl.client_id=bo.client_id','left');
		$this->db->join('states s','s.state_id=bo.state','left');
		$this->db->join('countries co','co.country_id=bo.country','left');
		$this->db->join('notices nt','nt.notice_id=bo.notice_type','left');
		$this->db->join('users u1','u1.user_id=b.team_lead','left');
		$this->db->join('users u2','u2.user_id=b.peer_reviewer','left');
		$this->db->join('adv_source advs','advs.id=bo.ad_source','left');
		$this->db->join('adv_source_detail advsd','advsd.id=bo.ad_source_detail','left');
		$this->db->join('sectors sec','sec.sector_id=bo.sector','left');
		$this->db->join('functions fn','fn.function_id=bo.function','left');
		$this->db->where('bo.status', 1);
		$this->db->where('YEAR(bo.date_submit)', $year);
		$this->db->where('bo.id', $opid);
		$this->db->where('bo.eligible', 1);
		$this->db->where('b.status=1', NULL,FALSE);
		return $this->db->get()->result();
        }
	}
	
	
}
