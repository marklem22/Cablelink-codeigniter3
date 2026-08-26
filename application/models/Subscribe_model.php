<?php 
class Subscribe_model extends CI_model{
	
	function apply($data)
	{
		$this->db->trans_start();

		$this->db->insert('application_2', $data);
		$application_id = (int) $this->db->insert_id();

		if ($application_id <= 0) {
			$this->db->trans_complete();
			return FALSE;
		}

		// Use the database row timestamp and the existing incremental ID.
		// Example: ID 164 submitted on 2026-08-24 => WEB-20260824-00164.
		$row = $this->db
			->select('date_updated')
			->from('application_2')
			->where('ID', $application_id)
			->limit(1)
			->get()
			->row_array();

		$reference_date = !empty($row['date_updated'])
			? date('Ymd', strtotime($row['date_updated']))
			: date('Ymd');

		$application_ref_no = 'WEB-' . $reference_date . '-' . str_pad($application_id, 5, '0', STR_PAD_LEFT);

		$this->db
			->where('ID', $application_id)
			->update('application_2', array(
				'application_ref_no' => $application_ref_no
			));

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			return FALSE;
		}

		return array(
			'id' => $application_id,
			'application_ref_no' => $application_ref_no
		);
	}
	
	function update_application_files($id, $valid_id_file, $proof_of_billing_file)
	{
		if (!$this->db->field_exists('valid_id_file', 'application_2') || !$this->db->field_exists('proof_of_billing_file', 'application_2')) {
			return FALSE;
		}
		return $this->db->where('ID', (int)$id)->update('application_2', array(
			'valid_id_file' => (string)$valid_id_file,
			'proof_of_billing_file' => (string)$proof_of_billing_file,
		));
	}

	function delete_application($id)
	{
		return $this->db->where('ID', (int)$id)->delete('application_2');
	}

	function get_single_package($id)
	{
		$this->db->select()->from('packages')->where('ID',$id)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}
	
	function get_channel_category()
	{
		$this->db->order_by('ID','asc');
		$this->db->select()->from('channelcategory')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_addon_channels($channel_type)
	{
		$this->db->where('channel_type',$channel_type);
		$this->db->select()->from('channels')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
}
