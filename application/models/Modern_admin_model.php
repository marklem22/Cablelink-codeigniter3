<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Modern_admin_model extends CI_Model
{
    public function authenticate_admin($username, $password)
    {
        // Reuse the existing adminlogin table exactly as the legacy site does.
        // Avoid non-portable `LIKE BINARY` query-builder expressions so this works
        // consistently on the MariaDB version bundled with XAMPP.
        return $this->db
            ->select('username')
            ->from('adminlogin')
            ->where('username', (string) $username)
            ->where('password', (string) $password)
            ->limit(1)
            ->get()
            ->num_rows() === 1;
    }

    public function admin_username_exists($username)
    {
        return $this->db
            ->select('username')
            ->from('adminlogin')
            ->where('username', (string) $username)
            ->limit(1)
            ->get()
            ->num_rows() === 1;
    }

    public function dashboard_counts()
    {
        return array(
            'carousel_active' => $this->db->where('display', 1)->count_all_results('carousel'),
            'promo_active' => $this->db->where('display', 1)->where('expired', 0)->count_all_results('promo'),
            'promo_archived' => $this->db->where('expired', 1)->count_all_results('promo'),
            'tvc_active' => $this->db->where('display', 1)->count_all_results('tvc'),
            'offices' => $this->db->count_all('offices'),
            'faq_active' => $this->db->where('display', 1)->count_all_results('faq'),
            'faq_answers' => $this->db->count_all('faq_answers'),
            'advisory_active' => $this->db->where('display', 1)->count_all_results('advisory'),
            'career_featured' => $this->db->where('featured', 1)->count_all_results('careers'),
            'channels' => $this->db->count_all('channels'),
            'channel_categories' => $this->db->count_all('channelcategory'),
            'packages' => $this->db->count_all('packages'),
            'applications' => $this->db->count_all('application_2'),
            'troubleshooting_active' => $this->db->where('display', 1)->count_all_results('troubleshoot'),
            'payment_partners' => $this->db->table_exists('payment_partners') ? $this->db->where('display', 1)->count_all_results('payment_partners') : 0,
            'service_areas' => $this->db->count_all('areas'),
        );
    }

    /**
     * Check an admin-managed natural key without relying on a database error.
     *
     * The field names are supplied only by the dedicated methods below (never
     * from a request), while values remain query-bound by CodeIgniter.
     */
    private function matching_admin_record_exists($table, array $values, $exclude_id = 0)
    {
        $conditions = array();
        $params = array();
        foreach ($values as $field => $value) {
            $conditions[] = 'LOWER(TRIM(`' . $field . '`)) = ?';
            $params[] = strtolower(trim((string) $value));
        }
        if ((int) $exclude_id > 0) {
            $conditions[] = '`ID` != ?';
            $params[] = (int) $exclude_id;
        }
        $sql = 'SELECT `ID` FROM `' . $table . '` WHERE ' . implode(' AND ', $conditions) . ' LIMIT 1';
        return $this->db->query($sql, $params)->num_rows() > 0;
    }

    public function carousel_name_exists($name, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('carousel', array('name' => $name), $exclude_id);
    }

    public function promo_name_exists($name, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('promo', array('name' => $name), $exclude_id);
    }

    public function tvc_path_exists($path, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('tvc', array('Path' => $path), $exclude_id);
    }

    public function office_code_exists($code, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('offices', array('code' => $code), $exclude_id);
    }

    public function career_exists($job_title, $location, $department, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('careers', array(
            'job_title' => $job_title,
            'location' => $location,
            'department' => $department,
        ), $exclude_id);
    }

    public function troubleshooting_category_exists($category, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('troubleshoot', array('Category' => $category), $exclude_id);
    }

    public function faq_topic_exists($category, $user_type, $topic, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('faq', array(
            'category' => $category,
            'user_type' => $user_type,
            'FAQ' => $topic,
        ), $exclude_id);
    }

    public function faq_answer_question_exists($topic_id, $question, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('faq_answers', array(
            'category' => $topic_id,
            'question' => $question,
        ), $exclude_id);
    }

    public function package_exists($service_type, $package_name, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('packages', array(
            'service_type' => $service_type,
            'package_name' => $package_name,
        ), $exclude_id);
    }

    public function cabletv_plan_exists($product_type, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('cabletv', array('Product_type' => $product_type), $exclude_id);
    }

    public function payment_partner_slug_exists($slug, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('payment_partners', array('slug' => $slug), $exclude_id);
    }

    public function service_area_name_exists($name, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('areas', array('name' => $name), $exclude_id);
    }

    public function carousel_all()
    {
        return $this->db->order_by('display_order', 'ASC')->order_by('ID', 'DESC')->get('carousel')->result();
    }

    public function carousel_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('carousel')->row();
    }

    public function carousel_save($id, array $data)
    {
        if ($id) {
            return $this->db->where('ID', (int) $id)->update('carousel', $data);
        }
        return $this->db->insert('carousel', $data);
    }

    public function promo_all()
    {
        return $this->db->order_by('expired', 'ASC')->order_by('display', 'DESC')->order_by('date_updated', 'DESC')->get('promo')->result();
    }

    public function promo_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('promo')->row();
    }

    public function promo_save($id, array $data)
    {
        if ($id) {
            return $this->db->where('ID', (int) $id)->update('promo', $data);
        }
        return $this->db->insert('promo', $data);
    }


    public function promo_mechanics($promo_id)
    {
        return $this->db->where('promo_id', (int) $promo_id)->order_by('ID', 'ASC')->get('promomechanics')->result();
    }

    public function promo_mechanic_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('promomechanics', $data);
        return $this->db->insert('promomechanics', $data);
    }

    public function promo_mechanic_delete($id, $promo_id)
    {
        return $this->db->where('ID', (int) $id)->where('promo_id', (int) $promo_id)->delete('promomechanics');
    }

    public function tvc_all()
    {
        return $this->db->order_by('display', 'DESC')->order_by('Date', 'DESC')->order_by('ID', 'DESC')->get('tvc')->result();
    }

    public function tvc_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('tvc')->row();
    }

    public function tvc_save($id, array $data)
    {
        if ($id) {
            return $this->db->where('ID', (int) $id)->update('tvc', $data);
        }
        return $this->db->insert('tvc', $data);
    }


    public function offices_all()
    {
        return $this->db->order_by('ID', 'ASC')->get('offices')->result();
    }

    public function office_find($id)
    {
        $office = $this->db->where('ID', (int) $id)->get('offices')->row();
        if (!$office) return null;

        $has_coordinates = $this->db->field_exists('latitude', 'offices')
            && $this->db->field_exists('longitude', 'offices');
        if ($has_coordinates && $office->latitude !== null && $office->longitude !== null) {
            $office->latitude = (float) $office->latitude;
            $office->longitude = (float) $office->longitude;
            return $office;
        }

        $coordinates = $this->extract_office_map_coordinates(
            (string) $office->google_map . ' ' .
            (string) $office->view_map . ' ' .
            (string) $office->view_directions . ' ' .
            (string) $office->view_street
        );
        $office->latitude = $coordinates ? $coordinates[0] : null;
        $office->longitude = $coordinates ? $coordinates[1] : null;
        return $office;
    }

    public function office_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('offices', $data);
        return $this->db->insert('offices', $data);
    }

    private function extract_office_map_coordinates($text)
    {
        $text = html_entity_decode((string) $text, ENT_QUOTES, 'UTF-8');
        $patterns = array(
            '/@(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|query)=(-?\d{1,2}\.\d+)%?2?C(?:%20)?(-?\d{1,3}\.\d+)/i',
            '/!2d(-?\d{1,3}\.\d+)!3d(-?\d{1,2}\.\d+)/',
        );
        foreach ($patterns as $index => $pattern) {
            if (!preg_match($pattern, $text, $matches)) continue;
            if ($index === 2) return array((float) $matches[2], (float) $matches[1]);
            return array((float) $matches[1], (float) $matches[2]);
        }
        return null;
    }

    public function careers_all()
    {
        return $this->db->order_by('featured', 'DESC')->order_by('job_title', 'ASC')->get('careers')->result();
    }

    public function career_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('careers')->row();
    }

    public function career_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('careers', $data);
        return $this->db->insert('careers', $data);
    }

    public function career_descriptions($career_id)
    {
        return $this->db->where('career_id', (int) $career_id)->order_by('ID', 'ASC')->get('jobdescription')->result();
    }


    /**
     * Save a vacancy and its job-description children as one transaction.
     * Existing public/frontend queries continue to use the original careers and
     * jobdescription tables; only the admin editing workflow is consolidated.
     */
    public function career_save_full($id, array $data, array $descriptions)
    {
        $this->db->trans_begin();
        $career_id = (int) $id;

        if ($career_id) {
            $ok = $this->db->where('ID', $career_id)->update('careers', $data);
        } else {
            $ok = $this->db->insert('careers', $data);
            $career_id = $ok ? (int) $this->db->insert_id() : 0;
        }

        if (!$ok || !$career_id) {
            $this->db->trans_rollback();
            return 0;
        }

        if (!$this->db->where('career_id', $career_id)->delete('jobdescription')) {
            $this->db->trans_rollback();
            return 0;
        }

        foreach ($descriptions as $detail) {
            $detail = trim((string) $detail);
            if ($detail === '') continue;
            if (!$this->db->insert('jobdescription', array('career_id' => $career_id, 'detail' => $detail))) {
                $this->db->trans_rollback();
                return 0;
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return 0;
        }

        $this->db->trans_commit();
        return $career_id;
    }

    public function career_description_save(array $data)
    {
        return $this->db->insert('jobdescription', $data);
    }

    public function career_description_delete($id, $career_id)
    {
        return $this->db->where('ID', (int) $id)->where('career_id', (int) $career_id)->delete('jobdescription');
    }

    public function troubleshooting_all()
    {
        return $this->db->order_by('Category', 'ASC')->order_by('ID', 'ASC')->get('troubleshoot')->result();
    }

    public function troubleshooting_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('troubleshoot')->row();
    }

    public function troubleshooting_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('troubleshoot', $data);
        return $this->db->insert('troubleshoot', $data);
    }

    public function applications_all($limit = 500)
    {
        return $this->db->order_by('ID', 'DESC')->limit((int) $limit)->get('application_2')->result();
    }

    public function application_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('application_2')->row();
    }

    public function application_status_save($id, $status)
    {
        return $this->db->where('ID', (int) $id)->update('application_2', array('status' => $status));
    }

    public function packages_all()
    {
        return $this->db->order_by('service_type', 'ASC')->order_by('ID', 'ASC')->get('packages')->result();
    }

    public function cabletv_all()
    {
        return $this->db->order_by('Product_type', 'ASC')->order_by('ID', 'DESC')->get('cabletv')->result();
    }

    public function faq_topics_all()
    {
        $sql = "SELECT f.*, (SELECT COUNT(*) FROM faq_answers a WHERE a.category = f.ID) AS answer_count
                FROM faq f
                ORDER BY f.user_type ASC, f.category ASC, f.ID ASC";
        return $this->db->query($sql)->result();
    }

    public function faq_topic_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('faq')->row();
    }

    public function faq_topic_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('faq', $data);
        return $this->db->insert('faq', $data);
    }

    public function faq_answers($topic_id)
    {
        return $this->db->where('category', (int) $topic_id)->order_by('ID', 'ASC')->get('faq_answers')->result();
    }

    public function faq_answer_find($id, $topic_id = null)
    {
        $this->db->where('ID', (int) $id);
        if ($topic_id !== null) $this->db->where('category', (int) $topic_id);
        return $this->db->get('faq_answers')->row();
    }

    public function faq_answer_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('faq_answers', $data);
        return $this->db->insert('faq_answers', $data);
    }

    public function faq_answer_delete($id, $topic_id)
    {
        return $this->db->where('ID', (int) $id)->where('category', (int) $topic_id)->delete('faq_answers');
    }

    public function advisories_all()
    {
        $sql = "SELECT a.*, (SELECT COUNT(*) FROM advisory_text t WHERE t.advisory_id = a.ID) AS detail_count
                FROM advisory a
                ORDER BY a.ID DESC";
        return $this->db->query($sql)->result();
    }

    public function advisory_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('advisory')->row();
    }

    public function advisory_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('advisory', $data);
        return $this->db->insert('advisory', $data);
    }

    public function advisory_details($advisory_id)
    {
        return $this->db->where('advisory_id', (int) $advisory_id)->order_by('ID', 'ASC')->get('advisory_text')->result();
    }

    public function advisory_details_replace($advisory_id, $detail)
    {
        $this->db->where('advisory_id', (int) $advisory_id)->delete('advisory_text');
        return $this->db->insert('advisory_text', array(
            'advisory_id' => (int) $advisory_id,
            'detail' => $detail,
        ));
    }

    public function advisory_detail_find($id, $advisory_id = null)
    {
        $this->db->where('ID', (int) $id);
        if ($advisory_id !== null) $this->db->where('advisory_id', (int) $advisory_id);
        return $this->db->get('advisory_text')->row();
    }

    public function advisory_detail_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('advisory_text', $data);
        return $this->db->insert('advisory_text', $data);
    }

    public function advisory_detail_delete($id, $advisory_id)
    {
        return $this->db->where('ID', (int) $id)->where('advisory_id', (int) $advisory_id)->delete('advisory_text');
    }

    public function channel_categories_all($search = '', $product_type = null)
    {
        $this->db->select('c.*, (SELECT COUNT(*) FROM channels ch WHERE ch.category = c.ID) AS channel_count', FALSE);
        $this->db->from('channelcategory c');
        if (trim((string) $search) !== '') $this->db->like('c.name', trim((string) $search));
        if ($product_type !== null) $this->db->where('c.Product_type', (int) $product_type);
        return $this->db->order_by('c.Product_type', 'ASC')->order_by('c.Column_no', 'ASC')->order_by('c.ID', 'ASC')->get()->result();
    }
    public function channel_category_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('channelcategory')->row();
    }

    public function channel_category_exists_for_product_type($name, $product_type, $exclude_id = 0)
    {
        $sql = 'SELECT ID FROM channelcategory WHERE Product_type = ? AND UPPER(TRIM(name)) = ?';
        $params = array((int) $product_type, strtoupper(trim((string) $name)));
        if ((int) $exclude_id > 0) {
            $sql .= ' AND ID != ?';
            $params[] = (int) $exclude_id;
        }
        return $this->db->query($sql, $params)->num_rows() > 0;
    }

    public function channel_category_save($id, array $data)
    {
        if ($id) {
            return $this->db->where('ID', (int) $id)->update('channelcategory', $data) ? (int) $id : 0;
        }
        return $this->db->insert('channelcategory', $data) ? (int) $this->db->insert_id() : 0;
    }

    public function channel_category_next_column($product_type)
    {
        $row = $this->db->select_max('Column_no')->where('Product_type', (int) $product_type)->get('channelcategory')->row();
        return max(1, (int) (isset($row->Column_no) ? $row->Column_no : 0) + 1);
    }

    public function channel_category_delete($id)
    {
        return $this->db->where('ID', (int) $id)->delete('channelcategory');
    }

    public function channel_count_for_category($id)
    {
        return $this->db->where('category', (int) $id)->count_all_results('channels');
    }

    public function channels_all($category_id = null)
    {
        $this->db->select('channels.*, channelcategory.name AS category_name, channelcategory.Product_type, channelcategory.Column_no');
        $this->db->from('channels');
        $this->db->join('channelcategory', 'channelcategory.ID = channels.category', 'left');
        if ($category_id !== null) $this->db->where('channels.category', (int) $category_id);
        return $this->db->order_by('channels.channel_no', 'ASC')->order_by('channels.ID', 'ASC')->get()->result();
    }

    public function channels_count($category_id = null, $search = '', $channel_type = '', $plan_product_type = null)
    {
        $this->db->from('channels');
        if ($plan_product_type !== null) $this->db->join('channelcategory', 'channelcategory.ID = channels.category', 'inner')->where('channelcategory.Product_type', (int) $plan_product_type);
        if ($category_id !== null) $this->db->where('channels.category', (int) $category_id);
        if (trim((string) $search) !== '') $this->db->like('channels.name', trim((string) $search));
        if ($channel_type !== '') $this->db->where('channels.channel_type', $channel_type);
        return $this->db->count_all_results();
    }

    public function channels_paginated($limit, $offset = 0, $category_id = null, $search = '', $channel_type = '', $plan_product_type = null)
    {
        $this->db->select('channels.*, channelcategory.name AS category_name, channelcategory.Product_type, channelcategory.Column_no');
        $this->db->from('channels');
        $this->db->join('channelcategory', 'channelcategory.ID = channels.category', 'left');
        if ($category_id !== null) $this->db->where('channels.category', (int) $category_id);
        if (trim((string) $search) !== '') $this->db->like('channels.name', trim((string) $search));
        if ($channel_type !== '') $this->db->where('channels.channel_type', $channel_type);
        if ($plan_product_type !== null) $this->db->where('channelcategory.Product_type', (int) $plan_product_type);
        return $this->db->order_by('channels.channel_no', 'ASC')->order_by('channels.ID', 'ASC')->limit((int) $limit, max(0, (int) $offset))->get()->result();
    }

    public function channel_number_exists_for_product_type($channel_no, $product_type, $exclude_id = 0)
    {
        $this->db->from('channels ch');
        $this->db->join('channelcategory c', 'c.ID = ch.category', 'inner');
        $this->db->where('ch.channel_no', (int) $channel_no);
        $this->db->where('c.Product_type', (int) $product_type);
        if ((int) $exclude_id > 0) $this->db->where('ch.ID !=', (int) $exclude_id);
        return $this->db->count_all_results() > 0;
    }

    public function channel_number_reservations()
    {
        return $this->db
            ->select('ch.ID, ch.channel_no, c.Product_type')
            ->from('channels ch')
            ->join('channelcategory c', 'c.ID = ch.category', 'inner')
            ->order_by('c.Product_type', 'ASC')
            ->order_by('ch.channel_no', 'ASC')
            ->get()
            ->result();
    }

    public function channel_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('channels')->row();
    }

    public function channel_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('channels', $data);
        return $this->db->insert('channels', $data);
    }

    public function channel_delete($id)
    {
        return $this->db->where('ID', (int) $id)->delete('channels');
    }

    public function package_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('packages')->row();
    }

    public function package_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('packages', $data);
        return $this->db->insert('packages', $data);
    }

    public function plan_package_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('plan_packages')->row();
    }

    public function plan_package_tiers($package_id)
    {
        return $this->db->where('plan_package_id', (int) $package_id)->order_by('display_order', 'ASC')->order_by('speed_mbps', 'ASC')->get('plan_package_tiers')->result();
    }

    public function plan_package_key_exists($key, $exclude_id = 0)
    {
        return $this->matching_admin_record_exists('plan_packages', array('package_key' => $key), $exclude_id);
    }

    public function plan_package_save($id, array $data)
    {
        if ($id) {
            $this->db->where('ID', (int) $id)->update('plan_packages', $data);
            return (int) $id;
        }
        if (!$this->db->insert('plan_packages', $data)) return 0;
        return (int) $this->db->insert_id();
    }

    public function plan_package_save_tiers($package_id, array $tiers)
    {
        $this->db->trans_start();
        $existing_rows = $this->db->select('speed_mbps, legacy_package_id')->where('plan_package_id', (int) $package_id)->get('plan_package_tiers')->result();
        $legacy_by_speed = array();
        foreach ($existing_rows as $existing) $legacy_by_speed[(int) $existing->speed_mbps] = $existing->legacy_package_id === null ? null : (int) $existing->legacy_package_id;
        $this->db->where('plan_package_id', (int) $package_id)->delete('plan_package_tiers');
        foreach ($tiers as $tier) {
            $tier['plan_package_id'] = (int) $package_id;
            if (isset($legacy_by_speed[(int) $tier['speed_mbps']])) $tier['legacy_package_id'] = $legacy_by_speed[(int) $tier['speed_mbps']];
            $this->db->insert('plan_package_tiers', $tier);
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function cabletv_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('cabletv')->row();
    }

    public function cabletv_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('cabletv', $data);
        return $this->db->insert('cabletv', $data);
    }

    public function payment_partners_all()
    {
        if (!$this->db->table_exists('payment_partners')) return array();
        return $this->db->order_by('display_order', 'ASC')->order_by('name', 'ASC')->get('payment_partners')->result();
    }

    public function payment_partner_find($id)
    {
        if (!$this->db->table_exists('payment_partners')) return null;
        return $this->db->where('ID', (int) $id)->get('payment_partners')->row();
    }

    public function payment_partner_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('payment_partners', $data);
        return $this->db->insert('payment_partners', $data);
    }

    public function payment_partner_instruction_sections($partner_id)
    {
        if (!$partner_id || !$this->db->table_exists('payment_partner_instructions')) return array();
        $rows = $this->db
            ->where('payment_partner_id', (int)$partner_id)
            ->order_by('display_order', 'ASC')
            ->get('payment_partner_instructions')
            ->result();
        if (!$rows) return array();

        $sections = array();
        foreach ($rows as $row) {
            $type = (string)$row->instruction_type;
            if ($type === '') continue;
            $content = payment_instruction_sanitize_html($row->content);
            if (!payment_instruction_has_content($content)) continue;
            $sections[$type] = array(
                'type' => $type,
                'title' => isset($row->title) && trim((string) $row->title) !== '' ? trim((string) $row->title) : $type,
                'enabled' => (int)$row->enabled,
                'content' => $content,
            );
        }
        return $sections;
    }

    public function payment_partner_save_with_sections($id, array $data, array $sections)
    {
        $this->db->trans_begin();
        if ($id) {
            $this->db->where('ID', (int)$id)->update('payment_partners', $data);
            $partner_id = (int)$id;
        } else {
            $this->db->insert('payment_partners', $data);
            $partner_id = (int)$this->db->insert_id();
        }

        if ($partner_id && $this->db->table_exists('payment_partner_instructions')) {
            $has_title = $this->db->field_exists('title', 'payment_partner_instructions');
            $this->db->where('payment_partner_id', $partner_id)->delete('payment_partner_instructions');
            foreach ($sections as $type => $section) {
                $row_data = array(
                    'payment_partner_id' => $partner_id,
                    'instruction_type' => $type,
                    'content' => isset($section['content']) ? (string)$section['content'] : '',
                    'enabled' => 1,
                    'display_order' => isset($section['display_order']) ? (int)$section['display_order'] : 0,
                );
                if ($has_title) {
                    $row_data['title'] = isset($section['title']) ? trim((string) $section['title']) : '';
                }
                $this->db->insert('payment_partner_instructions', $row_data);
            }
        }

        if ($this->db->trans_status() === FALSE || !$partner_id) {
            $this->db->trans_rollback();
            return FALSE;
        }
        $this->db->trans_commit();
        return $partner_id;
    }

    public function payment_partner_next_display_order()
    {
        if (!$this->db->table_exists('payment_partners') || !$this->db->field_exists('display_order', 'payment_partners')) return 0;
        $row = $this->db->select_max('display_order', 'max_order')->get('payment_partners')->row();
        return $row ? ((int) $row->max_order + 1) : 0;
    }

    public function payment_partner_reorder(array $ids)
    {
        if (!$this->db->table_exists('payment_partners') || !$this->db->field_exists('display_order', 'payment_partners')) return FALSE;
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (!$ids) return FALSE;

        $existing_ids = $this->db->select('ID')->get('payment_partners')->result();
        if (count($existing_ids) !== count($ids)) return FALSE;
        foreach ($existing_ids as $existing) {
            if (!in_array((int) $existing->ID, $ids, true)) return FALSE;
        }

        $this->db->trans_begin();
        foreach ($ids as $position => $id) {
            $this->db->where('ID', $id)->update('payment_partners', array('display_order' => $position + 1));
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }
        $this->db->trans_commit();
        return TRUE;
    }

    public function payment_partner_delete($id)
    {
        $this->db->trans_begin();
        if ($this->db->table_exists('payment_partner_instructions')) {
            $this->db->where('payment_partner_id', (int)$id)->delete('payment_partner_instructions');
        }
        $this->db->where('ID', (int)$id)->delete('payment_partners');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }
        $this->db->trans_commit();
        return TRUE;
    }

    public function service_areas_all()
    {
        $this->db->select('areas.*');
        $this->db->from('areas');
        if ($this->db->field_exists('display_order', 'areas')) $this->db->order_by('display_order', 'ASC');
        return $this->db->order_by('name', 'ASC')->get()->result();
    }

    public function service_area_find($id)
    {
        return $this->db->where('ID', (int) $id)->get('areas')->row();
    }

    public function service_area_save($id, array $data)
    {
        if ($id) return $this->db->where('ID', (int) $id)->update('areas', $data);
        return $this->db->insert('areas', $data);
    }

    public function carousel_count($search = '', $status = '', $published_date = '')
    {
        $this->apply_search($search, array('name', 'title'));
        $this->apply_display_filter($status);
        $this->apply_carousel_published_date($published_date);
        return $this->db->count_all_results('carousel');
    }

    public function carousel_paginated($limit, $offset, $search = '', $status = '', $published_date = '')
    {
        $this->apply_search($search, array('name', 'title'));
        $this->apply_display_filter($status);
        $this->apply_carousel_published_date($published_date);
        return $this->db->order_by('display_order', 'ASC')->order_by('ID', 'DESC')->limit((int) $limit, (int) $offset)->get('carousel')->result();
    }

    private function apply_carousel_published_date($published_date)
    {
        if ($published_date === '' || !$this->db->field_exists('date_updated', 'carousel')) return;
        // Carousel has no separate publish timestamp; date_updated is the current
        // publication/update date recorded for each slide.
        $this->db->where('DATE(`date_updated`) = ' . $this->db->escape((string) $published_date), NULL, FALSE);
    }

    public function promo_count($search = '', $status = '')
    {
        $this->apply_search($search, array('name', 'title', 'detail'));
        $this->apply_promo_status($status);
        return $this->db->count_all_results('promo');
    }

    public function promo_paginated($limit, $offset, $search = '', $status = '')
    {
        $this->apply_search($search, array('name', 'title', 'detail'));
        $this->apply_promo_status($status);
        return $this->db->order_by('expired', 'ASC')->order_by('display', 'DESC')->order_by('date_updated', 'DESC')->limit((int) $limit, (int) $offset)->get('promo')->result();
    }

    public function tvc_count($search = '', $status = '')
    {
        $this->apply_search($search, array('Path'));
        $this->apply_display_filter($status);
        return $this->db->count_all_results('tvc');
    }

    public function tvc_paginated($limit, $offset, $search = '', $status = '')
    {
        $this->apply_search($search, array('Path'));
        $this->apply_display_filter($status);
        return $this->db->order_by('display', 'DESC')->order_by('Date', 'DESC')->order_by('ID', 'DESC')->limit((int) $limit, (int) $offset)->get('tvc')->result();
    }

    public function offices_count($search = '')
    {
        $this->apply_search($search, array('name', 'code', 'address', 'Phone'));
        return $this->db->count_all_results('offices');
    }

    public function offices_paginated($limit, $offset, $search = '')
    {
        $this->apply_search($search, array('name', 'code', 'address', 'Phone'));
        return $this->db->order_by('ID', 'ASC')->limit((int) $limit, (int) $offset)->get('offices')->result();
    }

    public function careers_count($search = '', $status = '')
    {
        $this->apply_search($search, array('job_title', 'location', 'department'));
        if ($status === 'featured') $this->db->where('featured', 1);
        if ($status === 'hidden') $this->db->where('featured', 0);
        return $this->db->count_all_results('careers');
    }

    public function careers_paginated($limit, $offset, $search = '', $status = '')
    {
        $this->apply_search($search, array('job_title', 'location', 'department'));
        if ($status === 'featured') $this->db->where('featured', 1);
        if ($status === 'hidden') $this->db->where('featured', 0);
        return $this->db->order_by('featured', 'DESC')->order_by('job_title', 'ASC')->limit((int) $limit, (int) $offset)->get('careers')->result();
    }

    public function troubleshooting_count($search = '', $status = '')
    {
        $this->apply_search($search, array('Category', 'PDF', 'Youtube'));
        $this->apply_display_filter($status);
        return $this->db->count_all_results('troubleshoot');
    }

    public function troubleshooting_paginated($limit, $offset, $search = '', $status = '')
    {
        $this->apply_search($search, array('Category', 'PDF', 'Youtube'));
        $this->apply_display_filter($status);
        return $this->db->order_by('Category', 'ASC')->order_by('ID', 'ASC')->limit((int) $limit, (int) $offset)->get('troubleshoot')->result();
    }

    public function applications_count($search = '', $status = '')
    {
        $fields = array('first_name', 'last_name', 'mobilenumber', 'email_address', 'city', 'province', 'package');
        if ($this->db->field_exists('application_ref_no', 'application_2')) $fields[] = 'application_ref_no';
        $this->apply_search($search, $fields);
        if ($status !== '') $this->db->where('status', $status);
        return $this->db->count_all_results('application_2');
    }

    public function applications_paginated($limit, $offset, $search = '', $status = '')
    {
        $fields = array('first_name', 'last_name', 'mobilenumber', 'email_address', 'city', 'province', 'package');
        if ($this->db->field_exists('application_ref_no', 'application_2')) $fields[] = 'application_ref_no';
        $this->apply_search($search, $fields);
        if ($status !== '') $this->db->where('status', $status);
        return $this->db->order_by('ID', 'DESC')->limit((int) $limit, (int) $offset)->get('application_2')->result();
    }

    public function faq_topics_count($search = '', $audience = '', $status = '', $topic_id = 0)
    {
        $this->db->from('faq f');
        $this->apply_faq_topic_search($search);
        if ($audience !== '') $this->db->where('f.user_type', $audience);
        if ((int) $topic_id > 0) $this->db->where('f.ID', (int) $topic_id);
        $this->apply_display_filter($status, 'f.display');
        return $this->db->count_all_results();
    }

    public function faq_topics_paginated($limit, $offset, $search = '', $audience = '', $status = '', $topic_id = 0)
    {
        $this->db->select('f.*, (SELECT COUNT(*) FROM faq_answers a WHERE a.category = f.ID) AS answer_count', FALSE)->from('faq f');
        $this->apply_faq_topic_search($search);
        if ($audience !== '') $this->db->where('f.user_type', $audience);
        if ((int) $topic_id > 0) $this->db->where('f.ID', (int) $topic_id);
        $this->apply_display_filter($status, 'f.display');
        return $this->db->order_by('f.user_type', 'ASC')->order_by('f.category', 'ASC')->order_by('f.ID', 'ASC')->limit((int) $limit, (int) $offset)->get()->result();
    }

    /** Search a topic plus the questions and answers stored beneath it. */
    private function apply_faq_topic_search($search)
    {
        $search = trim((string) $search);
        if ($search === '') return;

        $pattern = '%' . $this->db->escape_like_str($search) . '%';
        $escaped_pattern = $this->db->escape($pattern);
        $answer_match = "EXISTS (SELECT 1 FROM faq_answers a WHERE a.category = f.ID"
            . " AND (a.question LIKE " . $escaped_pattern . " ESCAPE '!'"
            . " OR a.answer LIKE " . $escaped_pattern . " ESCAPE '!'))";

        $this->db->group_start()
            ->like('f.category', $search)
            ->or_like('f.FAQ', $search)
            ->or_where($answer_match, null, FALSE)
            ->group_end();
    }

    public function advisories_count($search = '', $status = '')
    {
        $this->db->from('advisory a');
        $this->apply_search($search, array('a.title', 'a.under_title', 'a.s_title'));
        $this->apply_display_filter($status, 'a.display');
        return $this->db->count_all_results();
    }

    public function advisories_paginated($limit, $offset, $search = '', $status = '')
    {
        $this->db->select('a.*, (SELECT COUNT(*) FROM advisory_text t WHERE t.advisory_id = a.ID) AS detail_count', FALSE)->from('advisory a');
        $this->apply_search($search, array('a.title', 'a.under_title', 'a.s_title'));
        $this->apply_display_filter($status, 'a.display');
        return $this->db->order_by('a.ID', 'DESC')->limit((int) $limit, (int) $offset)->get()->result();
    }

    public function channel_categories_count($search = '', $product_type = null)
    {
        $this->db->from('channelcategory c');
        $this->apply_search($search, array('c.name'));
        if ($product_type !== null) $this->db->where('c.Product_type', (int) $product_type);
        return $this->db->count_all_results();
    }

    public function channel_categories_paginated($limit, $offset, $search = '', $product_type = null, $sort = 'plan', $direction = 'asc')
    {
        $this->db->select('c.*, (SELECT COUNT(*) FROM channels ch WHERE ch.category = c.ID) AS channel_count', FALSE)->from('channelcategory c');
        $this->apply_search($search, array('c.name'));
        if ($product_type !== null) $this->db->where('c.Product_type', (int) $product_type);
        $direction = strtolower((string) $direction) === 'desc' ? 'DESC' : 'ASC';
        if ($sort === 'name') {
            $this->db->order_by('c.name', $direction);
        } elseif ($sort === 'channels') {
            $this->db->order_by('channel_count', $direction, FALSE);
        } else {
            $this->db->order_by('c.Product_type', $direction)->order_by('c.Column_no', 'ASC');
        }
        return $this->db->order_by('c.ID', 'ASC')->limit((int) $limit, (int) $offset)->get()->result();
    }

    public function packages_count($search = '', $service_type = '', $status = '')
    {
        if ($this->db->table_exists('plan_packages')) {
            $this->apply_search($search, array('package_key', 'display_name', 'plan_family', 'technology'));
            if ($service_type !== '') $this->db->where('service_type', $service_type);
            $this->apply_display_filter($status);
            return $this->db->count_all_results('plan_packages');
        }
        $fields = array('package_name');
        if ($this->db->field_exists('display_name', 'packages')) $fields[] = 'display_name';
        $this->apply_search($search, $fields);
        if ($service_type !== '' && $this->db->field_exists('service_type', 'packages')) $this->db->where('service_type', $service_type);
        if ($this->db->field_exists('display', 'packages')) $this->apply_display_filter($status);
        return $this->db->count_all_results('packages');
    }

    public function packages_paginated($limit, $offset, $search = '', $service_type = '', $status = '')
    {
        if ($this->db->table_exists('plan_packages')) {
            $this->db->select('p.*, p.package_key AS package_name, (SELECT MIN(t.speed_mbps) FROM plan_package_tiers t WHERE t.plan_package_id=p.ID) AS speed_mbps, (SELECT MIN(t.monthly_price) FROM plan_package_tiers t WHERE t.plan_package_id=p.ID) AS monthly_price, (SELECT COUNT(*) FROM plan_package_tiers t WHERE t.plan_package_id=p.ID) AS tier_count');
            $this->db->from('plan_packages p');
            $this->apply_search($search, array('p.package_key', 'p.display_name', 'p.plan_family', 'p.technology'));
            if ($service_type !== '') $this->db->where('p.service_type', $service_type);
            if ($status !== '') $this->db->where('p.display', $status === 'live' ? 1 : 0);
            return $this->db->order_by('p.display_order', 'ASC')->order_by('p.ID', 'ASC')->limit((int) $limit, (int) $offset)->get()->result();
        }
        $fields = array('package_name');
        if ($this->db->field_exists('display_name', 'packages')) $fields[] = 'display_name';
        $this->apply_search($search, $fields);
        if ($service_type !== '' && $this->db->field_exists('service_type', 'packages')) $this->db->where('service_type', $service_type);
        if ($this->db->field_exists('display', 'packages')) $this->apply_display_filter($status);
        if ($this->db->field_exists('service_type', 'packages')) $this->db->order_by('service_type', 'ASC');
        return $this->db->order_by('ID', 'ASC')->limit((int) $limit, (int) $offset)->get('packages')->result();
    }

    public function payment_partners_count($search = '', $category = '', $status = '')
    {
        if (!$this->db->table_exists('payment_partners')) return 0;
        $this->apply_search($search, array('name', 'slug', 'category'));
        if ($category !== '') $this->db->where('category', $category);
        $this->apply_display_filter($status);
        return $this->db->count_all_results('payment_partners');
    }

    public function payment_partners_paginated($limit, $offset, $search = '', $category = '', $status = '')
    {
        if (!$this->db->table_exists('payment_partners')) return array();
        $this->apply_search($search, array('name', 'slug', 'category'));
        if ($category !== '') $this->db->where('category', $category);
        $this->apply_display_filter($status);
        return $this->db->order_by('display_order', 'ASC')->order_by('name', 'ASC')->limit((int) $limit, (int) $offset)->get('payment_partners')->result();
    }

    public function service_areas_count($search = '', $dwelling = '', $status = '')
    {
        $fields = array('areas.name');
        if ($this->db->field_exists('region_name', 'areas')) $fields[] = 'areas.region_name';
        $this->db->from('areas');
        $this->apply_search($search, $fields);
        if ($dwelling !== '') $this->db->where('areas.dwelling_type', $dwelling);
        if ($this->db->field_exists('display', 'areas')) $this->apply_display_filter($status, 'areas.display');
        return $this->db->count_all_results();
    }

    public function service_areas_paginated($limit, $offset, $search = '', $dwelling = '', $status = '')
    {
        $fields = array('areas.name');
        if ($this->db->field_exists('region_name', 'areas')) $fields[] = 'areas.region_name';
        $this->db->select('areas.*')->from('areas');
        $this->apply_search($search, $fields);
        if ($dwelling !== '') $this->db->where('areas.dwelling_type', $dwelling);
        if ($this->db->field_exists('display', 'areas')) $this->apply_display_filter($status, 'areas.display');
        if ($this->db->field_exists('display_order', 'areas')) $this->db->order_by('areas.display_order', 'ASC');
        return $this->db->order_by('areas.name', 'ASC')->limit((int) $limit, (int) $offset)->get()->result();
    }

    private function apply_search($search, array $fields)
    {
        $search = trim((string) $search);
        if ($search === '' || !$fields) return;
        $this->db->group_start();
        foreach ($fields as $index => $field) {
            if ($index === 0) $this->db->like($field, $search);
            else $this->db->or_like($field, $search);
        }
        $this->db->group_end();
    }

    private function apply_display_filter($status, $field = 'display')
    {
        if ($status === 'live') $this->db->where($field, 1);
        if ($status === 'hidden') $this->db->where($field, 0);
    }

    private function apply_promo_status($status)
    {
        if ($status === 'archived') $this->db->where('expired', 1);
        if ($status === 'live') $this->db->where('expired', 0)->where('display', 1);
        if ($status === 'hidden') $this->db->where('expired', 0)->where('display', 0);
    }
    public function cms_page_find($page_key)
    {
        if (!$this->db->table_exists('cms_pages')) return null;
        return $this->db->where('page_key', (string) $page_key)->limit(1)->get('cms_pages')->row();
    }

    public function cms_page_save($page_key, array $data)
    {
        $row = $this->cms_page_find($page_key);
        $data['page_key'] = (string) $page_key;
        if ($row) return $this->db->where('ID', (int) $row->ID)->update('cms_pages', $data);
        return $this->db->insert('cms_pages', $data);
    }

}
