<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Manage_Model extends CI_Model {

	// Manage Roles

	public function getRoles()
	{
		$query = $this->db->get('roles');
		return $query->result();
	}
	public function addRole($data)
	{
		$query = $this->db->insert('roles',$data);
		return $this->db->insert_id();
	}
	public function addPermission($id,$data)
	{
		$this->db->where('id',$id);
		$data = array(
			'permissions' => serialize($data)
		);
		$query = $this->db->update('users',$data);
		return $query;
	}
	public function getPermissions($userid)
	{
		$this->db->select('permissions');
		$this->db->where('id',$userid);
		$query = $this->db->get('users');
		if($query->row()->permissions) {
			return unserialize($query->row()->permissions);
		} else {
			return array();
		}

	}
	public function deleteRole($id)
	{
		$this->db->where('id', $id);
		$query = $this->db->delete('roles');
		return TRUE;
	}
	public function editRole($data)
	{
		$this->db->where('id', $data['id']);
		$data = array('name'=>$data['val']);
		$query = $this->db->update('roles',$data);
		return TRUE;
	}

	// Manage Employees

	public function getEmployeesByRole($role_id=0)
	{
		$query;
		$this->db->where('users.active', 1);
		if($role_id) {
			$this->db->where('role',$role_id);
		}
		$query = $this->db->get('users');
		return $query->result();
	}
	public function getEmployees($filter_data = array())
	{
		$this->db->select('users.*, CONCAT_WS(\' \',users.first_name,users.last_name) as name, roles.name as role, offices.name as office,CONCAT_WS(\' \',users2.first_name,users2.last_name) as team_lead',FALSE);
		$this->db->from('users');
		$this->db->join('roles', 'roles.id = users.role','left');
		$this->db->join('offices', 'offices.id = users.office','left');
		$this->db->join('users users2', 'users2.id = users.team_lead','left');
		$this->db->where('users.role >=', 1);
		$this->db->where('users.active', 1);
		if(!empty($filter_data)) {
			if($filter_data['name']) {
				$this->db->like('users.first_name', $filter_data['name']);
			}
			if($filter_data['office']) {
				$this->db->where('users.office', $filter_data['office']);
			}
			if($filter_data['role']) {
				$this->db->where('users.role', $filter_data['role']);
			}
			$this->db->order_by('users.'.$filter_data['order'],$filter_data['sort']);
			if($filter_data['limit'] && $filter_data['start']) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}

		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getReviewers($filter_data = array())
	{
		$this->db->select('id,name');
		$this->db->where('status',1);
		$query = $this->db->get('project_reviewer');
		return $query->result();
	}
	public function addReviewers($post = array())
	{
		$data = array('name'=>$post['name']);
		$this->db->insert('project_reviewer',$data);
		return $this->db->insert_id();
	}
	public function getEmployee($user_id=0)
	{
		if($user_id) {
			$this->db->select('users.*');
			$this->db->from('users');
			$this->db->join('roles','roles.id=users.role','left');
			$this->db->where('users.id',$user_id);
			$this->db->where('users.active', 1);
			$query = $this->db->get();
			return $query->row_array();
		}
	}
	public function getTotalEmployees($filter_data = array())
	{
		//$this->db->select('count(*) as cnt');
		$this->db->from('users');
		$this->db->where('role >',0);
		$this->db->where('users.active', 1);
		if(!empty($filter_data)) {
			if($filter_data['name']) {
				$this->db->like('first_name', $filter_data['name']);
			}
			if($filter_data['office']) {
				$this->db->where('office', $filter_data['office']);
			}
			if($filter_data['role']) {
				$this->db->where('role', $filter_data['role']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addEmployee($data=array())
	{
		$id = 0;
		if($data) {
			$user_data = array(
				'first_name' => $data['first_name'],
				'last_name' => $data['last_name'],
				'phone' => $data['phone'],
				'desg' => $data['desg'],
				'role' => $data['role'],
				'team_lead' => $data['team_lead'],
				'office' => $data['office'],
				'email' => $data['email'],
				'username' => $data['username'],
				'password' => $data['password'],
				'created_on' => time(),
				'active' => 1
			);
			$this->db->insert('users',$user_data);
			$id = $this->db->insert_id();

			// Add user to group
			if($data['role']==1) {
				$group_data = array(
					'user_id' => $id,
					'group_id' => 1
				);
			} else {
				$group_data = array(
					'user_id' => $id,
					'group_id' => 2
				);
			}
			$this->db->insert('users_groups',$group_data);
		}
		return $id;
	}
	public function editEmployee($data=array(),$id)
	{
		if($data && $id) {
			$user_data = array(
				'first_name' => $data['first_name'],
				'last_name' => $data['last_name'],
				'phone' => $data['phone'],
				'desg' => $data['desg'],
				'role' => $data['role'],
				'team_lead' => $data['team_lead'],
				'office' => $data['office'],
				'email' => $data['email'],
			);
			if(isset($data['password']) && $data['password']) {
				$user_data['password'] = $data['password'];
			}
			$this->db->where('id',$id);
			$this->db->update('users',$user_data);

			if($data['role']==1) {
				$group_data = array(
					'user_id' => $id,
					'group_id' => 1
				);
			} else {
				$group_data = array(
					'user_id' => $id,
					'group_id' => 2
				);
			}
			$this->db->reset_query();

			$this->db->where('user_id',$id);
			$this->db->update('users_groups',$group_data);
		}
		return $id;
	}
	public function deleteEmployee($id)
	{
		/*$this->db->where('id',$id);
		return $this->db->delete('users');*/
		$data = array('active' => 0);
		$this->db->where('id',$id);
		return $this->db->update('users',$data);
	}
	public function email_exist($email,$id=0)
	{
		if($id) {
			$this->db->where('email', $email);
			$this->db->where('id !=', $id);
			$this->db->where('email', $email);
			return $this->db->count_all_results('users');
		}

		$this->db->where('email', $email);
		$this->db->where('active', 1);
		return $this->db->count_all_results('users');
	}
	public function username_exist($username)
	{
		$this->db->where('username', $username);
		$this->db->where('active', 1);
		return $this->db->count_all_results('users') ;
	}
	// Manage Offices

	public function getOffices()
	{
		$query = $this->db->get('offices');
		return $query->result();
	}
	public function addOffice($data)
	{
		$query = $this->db->insert('offices',$data);
		return $this->db->insert_id();
	}
	public function deleteOffice($id)
	{
		$this->db->where('id', $id);
		$query = $this->db->delete('offices');
		return TRUE;
	}
	public function editOffice($data)
	{
		$this->db->where('id', $data['id']);
		$data = array('name'=>$data['val']);
		$query = $this->db->update('offices',$data);
		return TRUE;
	}

	// Manage Countries	// Manage Countries	// Manage Countries	// Manage Countries	// Manage Countries

	public function getCountries($filter_data = array())
	{
		$this->db->from('countries');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
				$this->db->or_like('sortname', $filter_data['term']);
			}
			$this->db->order_by($filter_data['order'],$filter_data['sort']);
			$this->db->limit($filter_data['limit'], $filter_data['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getCountry($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('countries');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalCountries($filter_data = array())
	{
		$this->db->from('countries');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
				$this->db->or_like('sortname', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addCountry($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name'],
				'sortname' => $data['sortname']
			);
			$this->db->insert('countries',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editCountry($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name'],
				'sortname' => $data['sortname']
			);
			$this->db->where('id',$id);
			$this->db->update('countries',$tdata);
			$rows = $this->db->affected_rows();
		}
		return $rows;
	}
	public function deleteCountry($id)
	{
		$this->db->where('id',$id);

		$this->db->delete('countries');

		return $this->db->affected_rows();
	}
	public function countryExists($name,$id=0)
	{
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->from('countries');
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage States	// Manage States	// Manage States	// Manage States	// Manage States

	public function getStates($filter_data = array())
	{
		$this->db->select('states.id,states.name as state,countries.name as country');
		$this->db->from('states');
		$this->db->join('countries','states.country_id=countries.id','left');
		if(!empty($filter_data)) {
			if(isset($filter_data['country_id'])) {
				$this->db->where('countries.id', $filter_data['country_id']);
			}
			if(isset($filter_data['term'])) {
				$this->db->like('states.name', $filter_data['term']);
				$this->db->or_like('countries.name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getState($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('states');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalStates($filter_data = array())
	{
		$this->db->from('states');
		$this->db->join('countries','states.country_id=countries.id','left');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('states.name', $filter_data['term']);
				$this->db->or_like('countries.name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addState($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name'],
				'country_id' => $data['country_id']
			);
			$this->db->insert('states',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editState($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name'],
				'country_id' => $data['country_id']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('states',$tdata);
		}
		return $rows;
	}
	public function deleteState($id)
	{
		$this->db->where('id',$id);

		$this->db->delete('states');

		return $this->db->affected_rows();
	}
	public function stateExists($name,$country_id=0,$id=0)
	{
		$this->db->from('states');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('country_id',$country_id);
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Cities	// Manage Cities	// Manage Cities	// Manage Cities	// Manage Cities

	public function getCities($filter_data = array())
	{
		$this->db->select('cities.id,cities.name as city,states.name as state');
		$this->db->from('cities');
		$this->db->join('states','states.id=cities.state_id');
		$this->db->join('countries','states.country_id=countries.id');
		if(!empty($filter_data)) {
			$this->db->where('countries.id', $filter_data['country_id']);
			if($filter_data['term']) {
				$where='(`cities`.`name` LIKE \'%'.$filter_data['term'].'%\' OR `states`.`name` LIKE \'%'.$filter_data['term'].'%\')';
				$this->db->where($where, NULL, FALSE);
			}
			$this->db->order_by($filter_data['order'],$filter_data['sort']);
			$this->db->limit($filter_data['limit'], $filter_data['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getCity($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('cities');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalCities($filter_data = array())
	{
		$this->db->from('cities');
		$this->db->join('states','states.id=cities.state_id');
		$this->db->join('countries','states.country_id=countries.id');
		if(!empty($filter_data)) {
			$this->db->where('countries.id', $filter_data['country_id']);
			if($filter_data['term']) {
				$where='(`cities`.`name` LIKE \'%'.$filter_data['term'].'%\' OR `states`.`name` LIKE \'%'.$filter_data['term'].'%\')';
				$this->db->where($where, NULL, FALSE);
			}
		}
		return $this->db->count_all_results();
	}
	public function addCity($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name'],
				'state_id' => $data['state_id']
			);
			$this->db->insert('cities',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editCity($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name'],
				'state_id' => $data['state_id']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('cities',$tdata);
		}
		return $rows;
	}
	public function deleteCity($id)
	{
		$this->db->where('id',$id);

		$this->db->delete('cities');

		return $this->db->affected_rows();
	}
	public function cityExists($name,$state_id=0,$id=0)
	{
		$this->db->from('cities');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('state_id',$state_id);
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}


	// Manage Notices	// Manage Notices	// Manage Notices	// Manage Notices	// Manage Notices

	public function getNotices($filter_data = array())
	{
		$this->db->from('notices');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('notices.name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getNotice($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('notices');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalNotices($filter_data = array())
	{
		$this->db->from('notices');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addNotice($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('notices',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editNotice($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('notices',$tdata);
		}
		return $rows;
	}
	public function deleteNotice($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('notices');
	}
	public function noticeExists($name,$id=0)
	{
		$this->db->from('notices');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Sectors	// Manage Sectors	// Manage Sectors	// Manage Sectors	// Manage Sectors

	public function getSectors($filter_data = array())
	{
		$this->db->from('sectors');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getSector($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('sectors');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalSectors($filter_data = array())
	{
		$this->db->from('sectors');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addSector($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('sectors',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editSector($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('sectors',$tdata);
		}
		return $rows;
	}
	public function deleteSector($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('sectors');
	}
	public function sectorExists($name,$id=0)
	{
		$this->db->from('sectors');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Functions	// Manage Functions	// Manage Functions	// Manage Functions	// Manage Functions

	public function getFunctions($filter_data = array())
	{
		$this->db->from('functions');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getFunction($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('functions');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalFunctions($filter_data = array())
	{
		$this->db->from('functions');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addFunction($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('functions',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editFunction($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('functions',$tdata);
		}
		return $rows;
	}
	public function deleteFunction($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('functions');
	}
	public function functionExists($name,$id=0)
	{
		$this->db->from('functions');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Mode	// Manage Mode	// Manage Mode	// Manage Mode	// Manage Mode

	public function getModes($filter_data = array())
	{
		$this->db->from('modes');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getMode($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('modes');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalModes($filter_data = array())
	{
		$this->db->from('modes');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addMode($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('modes',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editMode($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('modes',$tdata);
		}
		return $rows;
	}
	public function deleteMode($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('modes');
	}
	public function modeExists($name,$id=0)
	{
		$this->db->from('modes');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Newspaper	// Manage Newspaper	// Manage Newspaper	// Manage Newspaper	// Manage Newspaper

	public function getNewspapers($filter_data = array())
	{
		$this->db->from('adv_source_detail');
		$this->db->where('source_id',1);
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getNewspaper($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('adv_source_detail');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalNewspapers($filter_data = array())
	{
		$this->db->from('adv_source_detail');
		$this->db->where('source_id',1);
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addNewspaper($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'source_id' => 1,
				'name' => $data['name']
			);
			$id = $this->db->where('name',$data['name'])->get('adv_source_detail')->row();
			if(!$id) {
				$this->db->insert('adv_source_detail',$tdata);
				$id = $this->db->insert_id();
			} else {
				$id = $id->id;
			}
		}
		return $id;
	}
	public function editNewspaper($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('adv_source_detail',$tdata);
		}
		return $rows;
	}
	public function deleteNewspaper($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('adv_source_detail');
	}
	public function newspaperExists($name,$id=0)
	{
		$this->db->from('adv_source_detail');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Website	// Manage Website	// Manage Website	// Manage Website	// Manage Website

	public function getWebsites($filter_data = array())
	{
		$this->db->from('adv_source_detail');
		$this->db->where('source_id',2);
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getWebsite($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('adv_source_detail');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalWebsites($filter_data = array())
	{
		$this->db->from('adv_source_detail');
		$this->db->where('source_id',2);
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addWebsite($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'source_id' => 2,
				'name' => $data['name']
			);
			$this->db->insert('adv_source_detail',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editWebsite($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('adv_source_detail',$tdata);
		}
		return $rows;
	}
	public function deleteWebsite($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('adv_source_detail');
	}
	public function websiteExists($name,$id=0)
	{
		$this->db->from('adv_source_detail');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Timesheet Location	// Manage Timesheet Location	// Manage Timesheet Location
	public function getLocations($filter_data = array())
	{
		$this->db->from('timesheet_location');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getLocation($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('timesheet_location');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalLocations($filter_data = array())
	{
		$this->db->from('timesheet_location');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addLocation($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('timesheet_location',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editLocation($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('timesheet_location',$tdata);
		}
		return $rows;
	}
	public function deleteLocation($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('timesheet_location');
	}
	public function locationExists($name,$id=0)
	{
		$this->db->from('timesheet_location');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Degrees	// Manage Degrees	// Manage Degrees	// Manage Degrees	// Manage Degrees

	public function getDegrees($filter_data = array())
	{
		$this->db->from('degrees');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getDegree($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('degrees');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalDegrees($filter_data = array())
	{
		$this->db->from('degrees');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addDegree($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('degrees',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editDegree($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('degrees',$tdata);
		}
		return $rows;
	}
	public function deleteDegree($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('degrees');
	}
	public function degreeExists($name,$id=0)
	{
		$this->db->from('degrees');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}


	// Manage PG Degrees	// Manage PG Degrees	// Manage PG Degrees	// Manage PG Degrees	// Manage PG Degrees

	public function getPgDegrees($filter_data = array())
	{
		$this->db->from('pg_degrees');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getPgDegree($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('pg_degrees');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalPgDegrees($filter_data = array())
	{
		$this->db->from('pg_degrees');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addPgDegree($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('pg_degrees',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editPgDegree($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('pg_degrees',$tdata);
		}
		return $rows;
	}
	public function deletePgDegree($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('pg_degrees');
	}
	public function pgDegreeExists($name,$id=0)
	{
		$this->db->from('pg_degrees');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Subjects	// Manage Subjects	// Manage Subjects	// Manage Subjects	// Manage Subjects

	public function getSubjects($filter_data = array())
	{
		$this->db->from('subjects');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getSubject($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('subjects');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalSubjects($filter_data = array())
	{
		$this->db->from('subjects');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addSubject($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('subjects',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editSubject($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('subjects',$tdata);
		}
		return $rows;
	}
	public function deleteSubject($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('subjects');
	}
	public function subjectExists($name,$id=0)
	{
		$this->db->from('subjects');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	// Manage Organisation Type // Manage Organisation Type // Manage Organisation Type // Manage Organisation Type

	public function getOrgTypes($filter_data = array())
	{
		$this->db->from('organisation_type');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getOrgType($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('organisation_type');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalOrgTypes($filter_data = array())
	{
		$this->db->from('organisation_type');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addOrgType($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('organisation_type',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editOrgType($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('organisation_type',$tdata);
		}
		return $rows;
	}
	public function deleteOrgType($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('organisation_type');
	}
	public function orgtypeexists($name,$id=0)
	{
		$this->db->from('organisation_type');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}


	public function getTotalOpportunities($filter_data = array()) {

		$sql = 'SELECT count(*) as count';
		$sql .= ' FROM business_opportunity bo';
		$sql .= ' LEFT JOIN modes m ON (m.id=bo.submit_mode)';
		$sql .= ' LEFT JOIN notices ON (notices.id=bo.notice_type)';
		$sql .= ' LEFT JOIN states s ON (s.id=bo.state)';
		if(isset($filter_data['sector'])) {
			$sql .= ' LEFT JOIN sectors sec ON (sec.id=bo.sector)';
		}
		if(isset($filter_data['function'])) {
			$sql .= ' LEFT JOIN functions fn ON (fn.id=bo.function)';
		}

		$sql .= ' WHERE bo.status=1';
		$sql .= ' AND bo.eligible=1';

		if(!empty($filter_data)) {
			if($filter_data['id']) {
				$sql .= ' AND bo.id='.$filter_data['id'].'\'';
				//$this->db->where('bo.id', $filter_data['id']);
			}
			if($filter_data['cid']) {
				$sql .= ' AND clients.id='.$filter_data['cid'].'\'';
				//$this->db->like('clients.id', $filter_data['cid']);
			}
			if($filter_data['state']) {
				$sql .= ' AND states.id='.$filter_data['state'].'\'';
				//$this->db->where('states.id', $filter_data['state']);
			}
			if($filter_data['sector']) {
				$sql .= ' AND sectors.id='.$filter_data['sector'].'\'';
				//$this->db->where('sectors.id', $filter_data['sector']);
			}
			if($filter_data['function']) {
				$sql .= ' AND functions.id='.$filter_data['function'].'\'';
				//$this->db->where('functions.id', $filter_data['function']);
			}
			if($filter_data['notice']) {
				$sql .= ' AND notices.id='.$filter_data['notice'].'\'';
				//$this->db->where('notices.id', $filter_data['notice']);
			}
			if($filter_data['added_by_user']) {
				$sql .= ' AND u1.id='.$filter_data['added_by_user'].'\'';
				//$this->db->where('u1.id', $filter_data['added_by_user']);
			}
		}
		//$this->db->where('business_opportunity.assigned_to_user IS NULL', NULL,FALSE);
		return $this->db->query($sql)->row()->count;
	}

	public function getOpportunities($filter_data = array()) {

		$sql = 'SELECT bo.id,bo.name,bo.date_added,bo.date_submit,bo.assigned,m.name as submit_mode, CONCAT_WS(\' \',u.first_name,u.last_name) as team_lead, CONCAT_WS(\' \',u1.first_name,u1.last_name) as user,bo.remark,notices.name as type,s.name as state,br.name as bid_result,bid.bid_status';
		$sql .= ' FROM business_opportunity bo';
		$sql .= ' LEFT JOIN bidding bid ON (bid.bo_id=bo.id)';
		$sql .= ' LEFT JOIN bid_result br ON (bid.result=br.id)';
		$sql .= ' LEFT JOIN modes m ON (m.id=bo.submit_mode)';
		$sql .= ' LEFT JOIN notices ON (notices.id=bo.notice_type)';
		$sql .= ' LEFT JOIN states s ON (s.id=bo.state)';
		$sql .= ' LEFT JOIN users u ON (u.id=bo.team_lead)';
		$sql .= ' LEFT JOIN users u1 ON (u1.id=bo.added_by_user)';
		if(isset($filter_data['sector'])) {
			$sql .= ' LEFT JOIN sectors sec ON (sec.id=bo.sector)';
		}
		if(isset($filter_data['function'])) {
			$sql .= ' LEFT JOIN functions fn ON (fn.id=bo.function)';
		}

		$sql .= ' WHERE bo.status=1';
		$sql .= ' AND bo.eligible=1';
		if(!empty($filter_data)) {
			if($filter_data['id']) {
				$sql .= ' AND bo.id='.$filter_data['id'].'\'';
				//$this->db->where('bo.id', $filter_data['id']);
			}
			if($filter_data['cid']) {
				$sql .= ' AND clients.id='.$filter_data['cid'].'\'';
				//$this->db->like('clients.id', $filter_data['cid']);
			}
			if($filter_data['state']) {
				$sql .= ' AND states.id='.$filter_data['state'].'\'';
				//$this->db->where('states.id', $filter_data['state']);
			}
			if($filter_data['sector']) {
				$sql .= ' AND sectors.id='.$filter_data['sector'].'\'';
				//$this->db->where('sectors.id', $filter_data['sector']);
			}
			if($filter_data['function']) {
				$sql .= ' AND functions.id='.$filter_data['function'].'\'';
				//$this->db->where('functions.id', $filter_data['function']);
			}
			if($filter_data['notice']) {
				$sql .= ' AND notices.id='.$filter_data['notice'].'\'';
				//$this->db->where('notices.id', $filter_data['notice']);
			}
			if($filter_data['added_by_user']) {
				$sql .= ' AND u1.id='.$filter_data['added_by_user'].'\'';
				//$this->db->where('u1.id', $filter_data['added_by_user']);
			}
			$sql .= ' ORDER BY bo.'.$filter_data['order'].' '. $filter_data['sort'];
			$sql .= ' LIMIT '.$filter_data['start'].', '.$filter_data['limit'];
		}
		$query = $this->db->query($sql);
		return $query->result();
	}

	// Manage Position	// Manage Position	// Manage Position	// Manage Position	// Manage Position

	public function getPositions($filter_data = array())
	{
		$this->db->from('positions');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}
	public function getPostion($id=0)
	{
		$return = array();
		if($id) {
			$this->db->where('id', $id);
			$query = $this->db->get('positions');
			$return = $query->row();
		}
		return $return;
	}
	public function getTotalPositions($filter_data = array())
	{
		$this->db->from('positions');
		if(!empty($filter_data)) {
			if($filter_data['term']) {
				$this->db->like('name', $filter_data['term']);
			}
		}
		return $this->db->count_all_results();
	}
	public function addPosition($data=array())
	{
		$id = 0;
		if($data) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->insert('positions',$tdata);
			$id = $this->db->insert_id();
		}
		return $id;
	}
	public function editPostion($data=array(),$id)
	{
		$rows = 0;
		if($data && $id) {
			$tdata = array(
				'name' => $data['name']
			);
			$this->db->where('id',$id);
			$rows = $this->db->update('positions',$tdata);
		}
		return $rows;
	}
	public function deletePostion($id)
	{
		$this->db->where('id',$id);

		return $this->db->delete('positions');
	}
	public function positionexists($name,$id=0)
	{
		$this->db->from('positions');
		if($id) {
			$this->db->where('id !=',$id);
		}
		$this->db->where('name',$name);
		return $this->db->count_all_results();
	}

	public function getBidResults($filter_data = array())
	{
		$this->db->from('bid_result');
		if(!empty($filter_data)) {

			if(isset($filter_data['term'])) {
				$this->db->like('name', $filter_data['term']);
			}
			if(isset($filter_data['order'])) {
				$this->db->order_by($filter_data['order'],$filter_data['sort']);
			}
			if(isset($filter_data['limit'])) {
				$this->db->limit($filter_data['limit'], $filter_data['start']);
			}
		}
		$query = $this->db->get();
		return $query->result();
	}

}
