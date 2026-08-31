<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Modern_content_model extends CI_Model
{
    public function get_carousel($limit = 12)
    {
        $this->db->from('carousel');
        $this->db->where('display', 1);
        $this->db->order_by('display_order', 'ASC');
        $this->db->order_by('date_updated', 'DESC');
        if ($limit !== null) $this->db->limit((int) $limit);
        return $this->db->get()->result();
    }

    public function get_promos($limit = null)
    {
        $this->db->from('promo');
        $this->db->where('display', 1);
        $this->db->where('expired', 0);
        $this->db->order_by('date_updated', 'DESC');
        $this->db->order_by('ID', 'DESC');
        if ($limit !== null) $this->db->limit((int) $limit);
        $promos = $this->db->get()->result();
        return $this->attach_promo_mechanics($promos);
    }

    public function get_tvcs($limit = 12)
    {
        $this->db->from('tvc');
        $this->db->where('display', 1);
        $this->db->order_by('Date', 'DESC');
        $this->db->order_by('ID', 'DESC');
        if ($limit !== null) $this->db->limit((int) $limit);
        return $this->db->get()->result();
    }

    /**
     * Existing Cablelink satellite/payment offices.
     * Coordinates are extracted from the Google Maps data already stored in the row
     * where possible; no additional location table is introduced.
     */
    public function get_offices()
    {
        $rows = $this->db->order_by('ID', 'ASC')->get('offices')->result();
        $has_coordinates = $this->db->field_exists('latitude', 'offices')
            && $this->db->field_exists('longitude', 'offices');
        foreach ($rows as $row) {
            if ($has_coordinates && $row->latitude !== null && $row->longitude !== null) {
                $row->latitude = (float) $row->latitude;
                $row->longitude = (float) $row->longitude;
                continue;
            }
            $coords = $this->extract_map_coordinates(
                (string) $row->google_map . ' ' .
                (string) $row->view_map . ' ' .
                (string) $row->view_directions . ' ' .
                (string) $row->view_street
            );
            $row->latitude = $coords ? $coords[0] : null;
            $row->longitude = $coords ? $coords[1] : null;
        }
        return $rows;
    }

    /**
     * FAQ tree grouped as audience -> high-level category -> FAQ topic -> answers.
     * faq.FAQ is the topic/fallback question and faq_answers contains the related
     * question/answer rows.
     */
    public function get_faq_groups()
    {
        $topics = $this->db
            ->where('display', 1)
            ->order_by('user_type', 'ASC')
            ->order_by('category', 'ASC')
            ->order_by('ID', 'ASC')
            ->get('faq')
            ->result();

        if (!$topics) return array('subs' => array(), 'non_subs' => array());

        $topic_ids = array_map(function ($row) { return (int) $row->ID; }, $topics);
        $answers = $this->db
            ->where_in('category', $topic_ids)
            ->where('display', 1)
            ->order_by('ID', 'ASC')
            ->get('faq_answers')
            ->result();

        $answer_map = array();
        foreach ($answers as $answer) {
            $answer_map[(int) $answer->category][] = $answer;
        }

        $out = array('subs' => array(), 'non_subs' => array());
        foreach ($topics as $topic) {
            $audience = $topic->user_type === 'non_subs' ? 'non_subs' : 'subs';
            $category = trim((string) $topic->category);
            if ($category === '') $category = 'General';
            if (!isset($out[$audience][$category])) $out[$audience][$category] = array();

            $topic_title = trim(strip_tags(html_entity_decode((string) $topic->FAQ, ENT_QUOTES, 'UTF-8')));
            if ($topic_title === '') $topic_title = 'General questions';
            $topic_group = (object) array(
                'id' => (int) $topic->ID,
                'title' => $topic_title,
                'items' => array(),
            );

            $topic_answers = isset($answer_map[(int) $topic->ID]) ? $answer_map[(int) $topic->ID] : array();
            if ($topic_answers) {
                foreach ($topic_answers as $answer) {
                    $question = trim(strip_tags(html_entity_decode((string) $answer->question, ENT_QUOTES, 'UTF-8')));
                    if ($question === '') $question = $topic_title;
                    if ($question === '') continue;
                    $topic_group->items[] = (object) array(
                        'id' => (int) $answer->ID,
                        'topic_id' => (int) $topic->ID,
                        'question' => $question,
                        'answer' => $this->rewrite_legacy_links((string) $answer->answer),
                    );
                }
            } else {
                if ($topic_title !== '') {
                    $topic_group->items[] = (object) array(
                        'id' => (int) $topic->ID,
                        'topic_id' => (int) $topic->ID,
                        'question' => $topic_title,
                        'answer' => '',
                    );
                }
            }
            if ($topic_group->items) $out[$audience][$category][] = $topic_group;
        }
        return $out;
    }

    /**
     * Flatten the published FAQ tree for the global website search.
     * Stable database IDs keep header results valid when FAQ ordering changes.
     */
    public function get_faq_search_entries($groups = null)
    {
        if ($groups === null) $groups = $this->get_faq_groups();

        $entries = array();
        foreach ($groups as $audience => $categories) {
            $audience_label = $audience === 'non_subs' ? 'Non-Subscriber' : 'Subscriber';
            foreach ($categories as $category => $topics) {
                foreach ($topics as $topic) {
                    foreach ($topic->items as $item) {
                        $answer_text = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $item->answer, ENT_QUOTES, 'UTF-8'))));
                        $entries[] = array(
                            'category' => 'FAQ',
                            'title' => (string) $item->question,
                            'description' => $audience_label . ' — ' . $category . ' / ' . $topic->title,
                            'target' => 'faq-topic-' . (int) $item->topic_id . '-answer-' . (int) $item->id,
                            'keywords' => trim($audience_label . ' ' . $category . ' ' . $topic->title . ' ' . $answer_text),
                        );
                    }
                }
            }
        }
        return $entries;
    }

    public function get_advisories($limit = null)
    {
        $this->db->where('display', 1)->order_by('ID', 'DESC');
        if ($limit !== null) $this->db->limit((int) $limit);
        $rows = $this->db->get('advisory')->result();
        if (!$rows) return $rows;

        $ids = array_map(function ($row) { return (int) $row->ID; }, $rows);
        $details = $this->db
            ->where_in('advisory_id', $ids)
            ->order_by('ID', 'ASC')
            ->get('advisory_text')
            ->result();
        $detail_map = array();
        foreach ($details as $detail) $detail_map[(int) $detail->advisory_id][] = $detail;

        foreach ($rows as $row) {
            $row->details = isset($detail_map[(int) $row->ID]) ? $detail_map[(int) $row->ID] : array();
            $summary = trim(strip_tags(html_entity_decode((string) $row->under_title, ENT_QUOTES, 'UTF-8')));
            $detail_parts = array();
            foreach ($row->details as $detail) {
                $text = trim(strip_tags(html_entity_decode((string) $detail->detail, ENT_QUOTES, 'UTF-8')));
                if ($text !== '') $detail_parts[] = $text;
            }
            // Learn more displays the dedicated advisory_text body. Older rows
            // without a detail row retain their subtitle as a safe fallback.
            $row->full_detail = trim(implode("\n\n", $detail_parts));
            if ($row->full_detail === '') $row->full_detail = $summary;
            $row->public_summary = character_limiter($summary !== '' ? $summary : $row->full_detail, 230, '…');

            $stored_type = isset($row->advisory_type) ? strtolower(trim((string) $row->advisory_type)) : '';
            if (in_array($stored_type, array('channel', 'service'), true)) {
                $row->public_category = $stored_type;
            } else {
                // Keep legacy records usable if the schema migration has not yet run.
                $haystack = strtolower((string) $row->title . ' ' . (string) $row->under_title . ' ' . $row->full_detail);
                $service_keywords = array('outage', 'service interruption', 'public notice', 'sun outage', 'maintenance', 'fiberlink@home now available');
                $row->public_category = 'channel';
                foreach ($service_keywords as $keyword) {
                    if (strpos($haystack, $keyword) !== false) {
                        $row->public_category = 'service';
                        break;
                    }
                }
            }
        }
        return $rows;
    }

    public function get_careers($featured_only = true)
    {
        if ($featured_only) $this->db->where('featured', 1);
        $rows = $this->db->order_by('job_title', 'ASC')->get('careers')->result();
        if (!$rows) return $rows;

        $ids = array_map(function ($row) { return (int) $row->ID; }, $rows);
        $descriptions = $this->db
            ->where_in('career_id', $ids)
            ->order_by('ID', 'ASC')
            ->get('jobdescription')
            ->result();
        $description_map = array();
        foreach ($descriptions as $description) $description_map[(int) $description->career_id][] = $description;
        foreach ($rows as $row) {
            $row->descriptions = isset($description_map[(int) $row->ID]) ? $description_map[(int) $row->ID] : array();
        }
        return $rows;
    }

    /**
     * Channel lineups use the same Product_type/category relationship used by the
     * legacy Cablelink frontend. Basic Plus intentionally merges Product_type 1+2.
     */
    public function get_channel_lineups()
    {
        $definitions = array(
            'basic' => array('label' => 'Basic Lite', 'product_types' => array(4)),
            'plus' => array('label' => 'Basic 495', 'product_types' => array(1)),
            'premium' => array('label' => 'Basic Plus', 'product_types' => array(1, 2)),
        );

        $all_channels = $this->db->order_by('channel_no', 'ASC')->order_by('ID', 'ASC')->get('channels')->result();
        $out = array();
        foreach ($definitions as $key => $definition) {
            $categories = $this->db
                ->where_in('Product_type', $definition['product_types'])
                ->order_by('Column_no', 'ASC')
                ->order_by('ID', 'ASC')
                ->get('channelcategory')
                ->result();

            $groups = array();
            $seen_channel_ids = array();
            foreach ($categories as $category) {
                $category_name = trim((string) $category->name);
                if ($category_name === '') $category_name = 'Other';
                if (!isset($groups[$category_name])) $groups[$category_name] = array();
                foreach ($all_channels as $channel) {
                    if ((int) $channel->category !== (int) $category->ID) continue;
                    if (isset($seen_channel_ids[(int) $channel->ID])) continue;
                    $groups[$category_name][] = $channel;
                    $seen_channel_ids[(int) $channel->ID] = true;
                }
            }
            foreach ($groups as $name => $items) {
                usort($items, function ($a, $b) {
                    return (int) $a->channel_no <=> (int) $b->channel_no;
                });
                $groups[$name] = $items;
            }
            $out[$key] = (object) array(
                'key' => $key,
                'label' => $definition['label'],
                'groups' => $groups,
                'channel_count' => count($seen_channel_ids),
            );
        }
        return $out;
    }

    public function get_cable_plans()
    {
        $lineups = $this->get_channel_lineups();
        $packages = $this->db->where('service_type', 'cabletv')->order_by('ID', 'ASC')->get('packages')->result();
        $package_map = array();
        foreach ($packages as $package) $package_map[strtolower(trim((string) $package->package_name))] = $package;
        $editable_package_map = array();
        if ($this->db->table_exists('plan_packages')) {
            foreach ($this->db->where('service_type', 'cabletv')->get('plan_packages')->result() as $package) {
                $editable_package_map[strtolower(trim((string) $package->package_key))] = $package;
            }
        }

        $flyers = $this->db->order_by('ID', 'DESC')->get('cabletv')->result();
        $flyer_map = array();
        foreach ($flyers as $flyer) {
            $type = (int) $flyer->Product_type;
            if (!isset($flyer_map[$type])) $flyer_map[$type] = $flyer;
            if ((int) $flyer->display === 1) $flyer_map[$type] = $flyer;
        }

        $defs = array(
            array('name' => 'Basic 495', 'lineup' => 'plus', 'product_type' => 1, 'package_key' => 'basic495', 'cable_type' => 'Analog (SD) Cable'),
            array('name' => 'Basic Lite', 'lineup' => 'basic', 'product_type' => 4, 'package_key' => 'basic-lite', 'cable_type' => 'SD/HD CATV for digitally activated service areas'),
            array('name' => 'Basic Plus', 'lineup' => 'premium', 'product_type' => 2, 'package_key' => 'basicplus', 'cable_type' => 'SD/HD CATV for digitally activated service areas'),
        );
        $out = array();
        foreach ($defs as $def) {
            $package = isset($package_map[$def['package_key']]) ? $package_map[$def['package_key']] : null;
            $editable_package = isset($editable_package_map[$def['package_key']]) ? $editable_package_map[$def['package_key']] : null;
            $price = null;
            if ($package && isset($package->monthly_price) && $package->monthly_price !== null && (float)$package->monthly_price > 0) {
                $price = (float)$package->monthly_price;
            } elseif ($package && preg_match('/(\d{3,5})/', (string) $package->package_name, $m)) {
                // Legacy fallback for Basic 495 before the CMS migration is installed.
                $price = (int) $m[1];
            }
            $lineup = isset($lineups[$def['lineup']]) ? $lineups[$def['lineup']] : null;
            if ($editable_package && isset($editable_package->monthly_price) && $editable_package->monthly_price !== null && (float) $editable_package->monthly_price > 0) $price = (float) $editable_package->monthly_price;
            if ($editable_package && (!isset($editable_package->monthly_price) || $editable_package->monthly_price === null || (float) $editable_package->monthly_price <= 0)) $price = null;
            $flyer = isset($flyer_map[$def['product_type']]) ? $flyer_map[$def['product_type']] : null;
            $out[] = (object) array(
                'name' => $def['name'],
                'channels' => $lineup ? (int) $lineup->channel_count : 0,
                'price' => $price,
                'cableType' => $def['cable_type'],
                'package_id' => $package ? (int) $package->ID : null,
                'package_key' => $package ? (string) $package->package_name : $def['package_key'],
                'flyer' => $flyer ? (string) $flyer->img_name_bg : '',
                'flyer_display' => $flyer ? (int) $flyer->display : 0,
                'features' => $editable_package && trim((string) $editable_package->features) !== '' ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $editable_package->features)), function ($feature) { return $feature !== ''; })) : ($package && trim((string) $package->features) !== '' ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $package->features)), function ($feature) { return $feature !== ''; })) : array()),
                'badge' => $editable_package ? trim((string) $editable_package->badge) : ($package ? trim((string) $package->badge) : ''),
            );
        }
        return $out;
    }

    public function get_legacy_packages()
    {
        return $this->db->order_by('service_type', 'ASC')->order_by('ID', 'ASC')->get('packages')->result();
    }

    public function get_troubleshooting()
    {
        $rows = $this->db->where('display', 1)->order_by('ID', 'ASC')->get('troubleshoot')->result();
        $out = array('CABLE TV' => array(), 'INTERNET' => array(), 'OTHER' => array());
        foreach ($rows as $row) {
            $category = strtoupper(trim((string) $row->Category));
            if ($category !== 'CABLE TV' && $category !== 'INTERNET') $category = 'OTHER';
            $out[$category][] = $row;
        }
        return $out;
    }

    public function get_internet_plans()
    {
        if ($this->db->table_exists('plan_packages') && $this->db->table_exists('plan_package_tiers')) {
            $rows = $this->db->select('pp.package_key AS package_name, pp.display_name, pp.service_type, pp.plan_family, pp.technology, pp.tv_package, pp.description, pp.features, pp.display AS package_display, pt.ID AS tier_id, pt.speed_mbps, pt.monthly_price, pt.badge, pt.display, pt.display_order')
                ->from('plan_package_tiers pt')
                ->join('plan_packages pp', 'pp.ID=pt.plan_package_id')
                ->where('pp.display', 1)->where('pt.display', 1)
                ->where_in('pp.technology', array('iblaze', 'fiberlink'))
                ->order_by('pp.display_order', 'ASC')->order_by('pt.display_order', 'ASC')->order_by('pt.speed_mbps', 'ASC')->get()->result();
            foreach ($rows as $row) {
                $features = preg_split('/\r\n|\r|\n/', (string) $row->features);
                $row->feature_items = array_values(array_filter(array_map('trim', $features), function ($value) { return $value !== ''; }));
            }
            return $rows;
        }
        if (!$this->db->field_exists('technology', 'packages') || !$this->db->field_exists('monthly_price', 'packages')) {
            return array();
        }

        $this->db->from('packages');
        $this->db->where_in('technology', array('iblaze', 'fiberlink'));
        if ($this->db->field_exists('display', 'packages')) $this->db->where('display', 1);
        if ($this->db->field_exists('display_order', 'packages')) $this->db->order_by('display_order', 'ASC');
        $this->db->order_by('speed_mbps', 'ASC');
        $rows = $this->db->get()->result();

        foreach ($rows as $row) {
            $features = preg_split('/\r\n|\r|\n/', (string) $row->features);
            $row->feature_items = array_values(array_filter(array_map('trim', $features), function ($value) { return $value !== ''; }));
        }
        return $rows;
    }

    public function get_payment_partners()
    {
        if (!$this->db->table_exists('payment_partners')) return array();
        $partners = $this->db
            ->where('display', 1)
            ->order_by('display_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get('payment_partners')
            ->result();
        if (!$partners) return array();

        foreach ($partners as $partner) $partner->instruction_sections = array();
        if (!$this->db->table_exists('payment_partner_instructions')) return $partners;

        $partner_map = array();
        foreach ($partners as $partner) $partner_map[(int)$partner->ID] = $partner;
        $payment_type_titles = payment_instruction_types();
        $instruction_rows = $this->db
            ->where_in('payment_partner_id', array_keys($partner_map))
            ->order_by('display_order', 'ASC')
            ->get('payment_partner_instructions')
            ->result();
        foreach ($instruction_rows as $instruction) {
            $partner_id = (int)$instruction->payment_partner_id;
            if (!isset($partner_map[$partner_id])) continue;
            $type = (string)$instruction->instruction_type;
            $title = isset($instruction->title) ? trim((string) $instruction->title) : '';
            $content = payment_instruction_sanitize_html($instruction->content);
            if (!payment_instruction_has_content($content)) continue;
            $partner_map[$partner_id]->instruction_sections[$type] = array(
                'type' => $type,
                'title' => $title !== '' ? $title : (isset($payment_type_titles[$type]) ? $payment_type_titles[$type] : ''),
                'enabled' => (int)$instruction->enabled,
                'content' => $content,
            );
        }
        return $partners;
    }

    public function get_service_areas()
    {
        $rows = $this->db->order_by($this->db->field_exists('display_order', 'areas') ? 'display_order' : 'ID', 'ASC')->get('areas')->result();
        if (!$rows) return array();

        $has_region = $this->db->field_exists('region_name', 'areas');
        $has_iblaze = $this->db->field_exists('iblaze_available', 'areas');
        $has_fiber = $this->db->field_exists('fiberlink_available', 'areas');
        $has_lat = $this->db->field_exists('latitude', 'areas');
        $has_lng = $this->db->field_exists('longitude', 'areas');
        $has_radius = $this->db->field_exists('coverage_radius', 'areas');
        $has_display = $this->db->field_exists('display', 'areas');

        $out = array();
        foreach ($rows as $row) {
            if ($has_display && !(int) $row->display) continue;
            $row->region_name = $has_region ? (string) $row->region_name : '';
            $row->iblaze_available = $has_iblaze ? (int) $row->iblaze_available : 1;
            $row->fiberlink_available = $has_fiber ? (int) $row->fiberlink_available : 0;
            $row->latitude = $has_lat && $row->latitude !== null ? (float) $row->latitude : null;
            $row->longitude = $has_lng && $row->longitude !== null ? (float) $row->longitude : null;
            $row->coverage_radius = $has_radius && (int) $row->coverage_radius > 0 ? (int) $row->coverage_radius : 4500;
            $out[] = $row;
        }
        return $out;
    }

    public function get_cms_page($page_key)
    {
        if (!$this->db->table_exists('cms_pages')) return null;
        return $this->db
            ->where('page_key', (string) $page_key)
            ->where('display', 1)
            ->limit(1)
            ->get('cms_pages')
            ->row();
    }

    private function attach_promo_mechanics(array $promos)
    {
        if (!$promos) return $promos;
        $ids = array_map(function ($promo) { return (int) $promo->ID; }, $promos);
        $mechanics = $this->db->where_in('promo_id', $ids)->order_by('ID', 'ASC')->get('promomechanics')->result();
        $grouped = array();
        foreach ($mechanics as $item) $grouped[(int) $item->promo_id][] = $item;

        foreach ($promos as $promo) {
            $promo->mechanics_items = isset($grouped[(int) $promo->ID]) ? $grouped[(int) $promo->ID] : array();
            $plain_detail = trim(strip_tags(html_entity_decode((string) $promo->detail, ENT_QUOTES, 'UTF-8')));
            if ($plain_detail === '') {
                $parts = array();
                foreach ($promo->mechanics_items as $mechanic) {
                    if ($mechanic->type !== 'text') continue;
                    $text = trim(strip_tags(html_entity_decode((string) $mechanic->mechanics, ENT_QUOTES, 'UTF-8')));
                    if ($text !== '') $parts[] = $text;
                }
                $plain_detail = implode(' ', $parts);
            }
            $promo->public_detail = $plain_detail;
        }
        return $promos;
    }

    private function extract_map_coordinates($text)
    {
        $text = html_entity_decode((string) $text, ENT_QUOTES, 'UTF-8');
        $patterns = array(
            '/@(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|query)=(-?\d{1,2}\.\d+)%?2?C(?:%20)?(-?\d{1,3}\.\d+)/i',
            '/!2d(-?\d{1,3}\.\d+)!3d(-?\d{1,2}\.\d+)/',
        );
        foreach ($patterns as $index => $pattern) {
            if (!preg_match($pattern, $text, $m)) continue;
            if ($index === 2) return array((float) $m[2], (float) $m[1]);
            return array((float) $m[1], (float) $m[2]);
        }
        return null;
    }

    private function rewrite_legacy_links($html)
    {
        $replacements = array(
            'https://cablelink.com.ph/Apply_Now' => site_url('apply'),
            'http://cablelink.com.ph/Apply_Now' => site_url('apply'),
            'https://cablelink.com.ph/contactus' => site_url('contact'),
            'http://cablelink.com.ph/contactus' => site_url('contact'),
            'https://cablelink.com.ph/Paymentfacilities' => site_url('payment'),
            'http://cablelink.com.ph/Paymentfacilities' => site_url('payment'),
            'https://cablelink.com.ph/promo' => site_url('promos'),
            'http://cablelink.com.ph/promo' => site_url('promos'),
        );
        return strtr((string) $html, $replacements);
    }
}
