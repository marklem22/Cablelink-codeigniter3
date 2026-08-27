<?php 
class Subscribe_model extends CI_model{
	
	private $last_apply_error = '';

	function apply($data)
	{
		$this->last_apply_error = '';
		$manual_id_lock = FALSE;
		$manual_id = NULL;

		// Some legacy Cablelink SQL exports do not preserve AUTO_INCREMENT on
		// application_2.ID. Prefer the normal AUTO_INCREMENT path, but safely fall
		// back to an application-level MySQL advisory lock + MAX(ID)+1 so local
		// imports can still accept applications before the schema repair is run.
		$id_column = $this->db->query("SHOW COLUMNS FROM `application_2` LIKE 'ID'")->row_array();
		$has_auto_increment = !empty($id_column['Extra']) && stripos($id_column['Extra'], 'auto_increment') !== FALSE;

		if (!$has_auto_increment) {
			$lock_row = $this->db->query("SELECT GET_LOCK('cablelink_application_2_insert', 5) AS acquired")->row_array();
			if (empty($lock_row) || (int)$lock_row['acquired'] !== 1) {
				$this->last_apply_error = 'Could not acquire the application insert lock.';
				log_message('error', 'Apply Now insert failed: ' . $this->last_apply_error);
				return FALSE;
			}
			$manual_id_lock = TRUE;

			$max_row = $this->db->select_max('ID', 'max_id')->get('application_2')->row_array();
			$manual_id = isset($max_row['max_id']) ? ((int)$max_row['max_id'] + 1) : 1;
			$data['ID'] = $manual_id;
		}

		$this->db->trans_begin();
		$inserted = $this->db->insert('application_2', $data);

		if (!$inserted) {
			$error = $this->db->error();
			$this->last_apply_error = !empty($error['message']) ? $error['message'] : 'Database insert failed.';
			$this->db->trans_rollback();
			if ($manual_id_lock) {
				$this->db->query("SELECT RELEASE_LOCK('cablelink_application_2_insert')");
			}
			log_message('error', 'Apply Now insert failed: ' . $this->last_apply_error);
			return FALSE;
		}

		$application_id = $has_auto_increment ? (int)$this->db->insert_id() : (int)$manual_id;
		if ($application_id <= 0) {
			$this->last_apply_error = 'The application row was inserted but no valid ID was returned.';
			$this->db->trans_rollback();
			if ($manual_id_lock) {
				$this->db->query("SELECT RELEASE_LOCK('cablelink_application_2_insert')");
			}
			log_message('error', 'Apply Now insert failed: ' . $this->last_apply_error);
			return FALSE;
		}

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

		$updated = $this->db
			->where('ID', $application_id)
			->update('application_2', array('application_ref_no' => $application_ref_no));

		if (!$updated || $this->db->trans_status() === FALSE) {
			$error = $this->db->error();
			$this->last_apply_error = !empty($error['message']) ? $error['message'] : 'Could not save the application reference number.';
			$this->db->trans_rollback();
			if ($manual_id_lock) {
				$this->db->query("SELECT RELEASE_LOCK('cablelink_application_2_insert')");
			}
			log_message('error', 'Apply Now reference update failed: ' . $this->last_apply_error);
			return FALSE;
		}

		$this->db->trans_commit();
		if ($manual_id_lock) {
			$this->db->query("SELECT RELEASE_LOCK('cablelink_application_2_insert')");
		}

		return array(
			'id' => $application_id,
			'application_ref_no' => $application_ref_no
		);
	}

	function get_last_apply_error()
	{
		return $this->last_apply_error;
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
