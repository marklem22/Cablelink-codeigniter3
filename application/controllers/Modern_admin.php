<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Modern_admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Modern_admin_model', 'content_admin');
        $this->load->helper(array('url', 'form', 'cookie', 'text', 'payment_instructions'));
        $this->load->library(array('session', 'form_validation', 'upload'));

        $public_methods = array('login', 'logout');
        $method = $this->router->fetch_method();
        if (!in_array($method, $public_methods, true) && !$this->authenticated_username()) {
            redirect('admin/login');
        }
    }

    public function dashboard()
    {
        $this->render('dashboard', array(
            'page_title' => 'Content Dashboard',
            'counts' => $this->content_admin->dashboard_counts(),
        ));
    }


    public function login()
    {
        if ($this->authenticated_username()) {
            redirect('admin');
            return;
        }

        $login_error = '';
        if (strtoupper($this->input->method(TRUE)) === 'POST') {
            $this->form_validation->set_rules('username', 'Username', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('password', 'Password', 'trim|required|max_length[255]');

            if (!$this->form_validation->run()) {
                $login_error = trim(strip_tags(validation_errors(' ', ' ')));
            } else {
                $username = trim((string) $this->input->post('username', TRUE));
                $password = (string) $this->input->post('password', FALSE);

                if (!$this->content_admin->authenticate_admin($username, $password)) {
                    $login_error = 'Invalid username or password.';
                } else {
                    // Keep the CI session for compatibility with the rest of the legacy admin,
                    // but do not depend on it for the modern admin login. CI 3.0.x file sessions
                    // can be unreliable on newer PHP/XAMPP builds.
                    $this->session->set_userdata(array(
                        'admin_logged_in' => TRUE,
                        'admin_username' => $username,
                    ));

                    $this->set_auth_cookie($username);
                    redirect('admin');
                    return;
                }
            }
        }

        $this->load->view('modern_admin/login', array(
            'page_title' => 'Admin Login',
            'login_error' => $login_error,
        ));
    }

    public function logout()
    {
        $this->clear_auth_cookie();
        $this->session->sess_destroy();
        delete_cookie('user');
        redirect('admin/login');
    }

    public function carousel()
    {
        $edit_id = (int) $this->input->get('edit');
        $search = trim((string) $this->input->get('search', TRUE));
        $status = $this->validated_filter('status', array('live', 'hidden'));
        $published_date = trim((string) $this->input->get('published_date', TRUE));
        if ($published_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $published_date)) $published_date = '';
        $total = $this->content_admin->carousel_count($search, $status, $published_date);
        $pagination = $this->pagination_state($total, 'admin/carousel', array('search' => $search, 'status' => $status, 'published_date' => $published_date), 'carousel slides');
        $this->render('carousel', array(
            'page_title' => 'Homepage Carousel',
            'items' => $this->content_admin->carousel_paginated($pagination['per_page'], $pagination['offset'], $search, $status, $published_date),
            'editing' => $edit_id ? $this->content_admin->carousel_find($edit_id) : null,
            'search' => $search,
            'status_filter' => $status,
            'published_date' => $published_date,
            'pagination' => $pagination,
        ));
    }
    public function carousel_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->carousel_find($id) : null;
        if ($id && !$existing) show_404();

        $this->form_validation->set_rules('name', 'Name', 'trim|required|max_length[50]');
        $this->form_validation->set_rules('title', 'Title', 'trim|max_length[100]');
        $this->form_validation->set_rules('display_order', 'Display order', 'trim|required|integer');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/carousel' . ($id ? '?edit=' . $id : ''));
        }

        $name = trim((string) $this->input->post('name', TRUE));
        if ($this->admin_identity_changed($existing, array('name' => $name))
            && $this->content_admin->carousel_name_exists($name, $id)) {
            $this->flash_error('A carousel slide with this internal name already exists. Choose a different name.');
            redirect('admin/carousel' . ($id ? '?edit=' . $id : ''));
        }

        $desktop = $existing ? $existing->img_name_bg : '';
        $mobile = $existing ? $existing->img_name_sm : '';
        if (!empty($_FILES['desktop_image']['name'])) {
            $desktop = $this->save_upload('desktop_image', 'assets/img/carousel/', 'gif|jpg|jpeg|png', 8000, $desktop);
            if ($desktop === false) return $this->redirect_upload_error('admin/carousel', $id);
        } elseif (!$id) {
            $this->flash_error('Desktop image is required.');
            redirect('admin/carousel');
        }
        if (!empty($_FILES['mobile_image']['name'])) {
            $mobile = $this->save_upload('mobile_image', 'assets/img/carousel/', 'gif|jpg|jpeg|png', 8000, $mobile);
            if ($mobile === false) return $this->redirect_upload_error('admin/carousel', $id);
        }

        $target = $this->input->post('banner_link_target') === '_blank' ? '_blank' : '_self';
        $banner_link = trim((string) $this->input->post('banner_link', TRUE));
        if ($banner_link !== ''
            && !preg_match('#^(?:https?:)?//#i', $banner_link)
            && preg_match('#^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}(?::\d{2,5})?(?:[/?\#][^\s]*)?$#i', $banner_link)) {
            $banner_link = 'https://' . $banner_link;
        }
        $data = array(
            'name' => $name,
            'title' => $this->input->post('title', TRUE),
            'img_name_bg' => $desktop,
            'img_name_sm' => $mobile,
            'banner_link' => $banner_link,
            'banner_link_target' => $target,
            'display' => $this->input->post('display') ? 1 : 0,
            'display_order' => (int) $this->input->post('display_order'),
        );
        $this->content_admin->carousel_save($id, $data);
        $this->flash_success($id ? 'Carousel slide updated.' : 'Carousel slide added.');
        redirect('admin/carousel');
    }

    public function carousel_toggle($id)
    {
        $this->require_post();
        $item = $this->content_admin->carousel_find($id);
        if (!$item) show_404();
        $this->content_admin->carousel_save($id, array('display' => $item->display ? 0 : 1));
        $this->flash_success('Carousel visibility updated.');
        redirect('admin/carousel');
    }

    public function promos()
    {
        $edit_id = (int) $this->input->get('edit');
        $editing = $edit_id ? $this->content_admin->promo_find($edit_id) : null;
        $search = trim((string) $this->input->get('search', TRUE));
        $status = $this->validated_filter('status', array('live', 'hidden', 'archived'));
        $total = $this->content_admin->promo_count($search, $status);
        $pagination = $this->pagination_state($total, 'admin/promos', array('search' => $search, 'status' => $status), 'promotions');
        $this->render('promos', array(
            'page_title' => 'Promotions',
            'items' => $this->content_admin->promo_paginated($pagination['per_page'], $pagination['offset'], $search, $status),
            'editing' => $editing,
            'mechanics' => $editing ? $this->content_admin->promo_mechanics($edit_id) : array(),
            'search' => $search,
            'status_filter' => $status,
            'pagination' => $pagination,
        ));
    }
    public function promo_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->promo_find($id) : null;
        if ($id && !$existing) show_404();

        $this->form_validation->set_rules('name', 'Internal name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('title', 'Title', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('detail', 'Details', 'trim');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/promos' . ($id ? '?edit=' . $id : ''));
        }

        $promo_name = trim(preg_replace('/[^a-zA-Z0-9 _-]/', '', (string) $this->input->post('name', TRUE)));
        if ($this->admin_identity_changed($existing, array('name' => $promo_name))
            && $this->content_admin->promo_name_exists($promo_name, $id)) {
            $this->flash_error('A promotion with this internal name already exists. Choose a different name.');
            redirect('admin/promos' . ($id ? '?edit=' . $id : ''));
        }

        $main = $existing ? $existing->img_home : '';
        $background = $existing ? $existing->img_bg : '';
        if (!empty($_FILES['main_image']['name'])) {
            $main = $this->save_upload('main_image', 'assets/img/promo/', 'gif|jpg|jpeg|png', 25600, $main);
            if ($main === false) return $this->redirect_upload_error('admin/promos', $id);
        } elseif (!$id) {
            $this->flash_error('Promo image is required.');
            redirect('admin/promos');
        }
        if (!empty($_FILES['background_image']['name'])) {
            $background = $this->save_upload('background_image', 'assets/img/promo/', 'gif|jpg|jpeg|png', 25600, $background);
            if ($background === false) return $this->redirect_upload_error('admin/promos', $id);
        }
        if (!$background) $background = $main;

        $data = array(
            'name' => $promo_name,
            'title' => $this->input->post('title', TRUE),
            'detail' => $this->input->post('detail', FALSE),
            'img_home' => $main,
            'img_bg' => $background,
            'google_form' => trim((string) $this->input->post('google_form', TRUE)),
            'promo_form' => trim((string) $this->input->post('promo_form', TRUE)),
            'display' => $this->input->post('display') ? 1 : 0,
            'expired' => $this->input->post('expired') ? 1 : 0,
        );
        $this->content_admin->promo_save($id, $data);
        $this->flash_success($id ? 'Promotion updated.' : 'Promotion added.');
        redirect('admin/promos');
    }

    public function promo_toggle($id)
    {
        $this->require_post();
        $item = $this->content_admin->promo_find($id);
        if (!$item) show_404();
        $this->content_admin->promo_save($id, array('display' => $item->display ? 0 : 1));
        $this->flash_success('Promotion visibility updated.');
        redirect('admin/promos');
    }

    public function promo_archive($id)
    {
        $this->require_post();
        $item = $this->content_admin->promo_find($id);
        if (!$item) show_404();
        $expired = $item->expired ? 0 : 1;
        $data = array('expired' => $expired);
        if ($expired) $data['display'] = 0;
        $this->content_admin->promo_save($id, $data);
        $this->flash_success($expired ? 'Promotion archived.' : 'Promotion restored.');
        redirect('admin/promos');
    }


    public function promo_mechanic_save()
    {
        $this->require_post();
        $promo_id = (int) $this->input->post('promo_id');
        $promo = $this->content_admin->promo_find($promo_id);
        if (!$promo) show_404();
        $type = in_array($this->input->post('type'), array('text', 'img', 'link'), true) ? $this->input->post('type') : 'text';
        $mechanics = trim((string) $this->input->post('mechanics', FALSE));
        $url = trim((string) $this->input->post('url', TRUE));
        if ($mechanics === '' && $url === '') {
            $this->flash_error('Mechanics text or URL is required.');
            redirect('admin/promos?edit=' . $promo_id);
        }
        $this->content_admin->promo_mechanic_save(0, array(
            'promo_id' => $promo_id,
            'type' => $type,
            'mechanics' => $mechanics,
            'url' => $url,
        ));
        $this->flash_success('Promo mechanic added.');
        redirect('admin/promos?edit=' . $promo_id);
    }

    public function promo_mechanic_delete($promo_id, $id)
    {
        $this->require_post();
        if (!$this->content_admin->promo_find($promo_id)) show_404();
        $this->content_admin->promo_mechanic_delete($id, $promo_id);
        $this->flash_success('Promo mechanic removed.');
        redirect('admin/promos?edit=' . (int) $promo_id);
    }

    public function tvc()
    {
        $edit_id = (int) $this->input->get('edit');
        $search = trim((string) $this->input->get('search', TRUE));
        $status = $this->validated_filter('status', array('live', 'hidden'));
        $total = $this->content_admin->tvc_count($search, $status);
        $pagination = $this->pagination_state($total, 'admin/tvc', array('search' => $search, 'status' => $status), 'TVC records');
        $this->render('tvc', array(
            'page_title' => 'TVC Library',
            'items' => $this->content_admin->tvc_paginated($pagination['per_page'], $pagination['offset'], $search, $status),
            'editing' => $edit_id ? $this->content_admin->tvc_find($edit_id) : null,
            'search' => $search,
            'status_filter' => $status,
            'pagination' => $pagination,
        ));
    }
    public function tvc_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->tvc_find($id) : null;
        if ($id && !$existing) show_404();

        $path = $existing ? $existing->Path : '';
        if (!empty($_FILES['video_file']['name'])) {
            $path = $this->save_upload('video_file', 'assets/img/tvc/', 'mp4', 153600, $path);
            if ($path === false) return $this->redirect_upload_error('admin/tvc', $id);
        } elseif (!$id) {
            $this->flash_error('MP4 video is required.');
            redirect('admin/tvc');
        }

        $this->content_admin->tvc_save($id, array(
            'Path' => $path,
            'display' => $this->input->post('display') ? 1 : 0,
        ));
        $this->flash_success($id ? 'TVC updated.' : 'TVC added.');
        redirect('admin/tvc');
    }

    public function tvc_toggle($id)
    {
        $this->require_post();
        $item = $this->content_admin->tvc_find($id);
        if (!$item) show_404();
        $this->content_admin->tvc_save($id, array('display' => $item->display ? 0 : 1));
        $this->flash_success('TVC visibility updated.');
        redirect('admin/tvc');
    }


    public function offices()
    {
        $edit_id = (int) $this->input->get('edit');
        $search = trim((string) $this->input->get('search', TRUE));
        $total = $this->content_admin->offices_count($search);
        $pagination = $this->pagination_state($total, 'admin/offices', array('search' => $search), 'office records');
        $this->render('offices', array(
            'page_title' => 'Offices & Payment Centers',
            'items' => $this->content_admin->offices_paginated($pagination['per_page'], $pagination['offset'], $search),
            'editing' => $edit_id ? $this->content_admin->office_find($edit_id) : null,
            'search' => $search,
            'pagination' => $pagination,
        ));
    }
    public function office_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->office_find($id) : null;
        if ($id && !$existing) show_404();
        $this->form_validation->set_rules('name', 'Office name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('address', 'Address', 'trim|required');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/offices' . ($id ? '?edit=' . $id : ''));
        }

        $office_code = trim((string) $this->input->post('code', TRUE));
        if ($office_code !== ''
            && $this->admin_identity_changed($existing, array('code' => $office_code))
            && $this->content_admin->office_code_exists($office_code, $id)) {
            $this->flash_error('This office code is already in use. Choose a different code.');
            redirect('admin/offices' . ($id ? '?edit=' . $id : ''));
        }

        $work_day_from = trim((string) $this->input->post('work_day_from', TRUE));
        $work_day_to = trim((string) $this->input->post('work_day_to', TRUE));
        $weekday_order = array(
            'Monday' => 1,
            'Tuesday' => 2,
            'Wednesday' => 3,
            'Thursday' => 4,
            'Friday' => 5,
            'Saturday' => 6,
            'Sunday' => 7,
        );
        $work_days = '';

        if ($work_day_from === '' && $work_day_to === '') {
            $work_days = '';
        } elseif (!isset($weekday_order[$work_day_from]) || !isset($weekday_order[$work_day_to])) {
            $this->flash_error('Select both a From day and a To day for the office schedule.');
            redirect('admin/offices' . ($id ? '?edit=' . $id : ''));
        } elseif ($weekday_order[$work_day_from] > $weekday_order[$work_day_to]) {
            $this->flash_error('The To day must come after the From day.');
            redirect('admin/offices' . ($id ? '?edit=' . $id : ''));
        } elseif ($work_day_from === $work_day_to) {
            $work_days = $work_day_from;
        } else {
            $work_days = $work_day_from . ' - ' . $work_day_to;
        }

        $work_hour_from = trim((string) $this->input->post('work_hour_from', TRUE));
        $work_hour_to = trim((string) $this->input->post('work_hour_to', TRUE));
        $time_order = array(
            '1:00 AM' => 1, '2:00 AM' => 2, '3:00 AM' => 3, '4:00 AM' => 4,
            '5:00 AM' => 5, '6:00 AM' => 6, '7:00 AM' => 7, '8:00 AM' => 8, '9:00 AM' => 9,
            '10:00 AM' => 10, '11:00 AM' => 11, '12:00 PM' => 12,
            '1:00 PM' => 13, '2:00 PM' => 14, '3:00 PM' => 15,
            '4:00 PM' => 16, '5:00 PM' => 17, '6:00 PM' => 18,
            '7:00 PM' => 19, '8:00 PM' => 20, '9:00 PM' => 21,
        );
        $work_hours = '';

        if ($work_hour_from === '' && $work_hour_to === '') {
            $work_hours = '';
        } elseif (!isset($time_order[$work_hour_from]) || !isset($time_order[$work_hour_to])) {
            $this->flash_error('Select both a From time and a To time for the office schedule.');
            redirect('admin/offices' . ($id ? '?edit=' . $id : ''));
        } elseif ($time_order[$work_hour_from] >= $time_order[$work_hour_to]) {
            $this->flash_error('The To time must be later than the From time.');
            redirect('admin/offices' . ($id ? '?edit=' . $id : ''));
        } else {
            $work_hours = $work_hour_from . ' - ' . $work_hour_to;
        }

        $latitude_posted = $this->input->post('latitude');
        $longitude_posted = $this->input->post('longitude');
        if ($latitude_posted === null && $longitude_posted === null) {
            // Coordinates are no longer edited in the UI; retain them as a legacy fallback.
            $latitude = $existing && isset($existing->latitude) && $existing->latitude !== null ? (string) $existing->latitude : '';
            $longitude = $existing && isset($existing->longitude) && $existing->longitude !== null ? (string) $existing->longitude : '';
        } else {
            $latitude = trim((string) $latitude_posted);
            $longitude = trim((string) $longitude_posted);
            if (($latitude === '') !== ($longitude === '')) {
                $this->flash_error('Enter both latitude and longitude for the office location.');
                redirect('admin/offices' . ($id ? '?edit=' . $id : ''));
            }
            if ($latitude !== '' && (!is_numeric($latitude) || !is_numeric($longitude)
                || (float) $latitude < -90 || (float) $latitude > 90
                || (float) $longitude < -180 || (float) $longitude > 180)) {
                $this->flash_error('Enter valid latitude (-90 to 90) and longitude (-180 to 180) values.');
                redirect('admin/offices' . ($id ? '?edit=' . $id : ''));
            }
        }

        $office_data = array(
            'name' => $this->input->post('name', TRUE),
            'code' => $office_code,
            'google_map' => $this->input->post('google_map', FALSE),
            'address' => $this->input->post('address', FALSE),
            'Phone' => $this->input->post('Phone', TRUE),
            'work_days' => $work_days,
            'work_hours' => $work_hours,
            'view_map' => $this->input->post('view_map', FALSE),
            'view_directions' => $this->input->post('view_directions', FALSE),
            'view_street' => $this->input->post('view_street', FALSE),
        );
        if ($this->db->field_exists('latitude', 'offices') && $this->db->field_exists('longitude', 'offices')) {
            $office_data['latitude'] = $latitude === '' ? null : (float) $latitude;
            $office_data['longitude'] = $longitude === '' ? null : (float) $longitude;
        }
        $this->content_admin->office_save($id, $office_data);
        $this->flash_success($id ? 'Office updated.' : 'Office added.');
        redirect('admin/offices');
    }

    public function careers()
    {
        $edit_id = (int) $this->input->get('edit');
        $editing = $edit_id ? $this->content_admin->career_find($edit_id) : null;
        $search = trim((string) $this->input->get('search', TRUE));
        $status = $this->validated_filter('status', array('featured', 'hidden'));
        $total = $this->content_admin->careers_count($search, $status);
        $pagination = $this->pagination_state($total, 'admin/careers', array('search' => $search, 'status' => $status), 'career records');
        $this->render('careers', array(
            'page_title' => 'Careers',
            'items' => $this->content_admin->careers_paginated($pagination['per_page'], $pagination['offset'], $search, $status),
            'editing' => $editing,
            'descriptions' => $editing ? $this->content_admin->career_descriptions($edit_id) : array(),
            'search' => $search,
            'status_filter' => $status,
            'pagination' => $pagination,
        ));
    }
    public function career_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->career_find($id) : null;
        if ($id && !$existing) show_404();
        $this->form_validation->set_rules('job_title', 'Job title', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('vacancies_available', 'Vacancies available', 'trim|required|integer|greater_than_equal_to[1]|less_than_equal_to[999]');
        $this->form_validation->set_rules('location', 'Location', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('department', 'Department', 'trim|required|max_length[100]');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            $this->redirect_after_post('admin/careers' . ($id ? '?edit=' . $id : ''));
        }
        $career_identity = array(
            'job_title' => trim((string) $this->input->post('job_title', TRUE)),
            'location' => trim((string) $this->input->post('location', TRUE)),
            'department' => trim((string) $this->input->post('department', TRUE)),
        );
        if ($this->admin_identity_changed($existing, $career_identity)
            && $this->content_admin->career_exists($career_identity['job_title'], $career_identity['location'], $career_identity['department'], $id)) {
            $this->flash_error('This vacancy already exists for the selected department and location.');
            $this->redirect_after_post('admin/careers' . ($id ? '?edit=' . $id : ''));
        }
        $gender = $this->input->post('gender');
        if (!in_array($gender, array('Male','Female','Female / Male'), true)) $gender = 'Female / Male';
        $experience_items = $this->clean_plain_list($this->input->post('experience_items'));
        $job_descriptions = $this->clean_plain_list($this->input->post('job_descriptions'), TRUE);

        $career_id = $this->content_admin->career_save_full($id, array(
            'job_title' => $career_identity['job_title'],
            'vacancies_available' => (int) $this->input->post('vacancies_available'),
            'location' => $career_identity['location'],
            'department' => $career_identity['department'],
            'featured' => $this->input->post('featured') ? 1 : 0,
            'gender' => $gender,
            'age' => $this->input->post('age', TRUE),
            'course' => trim(strip_tags((string) $this->input->post('course', FALSE))),
            // Store plain text with one requirement per line. The public Careers view already
            // understands newline-separated requirements and legacy HTML values.
            'experience' => implode("\n", $experience_items),
        ), $job_descriptions);

        if (!$career_id) {
            $this->flash_error('The vacancy could not be saved. Please try again.');
            $this->redirect_after_post('admin/careers' . ($id ? '?edit=' . $id : ''));
        }

        $this->flash_success($id ? 'Career updated.' : 'Career added.');
        $this->redirect_after_post('admin/careers');
    }

    public function career_description_save()
    {
        $this->require_post();
        $career_id = (int) $this->input->post('career_id');
        if (!$this->content_admin->career_find($career_id)) show_404();
        $detail = trim((string) $this->input->post('detail', FALSE));
        if ($detail === '') {
            $this->flash_error('Job description is required.');
            $this->redirect_after_post('admin/careers?edit=' . $career_id);
        }
        $this->content_admin->career_description_save(array('career_id' => $career_id, 'detail' => $detail));
        $this->flash_success('Job description added.');
        $this->redirect_after_post('admin/careers?edit=' . $career_id);
    }

    public function career_description_delete($career_id, $id)
    {
        $this->require_post();
        if (!$this->content_admin->career_find($career_id)) show_404();
        $this->content_admin->career_description_delete($id, $career_id);
        $this->flash_success('Job description removed.');
        $this->redirect_after_post('admin/careers?edit=' . (int) $career_id);
    }


    /**
     * Normalize repeatable admin text fields into safe plain-text items.
     * Legacy careers data may contain <li>, <br>, and &nbsp; fragments; admins
     * should never need to edit those HTML fragments directly.
     */
    private function clean_plain_list($values, $preserve_line_breaks = FALSE)
    {
        if (!is_array($values)) $values = array();
        $clean = array();
        foreach ($values as $value) {
            $value = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", (string) $value);
            $value = preg_replace('/<\s*\/\s*li\s*>/i', "\n", $value);
            $value = html_entity_decode(strip_tags($value), ENT_QUOTES, 'UTF-8');
            $value = str_replace("\xC2\xA0", ' ', $value);
            if ($preserve_line_breaks) {
                $lines = preg_split('/[\r\n]+/', $value);
                $normalized = array();
                foreach ($lines as $line) {
                    $line = trim(preg_replace('/^[\s•\-]+/u', '', (string) $line));
                    if ($line !== '') $normalized[] = $line;
                }
                $value = implode("\n", $normalized);
            } else {
                $value = trim(preg_replace('/\s+/u', ' ', $value));
            }
            if ($value !== '') $clean[] = $value;
        }
        return $clean;
    }

    /**
     * Keep legacy duplicate records editable while preventing a newly-created
     * duplicate or a change that collides with another record.
     */
    private function admin_identity_changed($existing, array $identity)
    {
        if (!$existing) return TRUE;
        foreach ($identity as $field => $value) {
            $current = isset($existing->{$field}) ? $existing->{$field} : '';
            if (strtolower(trim((string) $current)) !== strtolower(trim((string) $value))) {
                return TRUE;
            }
        }
        return FALSE;
    }

    public function troubleshooting()
    {
        $edit_id = (int) $this->input->get('edit');
        $search = trim((string) $this->input->get('search', TRUE));
        $status = $this->validated_filter('status', array('live', 'hidden'));
        $total = $this->content_admin->troubleshooting_count($search, $status);
        $pagination = $this->pagination_state($total, 'admin/troubleshooting', array('search' => $search, 'status' => $status), 'troubleshooting guides');
        $this->render('troubleshooting', array(
            'page_title' => 'Troubleshooting Guides',
            'items' => $this->content_admin->troubleshooting_paginated($pagination['per_page'], $pagination['offset'], $search, $status),
            'editing' => $edit_id ? $this->content_admin->troubleshooting_find($edit_id) : null,
            'search' => $search,
            'status_filter' => $status,
            'pagination' => $pagination,
        ));
    }
    public function troubleshooting_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->troubleshooting_find($id) : null;
        if ($id && !$existing) show_404();
        $category = strtoupper(trim((string) $this->input->post('Category', TRUE)));
        if ($category === '') $category = 'INTERNET';
        if ($this->admin_identity_changed($existing, array('Category' => $category))
            && $this->content_admin->troubleshooting_category_exists($category, $id)) {
            $this->flash_error('A troubleshooting guide already exists for this category.');
            redirect('admin/troubleshooting' . ($id ? '?edit=' . $id : ''));
        }
        $image = $existing ? $existing->Troubleshoot_img : '';
        $pdf = $existing ? $existing->PDF : '';
        if (!empty($_FILES['guide_image']['name'])) {
            $image = $this->save_upload('guide_image', 'assets/pdf/', 'gif|jpg|jpeg|png', 12000, $image);
            if ($image === false) return $this->redirect_upload_error('admin/troubleshooting', $id);
        }
        if (!empty($_FILES['guide_pdf']['name'])) {
            $pdf = $this->save_upload('guide_pdf', 'assets/pdf/', 'pdf', 25000, $pdf);
            if ($pdf === false) return $this->redirect_upload_error('admin/troubleshooting', $id);
        }
        $this->content_admin->troubleshooting_save($id, array(
            'Category' => $category,
            'Troubleshoot_img' => $image,
            'PDF' => $pdf,
            'Youtube' => trim((string) $this->input->post('Youtube', TRUE)),
            'display' => $this->input->post('display') ? 1 : 0,
        ));
        $this->flash_success($id ? 'Troubleshooting guide updated.' : 'Troubleshooting guide added.');
        redirect('admin/troubleshooting');
    }

    public function applications()
    {
        $search = trim((string) $this->input->get('search', TRUE));
        $allowed_statuses = array('New', 'Viewed', 'Contacted', 'For Verification', 'Approved', 'For Installation', 'Completed', 'Rejected', 'Cancelled');
        $status = $this->validated_filter('status', $allowed_statuses);
        $total = $this->content_admin->applications_count($search, $status);
        $pagination = $this->pagination_state($total, 'admin/applications', array('search' => $search, 'status' => $status), 'applications');
        $this->render('applications', array(
            'page_title' => 'Website Applications',
            'items' => $this->content_admin->applications_paginated($pagination['per_page'], $pagination['offset'], $search, $status),
            'search' => $search,
            'status_filter' => $status,
            'status_options' => $allowed_statuses,
            'pagination' => $pagination,
        ));
    }
    public function application_status($id)
    {
        $this->require_post();
        if (!$this->content_admin->application_find($id)) show_404();
        $allowed = array('New', 'Viewed', 'Contacted', 'For Verification', 'Approved', 'For Installation', 'Completed', 'Rejected', 'Cancelled');
        $requested = trim((string) $this->input->post('status'));
        $status = 'New';
        foreach ($allowed as $option) {
            if (strcasecmp($requested, $option) === 0) {
                $status = $option;
                break;
            }
        }
        $this->content_admin->application_status_save($id, $status);
        $this->flash_success('Application status updated.');
        redirect('admin/applications');
    }
    public function application_document($id, $type)
    {
        $item = $this->content_admin->application_find($id);
        if (!$item) show_404();

        $field = null;
        if ($type === 'valid-id') $field = 'valid_id_file';
        if ($type === 'proof-billing') $field = 'proof_of_billing_file';
        if ($field === null || !isset($item->{$field})) show_404();

        $relative = ltrim(str_replace('\\', '/', (string)$item->{$field}), '/');
        if ($relative === '' || strpos($relative, 'uploads/applications/') !== 0 || strpos($relative, '..') !== false) show_404();

        $uploads_root = realpath(FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'applications');
        $absolute = realpath(FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relative));
        if ($uploads_root === false || $absolute === false || !is_file($absolute)) show_404();

        $root_prefix = rtrim($uploads_root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (strpos($absolute, $root_prefix) !== 0) show_404();

        $mime = function_exists('mime_content_type') ? mime_content_type($absolute) : '';
        $allowed_mime = array('application/pdf', 'image/jpeg', 'image/png');
        if (!in_array($mime, $allowed_mime, true)) show_404();

        $filename = basename($absolute);
        $disposition = $mime === 'application/pdf' || strpos($mime, 'image/') === 0 ? 'inline' : 'attachment';
        if (ob_get_level()) @ob_end_clean();
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($absolute));
        header('Content-Disposition: ' . $disposition . '; filename="' . str_replace('"', '', $filename) . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store, max-age=0');
        readfile($absolute);
        exit;
    }


    public function faq()
    {
        $topic_id = (int) $this->input->get('edit');
        $answer_id = (int) $this->input->get('answer');
        $editing = $topic_id ? $this->content_admin->faq_topic_find($topic_id) : null;
        $search = trim((string) $this->input->get('search', TRUE));
        $audience = $this->validated_filter('audience', array('subs', 'non_subs'));
        $status = $this->validated_filter('status', array('live', 'hidden'));
        $topic_filter = (int) $this->input->get('topic');
        if ($topic_filter && !$this->content_admin->faq_topic_find($topic_filter)) $topic_filter = 0;
        $total = $this->content_admin->faq_topics_count($search, $audience, $status, $topic_filter);
        $pagination = $this->pagination_state($total, 'admin/faq', array('search' => $search, 'audience' => $audience, 'topic' => $topic_filter, 'status' => $status), 'FAQ topics');
        $this->render('faq', array(
            'page_title' => 'FAQ Manager',
            'topics' => $this->content_admin->faq_topics_paginated($pagination['per_page'], $pagination['offset'], $search, $audience, $status, $topic_filter),
            'topic_options' => $this->content_admin->faq_topics_all(),
            'editing' => $editing,
            'answers' => $editing ? $this->content_admin->faq_answers($topic_id) : array(),
            'answer_editing' => ($editing && $answer_id) ? $this->content_admin->faq_answer_find($answer_id, $topic_id) : null,
            'search' => $search,
            'audience_filter' => $audience,
            'topic_filter' => $topic_filter,
            'status_filter' => $status,
            'pagination' => $pagination,
        ));
    }
    public function faq_topic_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->faq_topic_find($id) : null;
        if ($id && !$existing) show_404();
        $this->form_validation->set_rules('category', 'Category', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('FAQ', 'FAQ topic', 'trim|required');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/faq' . ($id ? '?edit=' . $id : ''));
        }
        $audience = $this->input->post('user_type') === 'non_subs' ? 'non_subs' : 'subs';
        $faq_identity = array(
            'category' => trim((string) $this->input->post('category', TRUE)),
            'user_type' => $audience,
            'FAQ' => trim((string) $this->input->post('FAQ', FALSE)),
        );
        if ($this->admin_identity_changed($existing, $faq_identity)
            && $this->content_admin->faq_topic_exists($faq_identity['category'], $faq_identity['user_type'], $faq_identity['FAQ'], $id)) {
            $this->flash_error('This FAQ topic already exists for the selected audience and category.');
            redirect('admin/faq' . ($id ? '?edit=' . $id : ''));
        }
        $this->content_admin->faq_topic_save($id, array(
            'category' => $faq_identity['category'],
            'user_type' => $faq_identity['user_type'],
            'FAQ' => $faq_identity['FAQ'],
            'display' => $this->input->post('display') ? 1 : 0,
            'date_updated' => date('Y-m-d H:i:s'),
        ));
        $this->flash_success($id ? 'FAQ topic updated.' : 'FAQ topic added.');
        redirect('admin/faq');
    }

    public function faq_topic_toggle($id)
    {
        $this->require_post();
        $item = $this->content_admin->faq_topic_find($id);
        if (!$item) show_404();
        $this->content_admin->faq_topic_save($id, array('display' => $item->display ? 0 : 1, 'date_updated' => date('Y-m-d H:i:s')));
        $this->flash_success('FAQ topic visibility updated.');
        redirect('admin/faq');
    }

    public function faq_answer_save()
    {
        $this->require_post();
        $topic_id = (int) $this->input->post('topic_id');
        $id = (int) $this->input->post('id');
        if (!$this->content_admin->faq_topic_find($topic_id)) show_404();
        $existing = $id ? $this->content_admin->faq_answer_find($id, $topic_id) : null;
        if ($id && !$existing) show_404();
        $answer = trim((string) $this->input->post('answer', FALSE));
        if ($answer === '') {
            $this->flash_error('Answer is required.');
            redirect('admin/faq?edit=' . $topic_id . ($id ? '&answer=' . $id : '') . '&tab=answers');
        }
        $question = trim((string) $this->input->post('question', FALSE));
        if ($question !== ''
            && $this->admin_identity_changed($existing, array('category' => $topic_id, 'question' => $question))
            && $this->content_admin->faq_answer_question_exists($topic_id, $question, $id)) {
            $this->flash_error('This question already exists under the selected FAQ topic.');
            redirect('admin/faq?edit=' . $topic_id . ($id ? '&answer=' . $id : '') . '&tab=answers');
        }
        $this->content_admin->faq_answer_save($id, array(
            'category' => $topic_id,
            'question' => $question,
            'answer' => $answer,
            'display' => $this->input->post('display') ? 1 : 0,
            'date_updated' => date('Y-m-d H:i:s'),
        ));
        $this->flash_success($id ? 'FAQ answer updated.' : 'FAQ answer added.');
        redirect('admin/faq?edit=' . $topic_id . '&tab=answers');
    }

    public function faq_answer_toggle($topic_id, $id)
    {
        $this->require_post();
        $item = $this->content_admin->faq_answer_find($id, $topic_id);
        if (!$item) show_404();
        $this->content_admin->faq_answer_save($id, array('display' => $item->display ? 0 : 1, 'date_updated' => date('Y-m-d H:i:s')));
        $this->flash_success('FAQ answer visibility updated.');
        redirect('admin/faq?edit=' . (int) $topic_id . '&tab=answers');
    }

    public function faq_answer_delete($topic_id, $id)
    {
        $this->require_post();
        if (!$this->content_admin->faq_answer_find($id, $topic_id)) show_404();
        $this->content_admin->faq_answer_delete($id, $topic_id);
        $this->flash_success('FAQ answer deleted.');
        redirect('admin/faq?edit=' . (int) $topic_id . '&tab=answers');
    }

    public function advisories()
    {
        $edit_id = (int) $this->input->get('edit');
        $detail_id = (int) $this->input->get('detail');
        $editing = $edit_id ? $this->content_admin->advisory_find($edit_id) : null;
        $search = trim((string) $this->input->get('search', TRUE));
        $status = $this->validated_filter('status', array('live', 'hidden'));
        $total = $this->content_admin->advisories_count($search, $status);
        $pagination = $this->pagination_state($total, 'admin/advisories', array('search' => $search, 'status' => $status), 'advisories');
        $this->render('advisories', array(
            'page_title' => 'Advisories',
            'items' => $this->content_admin->advisories_paginated($pagination['per_page'], $pagination['offset'], $search, $status),
            'editing' => $editing,
            'details' => $editing ? $this->content_admin->advisory_details($edit_id) : array(),
            'detail_editing' => ($editing && $detail_id) ? $this->content_admin->advisory_detail_find($detail_id, $edit_id) : null,
            'search' => $search,
            'status_filter' => $status,
            'pagination' => $pagination,
        ));
    }
    public function advisory_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->advisory_find($id) : null;
        if ($id && !$existing) show_404();
        $this->form_validation->set_rules('title', 'Title', 'trim|required');
        $this->form_validation->set_rules('column_no', 'Column number', 'trim|required|integer');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/advisories' . ($id ? '?edit=' . $id : ''));
        }
        $image = $existing ? $existing->img_name_bg : '';
        if (!empty($_FILES['advisory_image']['name'])) {
            $image = $this->save_upload('advisory_image', 'assets/img/advisory/', 'gif|jpg|jpeg|png', 10000, $image);
            if ($image === false) return $this->redirect_upload_error('admin/advisories', $id);
        }
        $this->content_admin->advisory_save($id, array(
            'img_name_bg' => $image,
            'column_no' => max(1, (int) $this->input->post('column_no')),
            'title' => $this->input->post('title', FALSE),
            'under_title' => $this->input->post('under_title', FALSE),
            'display' => $this->input->post('display') ? 1 : 0,
            's_title' => $this->input->post('s_title', TRUE),
        ));
        $this->flash_success($id ? 'Advisory updated.' : 'Advisory added.');
        redirect('admin/advisories');
    }

    public function advisory_toggle($id)
    {
        $this->require_post();
        $item = $this->content_admin->advisory_find($id);
        if (!$item) show_404();
        $this->content_admin->advisory_save($id, array('display' => $item->display ? 0 : 1));
        $this->flash_success('Advisory visibility updated.');
        redirect('admin/advisories');
    }

    public function advisory_detail_save()
    {
        $this->require_post();
        $advisory_id = (int) $this->input->post('advisory_id');
        $id = (int) $this->input->post('id');
        if (!$this->content_admin->advisory_find($advisory_id)) show_404();
        if ($id && !$this->content_admin->advisory_detail_find($id, $advisory_id)) show_404();
        $detail = trim((string) $this->input->post('detail', FALSE));
        if ($detail === '') {
            $this->flash_error('Advisory detail is required.');
            redirect('admin/advisories?edit=' . $advisory_id . ($id ? '&detail=' . $id : ''));
        }
        $this->content_admin->advisory_detail_save($id, array('advisory_id' => $advisory_id, 'detail' => $detail));
        $this->flash_success($id ? 'Advisory detail updated.' : 'Advisory detail added.');
        redirect('admin/advisories?edit=' . $advisory_id);
    }

    public function advisory_detail_delete($advisory_id, $id)
    {
        $this->require_post();
        if (!$this->content_admin->advisory_detail_find($id, $advisory_id)) show_404();
        $this->content_admin->advisory_detail_delete($id, $advisory_id);
        $this->flash_success('Advisory detail deleted.');
        redirect('admin/advisories?edit=' . (int) $advisory_id);
    }

    public function channels()
    {
        $category_id = (int) $this->input->get('category');
        $manage_category_id = (int) $this->input->get('manage_channels');
        $edit_category_id = (int) $this->input->get('edit_category');
        $edit_channel_id = (int) $this->input->get('edit_channel');
        $add_channel = $this->input->get('add_channel') !== null;
        $managing_category = $manage_category_id ? $this->content_admin->channel_category_find($manage_category_id) : null;
        if ($manage_category_id && !$managing_category) show_404();
        $editing_channel = $edit_channel_id ? $this->content_admin->channel_find($edit_channel_id) : null;
        if ($edit_channel_id && !$editing_channel) show_404();
        if ($managing_category && $editing_channel && (int) $editing_channel->category !== (int) $managing_category->ID) show_404();
        $requested_view = trim((string) $this->input->get('view', TRUE));
        if (!in_array($requested_view, array('categories', 'channels'), true)) {
            $requested_view = ($category_id || $edit_channel_id) ? 'channels' : 'categories';
        }
        if ($edit_category_id || $managing_category) $requested_view = 'categories';

        $category_search = trim((string) $this->input->get('category_search', TRUE));
        $category_product_type = (int) $this->input->get('category_product_type');
        if (!in_array($category_product_type, array(1, 2, 3, 4), true)) $category_product_type = null;
        $category_sort = $this->validated_filter('category_sort', array('name', 'plan', 'channels'));
        if ($category_sort === '') $category_sort = 'plan';
        $category_direction = strtolower((string) $this->input->get('category_direction', TRUE)) === 'desc' ? 'desc' : 'asc';
        $channel_search = trim((string) $this->input->get('channel_search', TRUE));
        $channel_type = $this->validated_filter('channel_type', array('basic495', 'basicplus', 'addons', 'otherpackage'));
        $channel_plan_product_type = (int) $this->input->get('channel_plan');
        if (!in_array($channel_plan_product_type, array(1, 2, 3, 4), true)) $channel_plan_product_type = null;
        if ($category_id && $channel_plan_product_type !== null) {
            $selected_category = $this->content_admin->channel_category_find($category_id);
            if (!$selected_category || (int) $selected_category->Product_type !== $channel_plan_product_type) $category_id = 0;
        }

        $category_total = $this->content_admin->channel_categories_count($category_search, $category_product_type);
        $category_query = array(
            'view' => 'categories',
            'category_search' => $category_search,
            'category_product_type' => $category_product_type,
            'category_sort' => $category_sort,
            'category_direction' => $category_direction,
        );
        $category_pagination = $this->pagination_state($category_total, 'admin/channels', $category_query, 'channel categories', 'category_page', 'category_per_page');

        $total_items = $this->content_admin->channels_count($category_id ?: null, $channel_search, $channel_type, $channel_plan_product_type);
        $channel_query = array(
            'view' => 'channels',
            'category' => $category_id ?: '',
            'channel_search' => $channel_search,
            'channel_type' => $channel_type,
            'channel_plan' => $channel_plan_product_type,
        );
        $pagination = $this->pagination_state($total_items, 'admin/channels', $channel_query, 'channels');

        $this->render('channels', array(
            'page_title' => 'Channel Lineup',
            'page_actions' => array(array(
                'label' => $requested_view === 'categories' ? 'Add category' : 'Add channel',
                'drawer' => $requested_view === 'categories' ? 'channel-category-editor' : 'channel-editor',
                'icon' => 'plus',
                'primary' => true,
            )),
            'active_view' => $requested_view,
            'categories' => $this->content_admin->channel_categories_paginated($category_pagination['per_page'], $category_pagination['offset'], $category_search, $category_product_type, $category_sort, $category_direction),
            'category_options' => $this->content_admin->channel_categories_all(),
            'category_search' => $category_search,
            'category_product_type' => $category_product_type,
            'category_sort' => $category_sort,
            'category_direction' => $category_direction,
            'category_pagination' => $category_pagination,
            'selected_category_id' => $category_id,
            'editing_category' => $edit_category_id ? $this->content_admin->channel_category_find($edit_category_id) : null,
            'managing_category' => $managing_category,
            'managed_channels' => $managing_category ? $this->content_admin->channels_all($managing_category->ID) : array(),
            'channel_number_reservations' => $this->content_admin->channel_number_reservations(),
            'show_channel_editor' => (bool) ($editing_channel || $add_channel),
            'items' => $this->content_admin->channels_paginated($pagination['per_page'], $pagination['offset'], $category_id ?: null, $channel_search, $channel_type, $channel_plan_product_type),
            'channel_search' => $channel_search,
            'channel_type' => $channel_type,
            'channel_plan_product_type' => $channel_plan_product_type,
            'total_items' => $total_items,
            'per_page' => $pagination['per_page'],
            'current_page' => $pagination['page'],
            'total_pages' => $pagination['total_pages'],
            'pagination' => $pagination,
            'editing_channel' => $editing_channel,
        ));
    }
    public function channel_category_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing_category = $id ? $this->content_admin->channel_category_find($id) : null;
        if ($id && !$existing_category) show_404();
        $this->form_validation->set_rules('name', 'Category name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('Product_type', 'Product type', 'trim|required|integer');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/channels?view=categories' . ($id ? '&edit_category=' . $id : ''));
        }
        $product_type = max(0, (int) $this->input->post('Product_type'));
        $category_name = strtoupper(trim((string) $this->input->post('name', TRUE)));
        if ($this->content_admin->channel_category_exists_for_product_type($category_name, $product_type, $id)) {
            $this->flash_error('Category ' . $category_name . ' already exists in the selected cable plan.');
            redirect('admin/channels?view=categories' . ($id ? '&edit_category=' . $id : ''));
        }
        $column_no = $existing_category && (int) $existing_category->Product_type === $product_type
            ? max(1, (int) $existing_category->Column_no)
            : $this->content_admin->channel_category_next_column($product_type);
        $saved_category_id = $this->content_admin->channel_category_save($id, array(
            'name' => $category_name,
            'Product_type' => $product_type,
            'Column_no' => $column_no,
        ));
        if (!$saved_category_id) {
            $this->flash_error('The channel category could not be saved.');
            redirect('admin/channels?view=categories' . ($id ? '&edit_category=' . $id : ''));
        }
        $this->flash_success($id ? 'Channel category updated.' : 'Channel category added.');
        redirect('admin/channels?view=categories&manage_channels=' . $saved_category_id);
    }

    public function channel_category_delete($id)
    {
        $this->require_post();
        $item = $this->content_admin->channel_category_find($id);
        if (!$item) show_404();
        if ($this->content_admin->channel_count_for_category($id) > 0) {
            $this->flash_error('This category still contains channels. Move or delete those channels first.');
            redirect('admin/channels?view=channels&category=' . (int) $id);
        }
        $this->content_admin->channel_category_delete($id);
        $this->flash_success('Channel category deleted.');
        redirect('admin/channels');
    }

    public function channel_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing_channel = $id ? $this->content_admin->channel_find($id) : null;
        if ($id && !$existing_channel) show_404();
        $category = (int) $this->input->post('category');
        $return_page = max(1, (int) $this->input->post('return_page'));
        $return_view = $this->input->post('return_view', TRUE) === 'categories' ? 'categories' : 'channels';
        $manage_category_id = (int) $this->input->post('manage_channels');
        // A channel opened from a category manager always belongs to that category.
        // Do not rely on a second editable pair of plan/category fields in that flow.
        if ($manage_category_id) $category = $manage_category_id;
        $return_url = 'admin/channels?view=' . $return_view;
        if ($manage_category_id) $return_url .= '&manage_channels=' . $manage_category_id;
        elseif ($category) $return_url .= '&category=' . $category;
        $return_url .= '&page=' . $return_page;
        $category_record = $this->content_admin->channel_category_find($category);
        if (!$category_record) {
            $this->flash_error('Please select a valid channel category.');
            redirect($return_url . ($id ? '&edit_channel=' . $id : '&add_channel=1'));
        }
        if ($manage_category_id && $category !== $manage_category_id) {
            $this->flash_error('Channels opened from a category must remain in that category.');
            redirect($return_url . ($id ? '&edit_channel=' . $id : '&add_channel=1'));
        }
        $category_plan_type = $manage_category_id
            ? (int) $category_record->Product_type
            : (int) $this->input->post('category_plan_type');
        if (!in_array($category_plan_type, array(1, 2, 3, 4), true) || (int) $category_record->Product_type !== $category_plan_type) {
            $this->flash_error('Please select a category that belongs to the selected plan type.');
            redirect($return_url . ($id ? '&edit_channel=' . $id : '&add_channel=1'));
        }
        $this->form_validation->set_rules('channel_no', 'Channel number', 'trim|required|integer');
        $this->form_validation->set_rules('name', 'Channel name', 'trim|required');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect($return_url . ($id ? '&edit_channel=' . $id : '&add_channel=1'));
        }
        $channel_no = (int) $this->input->post('channel_no');
        if ($channel_no < 0 || $channel_no > 999) {
            $this->flash_error('Channel number must be between 000 and 999.');
            redirect($return_url . ($id ? '&edit_channel=' . $id : '&add_channel=1'));
        }
        $plan_labels = array(1 => 'Basic 495', 2 => 'Basic Plus', 3 => 'Legacy / other', 4 => 'Basic Lite');
        $plan_label = isset($plan_labels[(int) $category_record->Product_type]) ? $plan_labels[(int) $category_record->Product_type] : 'selected';
        if ($this->content_admin->channel_number_exists_for_product_type($channel_no, (int) $category_record->Product_type, $id)) {
            $this->flash_error('Channel ' . str_pad((string) $channel_no, 3, '0', STR_PAD_LEFT) . ' is already assigned to the ' . $plan_label . ' plan.');
            redirect($return_url . ($id ? '&edit_channel=' . $id : '&add_channel=1'));
        }
        $navlink = trim((string) $this->input->post('navlink', TRUE));
        if ($navlink !== '' && !$this->is_safe_http_url($navlink)) {
            $this->flash_error('Channel website link must be a valid http:// or https:// URL.');
            redirect($return_url . ($id ? '&edit_channel=' . $id : '&add_channel=1'));
        }
        // channel_type is a legacy/internal field. The public lineup uses the category's Product_type.
        // Preserve it on edits instead of exposing a second, conflicting plan control.
        $type = $existing_channel && property_exists($existing_channel, 'channel_type') ? $existing_channel->channel_type : 'basic495';
        if ($type !== null && !in_array($type, array('basic495','basicplus','addons','otherpackage'), true)) $type = 'basic495';
        $saved = $this->content_admin->channel_save($id, array(
            'category' => $category,
            'channel_type' => $type,
            'channel_no' => $channel_no,
            'name' => trim(strip_tags((string) $this->input->post('name', FALSE))),
            'navlink' => $navlink,
            'price' => $this->input->post('price') !== null
                ? $this->input->post('price', TRUE)
                : ($existing_channel && isset($existing_channel->price) ? $existing_channel->price : '0.00'),
            'NA_someArea' => $this->input->post('NA_someArea') ? 1 : 0,
            'img' => $this->input->post('img', TRUE),
        ));
        if (!$saved) {
            $this->flash_error('The channel could not be saved. Please try again.');
            redirect($return_url . ($id ? '&edit_channel=' . $id : '&add_channel=1'));
        }
        $this->flash_success($id ? 'Channel updated.' : 'Channel added.');
        redirect('admin/channels?view=categories&manage_channels=' . $category);
    }

    public function channel_delete($id)
    {
        $this->require_post();
        $item = $this->content_admin->channel_find($id);
        if (!$item) show_404();
        $category = (int) $item->category;
        $return_page = max(1, (int) $this->input->get('page'));
        $return_view = $this->input->get('view', TRUE) === 'categories' ? 'categories' : 'channels';
        $manage_category_id = (int) $this->input->get('manage_channels');
        $this->content_admin->channel_delete($id);
        $this->flash_success('Channel deleted.');
        if ($manage_category_id === $category) redirect('admin/channels?view=categories&manage_channels=' . $category . '&page=' . $return_page);
        redirect('admin/channels?view=' . $return_view . '&category=' . $category . '&page=' . $return_page);
    }

    public function package_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->plan_package_find($id) : null;
        if ($id && !$existing) show_404();
        $this->form_validation->set_rules('package_name', 'Internal plan key', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('display_name', 'Plan name', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('service_type', 'Service type', 'trim|required|in_list[cabletv,bundle,internet]');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/catalog' . ($id ? '?edit_package=' . $id : ''));
        }
        $type = $this->input->post('service_type');
        if (!in_array($type, array('cabletv','bundle','internet',''), true)) $type = '';
        $package_name = trim((string) $this->input->post('package_name', TRUE));
        $plan_family = trim((string) $this->input->post('plan_family', TRUE));
        $technology = trim((string) $this->input->post('technology', TRUE));
        $feature_lines = preg_split('/\r\n|\r|\n/', (string) $this->input->post('features', FALSE));
        $feature_lines = array_values(array_filter(array_map('trim', $feature_lines), function ($line) { return $line !== ''; }));
        $speeds = $this->input->post('tier_speed');
        $prices = $this->input->post('tier_price');
        $popular_tiers = $this->input->post('tier_popular');
        $tier_display = $this->input->post('tier_display');
        $tiers = array();
        $popular_assigned = false;
        foreach (is_array($speeds) ? $speeds : array() as $index => $speed) {
            $speed = (int) $speed;
            $price = isset($prices[$index]) ? (float) $prices[$index] : 0;
            if ($speed <= 0 || $price <= 0) continue;
            $is_popular = is_array($popular_tiers) && !empty($popular_tiers[$index]) && !$popular_assigned;
            if ($is_popular) $popular_assigned = true;
            $tiers[] = array('speed_mbps' => $speed, 'monthly_price' => $price, 'badge' => $is_popular ? 'Most Popular' : '', 'display' => is_array($tier_display) && !empty($tier_display[$index]) ? 1 : 0, 'display_order' => count($tiers));
        }
        if (($type === 'bundle' || $type === 'internet') && (!in_array($plan_family, array('supercharged', 'turbocharged'), true) || !in_array($technology, array('iblaze', 'fiberlink'), true) || !$tiers)) {
            $this->flash_error('Internet and bundle packages need a family, technology, and at least one speed and price tier.');
            redirect('admin/catalog' . ($id ? '?edit_package=' . $id : ''));
        }
        if (!$feature_lines) {
            $this->flash_error('Add at least one public plan feature before saving.');
            redirect('admin/catalog' . ($id ? '?edit_package=' . $id : ''));
        }
        if ($this->admin_identity_changed($existing, array('package_key' => $package_name))
            && $this->content_admin->plan_package_key_exists($package_name, $id)) {
            $this->flash_error('This package key is already in use.');
            redirect('admin/catalog' . ($id ? '?edit_package=' . $id : ''));
        }
        $data = array(
            'package_key' => $package_name,
            'service_type' => $type,
        );
        $optional = array(
            'display_name' => trim((string)$this->input->post('display_name', TRUE)),
            'plan_family' => $plan_family,
            'technology' => $technology,
            // The TV package is retained for legacy plan links; it is no longer edited in the streamlined builder.
            'tv_package' => $this->input->post('tv_package') !== null
                ? trim((string) $this->input->post('tv_package', TRUE))
                : ($existing && isset($existing->tv_package) ? (string) $existing->tv_package : ''),
            'monthly_price' => $type === 'cabletv' && trim((string)$this->input->post('cable_price', TRUE)) !== '' ? (float)$this->input->post('cable_price') : null,
            'description' => (string)$this->input->post('description', FALSE),
            'features' => implode("\n", $feature_lines),
            'badge' => $this->input->post('badge') !== null
                ? trim((string) $this->input->post('badge', TRUE))
                : ($existing && isset($existing->badge) ? (string) $existing->badge : ''),
            'display' => $this->input->post('publish_action') === 'draft' ? 0 : 1,
            'display_order' => $this->input->post('display_order') !== null
                ? (int) $this->input->post('display_order')
                : ($existing && isset($existing->display_order) ? (int) $existing->display_order : 0),
        );
        foreach ($optional as $field => $value) $data[$field] = $value;
        $saved_id = $this->content_admin->plan_package_save($id, $data);
        if (!$saved_id || !$this->content_admin->plan_package_save_tiers($saved_id, $tiers)) {
            $this->flash_error('The plan package could not be saved.');
            redirect('admin/catalog' . ($id ? '?edit_package=' . $id : ''));
        }
        $this->flash_success($id ? 'Plan updated.' : 'Plan added.');
        redirect('admin/catalog');
    }

    public function cabletv_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->cabletv_find($id) : null;
        if ($id && !$existing) show_404();
        $this->form_validation->set_rules('Product_type', 'Product type', 'trim|required|integer');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/catalog' . ($id ? '?edit_flyer=' . $id : ''));
        }
        $product_type = max(0, (int) $this->input->post('Product_type'));
        if ($this->admin_identity_changed($existing, array('Product_type' => $product_type))
            && $this->content_admin->cabletv_plan_exists($product_type, $id)) {
            $this->flash_error('A Cable TV flyer already exists for this cable plan. Edit that flyer instead.');
            redirect('admin/catalog' . ($id ? '?edit_flyer=' . $id : ''));
        }
        $image = $existing ? $existing->img_name_bg : '';
        if (!empty($_FILES['flyer_image']['name'])) {
            $image = $this->save_upload('flyer_image', 'assets/img/cabletv/', 'gif|jpg|jpeg|png', 10000, $image);
            if ($image === false) return $this->redirect_upload_error('admin/catalog', 0);
        } elseif (!$id && $image === '') {
            $this->flash_error('Cable TV flyer image is required.');
            redirect('admin/catalog');
        }
        $this->content_admin->cabletv_save($id, array(
            'Product_type' => $product_type,
            'img_name_bg' => $image,
            'display' => $this->input->post('display') ? 1 : 0,
        ));
        $this->flash_success($id ? 'Cable TV flyer updated.' : 'Cable TV flyer added.');
        redirect('admin/catalog');
    }

    public function cabletv_toggle($id)
    {
        $this->require_post();
        $item = $this->content_admin->cabletv_find($id);
        if (!$item) show_404();
        $this->content_admin->cabletv_save($id, array('display' => $item->display ? 0 : 1));
        $this->flash_success('Cable TV flyer visibility updated.');
        redirect('admin/catalog');
    }

    public function payment_partners()
    {
        $edit_id = (int) $this->input->get('edit');
        $adding = $this->input->get('add') === '1';
        $search = trim((string) $this->input->get('search', TRUE));
        $category = $this->validated_filter('category', array('bank', 'payment-center', 'e-wallet', 'other'));
        $status = $this->validated_filter('status', array('live', 'hidden'));
        $total = $this->content_admin->payment_partners_count($search, $category, $status);
        $pagination = $this->pagination_state($total, 'admin/payment-partners', array('search' => $search, 'category' => $category, 'status' => $status), 'payment facilities');

        // Payment facilities are primarily managed as a visual grid. Show the
        // full current Cablelink set by default instead of splitting the cards
        // across multiple pages. The standard per-page selector still works.
        if (!$this->input->get('per_page')) {
            $pagination['per_page'] = 50;
            $pagination['total_pages'] = max(1, (int) ceil($total / 50));
            $pagination['page'] = min($pagination['page'], $pagination['total_pages']);
            $pagination['offset'] = ($pagination['page'] - 1) * 50;
            $pagination['query']['per_page'] = 50;
        }

        $editing = $edit_id ? $this->content_admin->payment_partner_find($edit_id) : null;
        $editing_sections = $editing ? $this->content_admin->payment_partner_instruction_sections($edit_id) : array();
        if ($editing && !$editing_sections) {
            $editing_sections = payment_instruction_sections_from_content($editing->instructions);
        }
        if (!$editing_sections) $editing_sections = array();

        $this->render('payment_partners', array(
            'page_title' => 'Payment Facilities',
            'items' => $this->content_admin->payment_partners_paginated($pagination['per_page'], $pagination['offset'], $search, $category, $status),
            'editing' => $editing,
            'adding' => $adding,
            'editing_sections' => $editing_sections,
            'search' => $search,
            'category_filter' => $category,
            'status_filter' => $status,
            'pagination' => $pagination,
        ));
    }
    public function payment_partner_save()
    {
        $this->require_post();
        $id = (int) $this->input->post('id');
        $existing = $id ? $this->content_admin->payment_partner_find($id) : null;
        if ($id && !$existing) show_404();
        $this->form_validation->set_rules('name', 'Partner name', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('slug', 'Slug', 'trim|required|max_length[150]|alpha_dash');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/payment-partners' . ($id ? '?edit=' . $id : ''));
        }
        $slug = trim((string) $this->input->post('slug', TRUE));
        if ($this->admin_identity_changed($existing, array('slug' => $slug))
            && $this->content_admin->payment_partner_slug_exists($slug, $id)) {
            $this->flash_error('This payment facility slug is already in use. Choose a different slug.');
            redirect('admin/payment-partners' . ($id ? '?edit=' . $id : ''));
        }
        $logo = $existing ? (string) $existing->logo : '';
        if (!empty($_FILES['logo_file']['name'])) {
            $logo = $this->save_upload('logo_file', 'assets/modern/remittance/', 'gif|jpg|jpeg|png|webp|svg', 5000, $logo);
            if ($logo === false) return $this->redirect_upload_error('admin/payment-partners', $id);
            $logo = 'remittance/' . $logo;
        } elseif (trim((string)$this->input->post('logo', TRUE)) !== '') {
            $logo = trim((string)$this->input->post('logo', TRUE));
        }
        $category = trim((string)$this->input->post('category', TRUE));
        if (!in_array($category, array('bank','payment-center','e-wallet','other'), true)) $category = 'payment-center';

        $posted_sections = $this->input->post('payment_sections', FALSE);
        $normalized_sections = payment_instruction_normalize_sections(is_array($posted_sections) ? $posted_sections : array());
        if ($normalized_sections === false) {
            $this->flash_error('Add at least one instruction, with an instruction heading and instruction text for each one.');
            redirect('admin/payment-partners' . ($id ? '?edit=' . $id : '?add=1'));
        }
        $display_order = $existing ? (int) $existing->display_order : $this->content_admin->payment_partner_next_display_order();

        $saved = $this->content_admin->payment_partner_save_with_sections($id, array(
            'name' => trim((string)$this->input->post('name', TRUE)),
            'slug' => $slug,
            'category' => $category,
            'logo' => $logo,
            'url' => trim((string)$this->input->post('url', TRUE)),
            'display' => $this->input->post('display') ? 1 : 0,
            // Ordering is intentionally no longer exposed in the client editor.
            // Keep current ordering for existing records and append new records.
            'display_order' => $display_order,
        ), $normalized_sections);
        if (!$saved) {
            $this->flash_error('The payment facility could not be saved. Please try again.');
            redirect('admin/payment-partners' . ($id ? '?edit=' . $id : ''));
        }
        $this->flash_success($id ? 'Payment facility updated.' : 'Payment facility added.');
        redirect('admin/payment-partners');
    }

    public function payment_partner_toggle($id)
    {
        $this->require_post();
        $item = $this->content_admin->payment_partner_find($id);
        if (!$item) show_404();
        $this->content_admin->payment_partner_save($id, array('display' => $item->display ? 0 : 1));
        $this->flash_success('Payment facility visibility updated.');
        redirect('admin/payment-partners');
    }

    public function payment_partner_reorder()
    {
        $this->require_post();
        $order = $this->input->post('order');
        $saved = is_array($order) && $this->content_admin->payment_partner_reorder($order);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'success' => (bool) $saved,
                'message' => $saved ? 'Payment facility order saved.' : 'Unable to save the payment facility order. Refresh and try again.',
            )));
    }

    public function payment_partner_delete($id)
    {
        $this->require_post();
        if (!$this->content_admin->payment_partner_find($id)) show_404();
        $this->content_admin->payment_partner_delete($id);
        $this->flash_success('Payment facility deleted.');
        redirect('admin/payment-partners');
    }

    public function service_areas()
    {
        $edit_id = (int) $this->input->get('edit');
        $editing = $edit_id ? $this->content_admin->service_area_find($edit_id) : null;
        $search = trim((string) $this->input->get('search', TRUE));
        $dwelling = $this->validated_filter('dwelling', array('all', 'sdu', 'mdu'));
        $status = $this->validated_filter('status', array('live', 'hidden'));
        $total = $this->content_admin->service_areas_count($search, $dwelling, $status);
        $pagination = $this->pagination_state($total, 'admin/service-areas', array('search' => $search, 'dwelling' => $dwelling, 'status' => $status), 'service areas');
        $this->render('service_areas', array(
            'page_title' => 'Service Areas',
            'items' => $this->content_admin->service_areas_paginated($pagination['per_page'], $pagination['offset'], $search, $dwelling, $status),
            'editing' => $editing,
            'search' => $search,
            'dwelling_filter' => $dwelling,
            'status_filter' => $status,
            'pagination' => $pagination,
        ));
    }
    public function service_area_save()
    {
        $this->require_post();
        $id = (int)$this->input->post('id');
        $existing = $id ? $this->content_admin->service_area_find($id) : null;
        if ($id && !$existing) show_404();
        $this->form_validation->set_rules('name', 'Area name', 'trim|required|max_length[100]');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            redirect('admin/service-areas' . ($id ? '?edit=' . $id : ''));
        }
        $area_name = trim((string)$this->input->post('name', TRUE));
        if ($this->admin_identity_changed($existing, array('name' => $area_name))
            && $this->content_admin->service_area_name_exists($area_name, $id)) {
            $this->flash_error('A service area with this name already exists.');
            redirect('admin/service-areas' . ($id ? '?edit=' . $id : ''));
        }
        $dwelling = (string)$this->input->post('dwelling_type');
        if (!in_array($dwelling, array('all','sdu','mdu'), true)) $dwelling = 'all';
        // Keep the legacy rate scope when editing; it is no longer managed in this editor.
        $rate = $existing && isset($existing->type_of_new_rate) ? (string) $existing->type_of_new_rate : 'entire';
        $data = array(
            'name' => $area_name,
            'dwelling_type' => $dwelling,
            'type_of_new_rate' => $rate,
        );
        foreach (array('region_name','latitude','longitude','display_order') as $f) {
            if ($this->db->field_exists($f, 'areas')) $data[$f] = trim((string)$this->input->post($f, TRUE));
        }
        if ($this->db->field_exists('coverage_radius', 'areas')) {
            $radius = (int) $this->input->post('coverage_radius');
            $data['coverage_radius'] = max(1000, min(20000, $radius ?: 4500));
        }
        foreach (array('iblaze_available','fiberlink_available','display') as $f) {
            if ($this->db->field_exists($f, 'areas')) $data[$f] = $this->input->post($f) ? 1 : 0;
        }
        $this->content_admin->service_area_save($id, $data);
        $this->flash_success($id ? 'Service area updated.' : 'Service area added.');
        redirect('admin/service-areas');
    }

    public function service_area_toggle($id)
    {
        $this->require_post();
        $item = $this->content_admin->service_area_find($id);
        if (!$item) show_404();
        if (!$this->db->field_exists('display', 'areas')) {
            $this->flash_error('Run the CMS migration before using service-area visibility.');
        } else {
            $this->content_admin->service_area_save($id, array('display' => !empty($item->display) ? 0 : 1));
            $this->flash_success('Service area visibility updated.');
        }
        redirect('admin/service-areas');
    }

    public function privacy()
    {
        $editing = $this->content_admin->cms_page_find('privacy_notice');
        $content = $editing ? (string)$editing->content : '';
        if ($editing && isset($editing->title)) {
            $editing->title = $this->repair_privacy_mojibake((string)$editing->title);
        }
        $this->render('privacy', array(
            'page_title' => 'Privacy Notice Visual Editor',
            'editing' => $editing,
            'privacy_sections' => $this->privacy_sections_from_content($content),
            'privacy_seal_image' => $this->privacy_seal_from_content($content),
        ));
    }

    public function privacy_save()
    {
        $this->require_post();
        $this->form_validation->set_rules('title', 'Page title', 'trim|required|max_length[255]');
        if (!$this->form_validation->run()) {
            $this->flash_error(validation_errors(' ', ' '));
            $this->redirect_after_post('admin/privacy');
        }

        $posted_sections = $this->input->post('sections', FALSE);
        if (!is_array($posted_sections) || !$posted_sections) {
            $this->flash_error('Add at least one Privacy Notice section before saving.');
            $this->redirect_after_post('admin/privacy');
        }

        $existing_page = $this->content_admin->cms_page_find('privacy_notice');
        $existing_content = $existing_page ? (string)$existing_page->content : '';
        $default_seal = 'assets/modern/images/privacypolicy/dpseal_2024.png';
        $seal_image = $this->privacy_seal_from_content($existing_content);
        $posted_seal = $this->sanitize_privacy_seal_path((string)$this->input->post('seal_image', TRUE));
        if ($posted_seal !== '') $seal_image = $posted_seal;
        if ($this->input->post('seal_image_reset')) $seal_image = $default_seal;

        if (!empty($_FILES['seal_image_file']['name'])) {
            $uploaded_seal = $this->save_upload(
                'seal_image_file',
                'assets/modern/images/privacypolicy/',
                'jpg|jpeg|png',
                8000
            );
            if ($uploaded_seal === false) {
                $this->redirect_after_post('admin/privacy');
            }
            $seal_image = 'assets/modern/images/privacypolicy/' . $uploaded_seal;
        }

        $allowed_types = array('intro', 'content', 'contact');
        $allowed_icons = array('document', 'balance', 'person', 'clipboard', 'shield', 'lock', 'archive', 'mail');
        $sections = array();
        $intro_found = false;

        foreach ($posted_sections as $row) {
            if (!is_array($row)) continue;

            $title = $this->repair_privacy_mojibake(trim(strip_tags(isset($row['title']) ? (string)$row['title'] : '')));
            if ($title === '') {
                $this->flash_error('Every Privacy Notice section needs a title.');
                $this->redirect_after_post('admin/privacy');
            }
            if (function_exists('mb_substr')) $title = mb_substr($title, 0, 255, 'UTF-8');
            else $title = substr($title, 0, 255);

            $type = isset($row['section_type']) ? (string)$row['section_type'] : 'content';
            if (!in_array($type, $allowed_types, true)) $type = 'content';
            if ($type === 'intro') {
                if ($intro_found) $type = 'content';
                else $intro_found = true;
            }

            $icon = isset($row['icon']) ? (string)$row['icon'] : 'document';
            if (!in_array($icon, $allowed_icons, true)) $icon = 'document';

            $content_html = $this->sanitize_privacy_html($this->repair_privacy_mojibake(isset($row['content']) ? (string)$row['content'] : ''));
            $contact_fields = null;

            if ($type === 'contact') {
                $fallback_contact = $this->privacy_contact_fields_from_html($content_html);
                $contact_fields = array(
                    'corporation_name' => $this->privacy_contact_value(isset($row['contact_name']) ? $row['contact_name'] : $fallback_contact['corporation_name']),
                    'office_address' => $this->privacy_contact_value(isset($row['contact_address']) ? $row['contact_address'] : $fallback_contact['office_address']),
                    'contact_number' => $this->privacy_contact_value(isset($row['contact_number']) ? $row['contact_number'] : $fallback_contact['contact_number']),
                    'dpo_email' => $this->privacy_contact_value(isset($row['contact_email']) ? $row['contact_email'] : $fallback_contact['dpo_email']),
                    'note' => $this->privacy_contact_value(isset($row['contact_note']) ? $row['contact_note'] : $fallback_contact['note']),
                );

                // Keep a canonical HTML copy for backwards compatibility, but
                // store the editable values separately so the field labels can
                // never be changed by the CMS user.
                $content_html = $this->privacy_contact_fields_to_html($contact_fields);
            }

            $section_row = array(
                'section_type' => $type,
                'icon' => $icon,
                'title' => $title,
                'content' => $content_html,
                'display' => !empty($row['display']) ? 1 : 0,
            );
            if ($contact_fields !== null) $section_row['contact_fields'] = $contact_fields;
            $sections[] = $section_row;
        }

        if (!$sections) {
            $this->flash_error('Add at least one Privacy Notice section before saving.');
            $this->redirect_after_post('admin/privacy');
        }
        if (!$intro_found) $sections[0]['section_type'] = 'intro';

        $content = json_encode(array(
            'schema' => 'privacy_sections_v1',
            'seal_image' => $seal_image,
            'sections' => $sections,
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($content === false) {
            $this->flash_error('The Privacy Notice content could not be encoded. Please remove unsupported characters and try again.');
            $this->redirect_after_post('admin/privacy');
        }

        // Preserve the old one-piece HTML the first time it is converted to
        // structured JSON. This is only a local rollback copy; future saves use
        // the normal cms_pages record.
        if ($existing_page && trim((string)$existing_page->content) !== '') {
            $existing_decoded = json_decode((string)$existing_page->content, true);
            $already_structured = is_array($existing_decoded) && isset($existing_decoded['schema']) && $existing_decoded['schema'] === 'privacy_sections_v1';
            if (!$already_structured) {
                @file_put_contents(
                    APPPATH . 'logs/privacy_notice_legacy_backup_' . date('Ymd_His') . '.html',
                    (string)$existing_page->content,
                    LOCK_EX
                );
            }
        }

        $saved = $this->content_admin->cms_page_save('privacy_notice', array(
            'title' => $this->repair_privacy_mojibake(trim((string)$this->input->post('title', TRUE))),
            'content' => $content,
            'display' => $this->input->post('display') ? 1 : 0,
        ));
        if (!$saved) {
            $this->flash_error('The Privacy Notice could not be saved.');
            $this->redirect_after_post('admin/privacy');
        }

        $this->flash_success('Privacy Notice updated.');
        $this->redirect_after_post('admin/privacy');
    }

    public function catalog()
    {
        $package_id = (int) $this->input->get('edit_package');
        $package_duplicate = $this->input->get('duplicate') === '1';
        $new_plan_type = $this->validated_filter('add_plan', array('bundle', 'cabletv'));
        $plan_template = $this->validated_filter('plan_template', array('super-iblaze', 'super-fiberlink', 'turbo-iblaze', 'turbo-fiberlink'));
        if ($new_plan_type !== 'bundle') $plan_template = '';
        $search = trim((string) $this->input->get('search', TRUE));
        $service_type = $this->validated_filter('service_type', array('cabletv', 'bundle', 'internet'));
        $status = $this->validated_filter('status', array('live', 'hidden'));
        $total = $this->content_admin->packages_count($search, $service_type, $status);
        $plan_dashboard_counts = array(
            'all' => $this->content_admin->packages_count(),
            'bundle' => $this->content_admin->packages_count('', 'bundle'),
            'cabletv' => $this->content_admin->packages_count('', 'cabletv'),
            'hidden' => $this->content_admin->packages_count('', '', 'hidden'),
        );
        $pagination = $this->pagination_state($total, 'admin/catalog', array('search' => $search, 'service_type' => $service_type, 'status' => $status), 'plans', 'package_page', 'package_per_page');
        $package_editing = $package_id ? $this->content_admin->plan_package_find($package_id) : null;
        $package_tier_source_id = $package_editing ? (int) $package_editing->ID : 0;
        if ($package_duplicate && $package_editing) {
            $package_editing = clone $package_editing;
            $package_editing->ID = 0;
            $package_editing->package_key = '';
            $package_editing->display_name = 'Copy of ' . trim((string) $package_editing->display_name);
            $package_editing->display = 0;
        }
        $this->render('catalog', array(
            'page_title' => 'Plans & Cable TV Data',
            'packages' => $this->content_admin->packages_paginated($pagination['per_page'], $pagination['offset'], $search, $service_type, $status),
            'package_editing' => $package_editing,
            'package_tiers' => $package_tier_source_id ? $this->content_admin->plan_package_tiers($package_tier_source_id) : array(),
            'package_duplicating' => $package_duplicate && (bool) $package_editing,
            'new_plan_type' => $new_plan_type,
            'plan_template' => $plan_template,
            'package_search' => $search,
            'service_type_filter' => $service_type,
            'status_filter' => $status,
            'package_pagination' => $pagination,
            'plan_dashboard_counts' => $plan_dashboard_counts,
        ));
    }
    private function validated_filter($name, array $allowed)
    {
        $value = trim((string) $this->input->get($name, TRUE));
        return in_array($value, $allowed, true) ? $value : '';
    }

    private function pagination_state($total, $route, array $query, $label, $page_param = 'page', $per_page_param = 'per_page')
    {
        $per_page = (int) $this->input->get($per_page_param);
        if (!in_array($per_page, array(10, 20, 25, 50), true)) $per_page = 20;
        $total = max(0, (int) $total);
        $total_pages = max(1, (int) ceil($total / $per_page));
        $page = min(max(1, (int) $this->input->get($page_param)), $total_pages);
        foreach ($query as $key => $value) {
            if ($value === '' || $value === null || $value === 0) unset($query[$key]);
        }
        $query[$per_page_param] = $per_page;
        return array(
            'total' => $total,
            'page' => $page,
            'per_page' => $per_page,
            'total_pages' => $total_pages,
            'offset' => ($page - 1) * $per_page,
            'base_url' => site_url($route),
            'query' => $query,
            'label' => $label,
            'page_param' => $page_param,
            'per_page_param' => $per_page_param,
        );
    }

    private function render($page, array $data)
    {
        $descriptions = array(
            'dashboard' => 'Monitor Cablelink website content and jump into each publishing workflow.',
            'carousel' => 'Manage homepage slides, ordering, responsive artwork and visibility.',
            'promos' => 'Publish promotions and maintain their supporting mechanics.',
            'tvc' => 'Manage Cablelink commercial videos without loading every MP4 in the list.',
            'offices' => 'Maintain branch, payment-center and contact information.',
            'careers' => 'Publish vacancies and manage their detailed requirements.',
            'troubleshooting' => 'Maintain support guides, PDFs and video references.',
            'applications' => 'Review website applications, customer uploads and workflow status.',
            'faq' => 'Organize subscriber and non-subscriber questions and answers.',
            'advisories' => 'Publish customer notices and their detail paragraphs.',
            'channels' => 'Manage channel categories and the paginated Cablelink lineup.',
            'catalog' => 'Maintain internet bundles and Cable TV plans.',
            'payment_partners' => 'Visually edit payment facilities, payment types, instructions, links and visibility.',
            'service_areas' => 'Maintain coverage areas and service availability.',
            'privacy' => 'Edit the Privacy Notice displayed by the modern public website.',
        );
        $actions = array(
            'carousel' => array(array('label' => 'Add slide', 'drawer' => 'carousel-editor', 'icon' => 'plus', 'primary' => true)),
            'promos' => array(array('label' => 'Add promotion', 'drawer' => 'promo-editor', 'icon' => 'plus', 'primary' => true)),
            'tvc' => array(array('label' => 'Add TVC', 'drawer' => 'tvc-editor', 'icon' => 'plus', 'primary' => true)),
            'offices' => array(array('label' => 'Add office', 'drawer' => 'office-editor', 'icon' => 'plus', 'primary' => true)),
            'careers' => array(array('label' => 'Add vacancy', 'drawer' => 'career-editor', 'icon' => 'plus', 'primary' => true)),
            'troubleshooting' => array(array('label' => 'Add guide', 'drawer' => 'troubleshooting-editor', 'icon' => 'plus', 'primary' => true)),
            'faq' => array(array('label' => 'Add FAQ topic', 'drawer' => 'faq-editor', 'icon' => 'plus', 'primary' => true)),
            'advisories' => array(array('label' => 'Add advisory', 'drawer' => 'advisory-editor', 'icon' => 'plus', 'primary' => true)),
            'channels' => array(array('label' => 'Add category', 'drawer' => 'channel-category-editor', 'icon' => 'plus'), array('label' => 'Add channel', 'drawer' => 'channel-editor', 'icon' => 'plus', 'primary' => true)),
            'catalog' => array(array('label' => 'Add plan', 'drawer' => 'plan-type-picker', 'icon' => 'plus', 'primary' => true)),
            'payment_partners' => array(array('label' => 'Add facility', 'url' => site_url('admin/payment-partners') . '?add=1', 'icon' => 'plus', 'primary' => true)),
            'service_areas' => array(array('label' => 'Add service area', 'drawer' => 'service-area-editor', 'icon' => 'plus', 'primary' => true)),
            'privacy' => array(),
        );
        $data['page_description'] = isset($data['page_description']) ? $data['page_description'] : (isset($descriptions[$page]) ? $descriptions[$page] : 'Manage Cablelink website content.');
        $data['page_actions'] = isset($data['page_actions']) ? $data['page_actions'] : (isset($actions[$page]) ? $actions[$page] : array());
        $data['content_view'] = 'modern_admin/pages/' . $page;
        $data['admin_username'] = $this->authenticated_username();
        $this->load->view('modern_admin/template', $data);
    }
    private function authenticated_username()
    {
        $session_user = (string) $this->session->userdata('admin_username');
        if ($this->session->userdata('admin_logged_in') && $session_user !== '') {
            return $session_user;
        }

        $cookie_name = 'cablelink_admin_auth';
        $token = isset($_COOKIE[$cookie_name]) ? (string) $_COOKIE[$cookie_name] : '';
        if ($token === '' || strpos($token, '.') === false) {
            return false;
        }

        list($encoded_payload, $provided_signature) = explode('.', $token, 2);
        $secret = (string) $this->config->item('encryption_key');
        if ($secret === '') {
            return false;
        }

        $expected_signature = hash_hmac('sha256', $encoded_payload, $secret);
        if (!hash_equals($expected_signature, $provided_signature)) {
            return false;
        }

        $decoded = $this->base64url_decode($encoded_payload);
        $payload = json_decode($decoded, true);
        if (!is_array($payload) || empty($payload['u']) || empty($payload['e'])) {
            return false;
        }
        if ((int) $payload['e'] < time()) {
            $this->clear_auth_cookie();
            return false;
        }

        $username = (string) $payload['u'];
        if (!$this->content_admin->admin_username_exists($username)) {
            $this->clear_auth_cookie();
            return false;
        }

        return $username;
    }

    private function set_auth_cookie($username)
    {
        $secret = (string) $this->config->item('encryption_key');
        if ($secret === '') {
            return false;
        }

        $payload = json_encode(array(
            'u' => (string) $username,
            'e' => time() + 7200,
        ));
        $encoded_payload = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
        $signature = hash_hmac('sha256', $encoded_payload, $secret);
        $token = $encoded_payload . '.' . $signature;

        $secure = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off');
        return setcookie('cablelink_admin_auth', $token, array(
            'expires' => time() + 7200,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ));
    }

    private function clear_auth_cookie()
    {
        $secure = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off');
        setcookie('cablelink_admin_auth', '', array(
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ));
        unset($_COOKIE['cablelink_admin_auth']);
    }

    private function base64url_decode($value)
    {
        $value = strtr((string) $value, '-_', '+/');
        $padding = strlen($value) % 4;
        if ($padding) {
            $value .= str_repeat('=', 4 - $padding);
        }
        $decoded = base64_decode($value, true);
        return $decoded === false ? '' : $decoded;
    }

    /**
     * Complete POST/Redirect/GET reliably on legacy CI3/PHP stacks.
     *
     * Normal requests use an explicit HTTP 303 Location redirect. If output has
     * already started somewhere in the legacy application and PHP can no longer
     * send a Location header, render a tiny browser redirect instead of leaving
     * the admin on a blank /save response. The fallback also records where PHP
     * reported that headers were first sent so the underlying legacy output can
     * be cleaned up later.
     */
    private function redirect_after_post($path)
    {
        $url = site_url(ltrim((string) $path, '/'));
        $sent_file = '';
        $sent_line = 0;

        if (!headers_sent($sent_file, $sent_line)) {
            redirect($url, 'location', 303);
        }

        $log_line = date('Y-m-d H:i:s')
            . ' redirect fallback to ' . $url
            . ' - headers already sent at ' . $sent_file . ':' . $sent_line
            . PHP_EOL;
        @file_put_contents(APPPATH . 'logs/redirect-fallback.log', $log_line, FILE_APPEND | LOCK_EX);

        $escaped_url = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        echo '<!doctype html><html><head><meta charset="utf-8">'
            . '<meta http-equiv="refresh" content="0;url=' . $escaped_url . '">'
            . '<title>Redirecting...</title></head><body>'
            . '<p>Saving complete. <a href="' . $escaped_url . '">Continue</a></p>'
            . '<script>window.location.replace(' . json_encode($url) . ');</script>'
            . '</body></html>';
        exit;
    }

    /**
     * Repairs repeated UTF-8/Latin-1/Windows-1252 mojibake without touching
     * clean UTF-8 text. This fixes sequences such as a repeatedly encoded
     * curly apostrophe while preserving normal text like Parañaque.
     */
    private function repair_privacy_mojibake($value)
    {
        $value = (string)$value;
        if ($value === '' || $this->privacy_mojibake_score($value) === 0) return $value;

        $best = $value;
        $best_score = $this->privacy_mojibake_score($best);

        for ($i = 0; $i < 7 && $best_score > 0; $i++) {
            $candidates = array();

            if (function_exists('mb_convert_encoding') && function_exists('mb_check_encoding')) {
                foreach (array('ISO-8859-1', 'Windows-1252') as $target) {
                    $candidate = @mb_convert_encoding($best, $target, 'UTF-8');
                    if (is_string($candidate) && $candidate !== '' && @mb_check_encoding($candidate, 'UTF-8')) {
                        $candidates[] = $candidate;
                    }
                }
            }

            if (function_exists('iconv')) {
                foreach (array('ISO-8859-1', 'Windows-1252') as $target) {
                    $candidate = @iconv('UTF-8', $target . '//IGNORE', $best);
                    if (is_string($candidate) && $candidate !== '' && preg_match('//u', $candidate)) {
                        $candidates[] = $candidate;
                    }
                }
            }

            $improved = false;
            foreach ($candidates as $candidate) {
                $score = $this->privacy_mojibake_score($candidate);
                if ($score < $best_score && strlen($candidate) >= (int)(strlen($best) * 0.45)) {
                    $best = $candidate;
                    $best_score = $score;
                    $improved = true;
                    break;
                }
            }
            if (!$improved) break;
        }

        $best = str_replace(
            array('â€™','â€˜','â€œ','â€','â€“','â€”','â€¦','Â ','Ã±','Ã‘','Ã¡','Ã©','Ã­','Ã³','Ãº','Ã¼','Â'),
            array('’','‘','“','”','–','—','…',' ','ñ','Ñ','á','é','í','ó','ú','ü',''),
            $best
        );
        return $best;
    }

    private function privacy_mojibake_score($value)
    {
        $value = (string)$value;
        $score = 0;
        foreach (array('Ã','Â','â','ð','�') as $marker) {
            $score += substr_count($value, $marker);
        }
        if (preg_match_all('/[\x{0080}-\x{009F}]/u', $value, $matches)) {
            $score += count($matches[0]);
        }
        return $score;
    }

    private function privacy_seal_from_content($content)
    {
        $default = 'assets/modern/images/privacypolicy/dpseal_2024.png';
        $decoded = json_decode(trim((string)$content), true);
        if (!is_array($decoded) || !isset($decoded['schema']) || $decoded['schema'] !== 'privacy_sections_v1') {
            return $default;
        }
        $path = isset($decoded['seal_image']) ? $this->sanitize_privacy_seal_path((string)$decoded['seal_image']) : '';
        return $path !== '' ? $path : $default;
    }

    private function sanitize_privacy_seal_path($path)
    {
        $path = trim(str_replace('\\', '/', (string)$path));
        $path = ltrim($path, '/');
        if ($path === '') return '';

        $prefix = 'assets/modern/images/privacypolicy/';
        if (strpos($path, $prefix) !== 0) return '';
        if (strpos($path, '..') !== false) return '';
        if (!preg_match('/\.(?:jpe?g|png)$/i', $path)) return '';
        return $path;
    }

    /**
     * cms_pages.content used to contain one large HTML document. The modern
     * editor now stores a small JSON document in that same existing column so
     * clients can add, edit, hide, remove and reorder sections without a new
     * CMS table. Legacy HTML is converted to editable sections on first load.
     */
    private function privacy_sections_from_content($content)
    {
        $content = trim((string)$content);
        if ($content !== '') {
            $decoded = json_decode($content, true);
            if (is_array($decoded) && isset($decoded['schema']) && $decoded['schema'] === 'privacy_sections_v1' && isset($decoded['sections']) && is_array($decoded['sections'])) {
                $out = array();
                foreach ($decoded['sections'] as $row) {
                    if (!is_array($row)) continue;
                    $type = isset($row['section_type']) ? (string)$row['section_type'] : 'content';
                    $content_html = $this->repair_privacy_mojibake(isset($row['content']) ? (string)$row['content'] : '');
                    $section = (object) array(
                        'section_type' => $type,
                        'icon' => isset($row['icon']) ? (string)$row['icon'] : 'document',
                        'title' => $this->repair_privacy_mojibake(isset($row['title']) ? (string)$row['title'] : ''),
                        'content' => $content_html,
                        'display' => !empty($row['display']) ? 1 : 0,
                    );
                    if ($type === 'contact') {
                        $section->contact_fields = (object) $this->privacy_contact_fields_from_row($row, $content_html);
                    }
                    $out[] = $section;
                }
                if ($out) return $out;
            }

            $legacy = $this->privacy_sections_from_legacy_html($content);
            if ($legacy) {
                foreach ($legacy as $section) {
                    if (isset($section->section_type) && (string)$section->section_type === 'contact') {
                        $section->contact_fields = (object) $this->privacy_contact_fields_from_html(isset($section->content) ? $section->content : '');
                    }
                }
                return $legacy;
            }
        }

        return array((object) array(
            'section_type' => 'intro',
            'icon' => 'document',
            'title' => 'Your privacy matters to Cablelink',
            'content' => '<p>Add the introductory Privacy Notice content here.</p>',
            'display' => 1,
        ));
    }

    private function privacy_sections_from_legacy_html($html)
    {
        $html = $this->repair_privacy_mojibake((string)$html);
        if (trim($html) === '') return array();
        if (!class_exists('DOMDocument')) return $this->privacy_sections_from_legacy_html_regex($html);

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $loaded = $dom->loadHTML('<!doctype html><html><body><div id="privacy-legacy-root">' . (string)$html . '</div></body></html>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if (!$loaded) return array();

        $xpath = new DOMXPath($dom);
        $sections = array();

        $intro = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' privacy-policy--intro ')]")->item(0);
        if ($intro) {
            $title_node = $xpath->query('.//h2[1]', $intro)->item(0);
            $body_node = $xpath->query('.//header/div[1]', $intro)->item(0);
            if ($body_node) {
                $remove = array();
                foreach ($body_node->childNodes as $child) {
                    if ($child->nodeType !== XML_ELEMENT_NODE) continue;
                    $tag = strtolower($child->nodeName);
                    $class = ' ' . trim((string)$child->getAttribute('class')) . ' ';
                    if ($tag === 'h2' || strpos($class, ' section__tag ') !== false) $remove[] = $child;
                }
                foreach ($remove as $node) $body_node->removeChild($node);
                $sections[] = (object) array(
                    'section_type' => 'intro',
                    'icon' => 'document',
                    'title' => $title_node ? trim((string)$title_node->textContent) : 'Your privacy matters to Cablelink',
                    'content' => trim($this->privacy_dom_inner_html($body_node)),
                    'display' => 1,
                );
            }
        }

        $icon_map = array(
            'privacy-scope' => 'document',
            'privacy-principles' => 'balance',
            'privacy-collection' => 'person',
            'privacy-processing' => 'clipboard',
            'privacy-rights' => 'shield',
            'privacy-care' => 'lock',
            'privacy-security' => 'shield',
            'privacy-modifications' => 'document',
            'privacy-retention' => 'archive',
            'privacy-contact' => 'mail',
        );
        $nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' privacy-policy--details ')]//section");
        foreach ($nodes as $section_node) {
            $title_node = $xpath->query('.//h2[1]', $section_node)->item(0);
            if (!$title_node) continue;
            $title = trim((string)$title_node->textContent);
            $aria = trim((string)$section_node->getAttribute('aria-labelledby'));
            $class = ' ' . trim((string)$section_node->getAttribute('class')) . ' ';
            $type = strpos($class, ' privacy-policy__contact ') !== false ? 'contact' : 'content';
            $icon = isset($icon_map[$aria]) ? $icon_map[$aria] : ($type === 'contact' ? 'mail' : 'document');

            $icon_nodes = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' privacy-policy__topic-icon ')]", $section_node);
            $remove = array();
            foreach ($icon_nodes as $icon_node) $remove[] = $icon_node;
            $remove[] = $title_node;
            foreach ($remove as $node) {
                if ($node && $node->parentNode) $node->parentNode->removeChild($node);
            }

            $sections[] = (object) array(
                'section_type' => $type,
                'icon' => $icon,
                'title' => $title,
                'content' => trim($this->privacy_dom_inner_html($section_node)),
                'display' => 1,
            );
        }

        return $sections ? $sections : $this->privacy_sections_from_legacy_html_regex($html);
    }

    private function privacy_sections_from_legacy_html_regex($html)
    {
        $html = $this->repair_privacy_mojibake((string)$html);
        $sections = array();

        if (preg_match('#<article[^>]*class=["\'][^"\']*privacy-policy--intro[^"\']*["\'][^>]*>(.*?)</article>#is', $html, $intro_match)) {
            $intro_html = $intro_match[1];
            $title = 'Your privacy matters to Cablelink';
            if (preg_match('#<h2[^>]*>(.*?)</h2>#is', $intro_html, $title_match)) {
                $title = trim(html_entity_decode(strip_tags($title_match[1]), ENT_QUOTES, 'UTF-8'));
            }
            $content = '';
            if (preg_match('#<header[^>]*>\s*<div[^>]*>(.*?)</div>\s*<figure#is', $intro_html, $content_match)) {
                $content = $content_match[1];
                $content = preg_replace('#<span[^>]*class=["\'][^"\']*section__tag[^"\']*["\'][^>]*>.*?</span>#is', '', $content);
                $content = preg_replace('#<h2[^>]*>.*?</h2>#is', '', $content, 1);
            }
            $sections[] = (object) array(
                'section_type' => 'intro', 'icon' => 'document', 'title' => $title,
                'content' => trim($content), 'display' => 1,
            );
        }

        $icon_map = array(
            'privacy-scope' => 'document', 'privacy-principles' => 'balance',
            'privacy-collection' => 'person', 'privacy-processing' => 'clipboard',
            'privacy-rights' => 'shield', 'privacy-care' => 'lock',
            'privacy-security' => 'shield', 'privacy-modifications' => 'document',
            'privacy-retention' => 'archive', 'privacy-contact' => 'mail',
        );

        if (preg_match('#<article[^>]*class=["\'][^"\']*privacy-policy--details[^"\']*["\'][^>]*>(.*?)</article>#is', $html, $details_match)) {
            if (preg_match_all('#<section\b([^>]*)>(.*?)</section>#is', $details_match[1], $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $attrs = $match[1];
                    $body = $match[2];
                    if (!preg_match('#<h2[^>]*>(.*?)</h2>#is', $body, $title_match)) continue;
                    $title = trim(html_entity_decode(strip_tags($title_match[1]), ENT_QUOTES, 'UTF-8'));
                    $aria = '';
                    if (preg_match('/aria-labelledby\s*=\s*(["\'])(.*?)\1/i', $attrs, $aria_match)) $aria = trim($aria_match[2]);
                    $type = preg_match('/class\s*=\s*(["\'])[^"\']*privacy-policy__contact[^"\']*\1/i', $attrs) ? 'contact' : 'content';
                    $icon = isset($icon_map[$aria]) ? $icon_map[$aria] : ($type === 'contact' ? 'mail' : 'document');
                    $body = preg_replace('#<span[^>]*class=["\'][^"\']*privacy-policy__topic-icon[^"\']*["\'][^>]*>.*?</span>#is', '', $body, 1);
                    $body = preg_replace('#<h2[^>]*>.*?</h2>#is', '', $body, 1);
                    $sections[] = (object) array(
                        'section_type' => $type, 'icon' => $icon, 'title' => $title,
                        'content' => trim($body), 'display' => 1,
                    );
                }
            }
        }

        return $sections;
    }

    private function privacy_dom_inner_html($node)
    {
        if (!$node || !$node->ownerDocument) return '';
        $html = '';
        foreach ($node->childNodes as $child) $html .= $node->ownerDocument->saveHTML($child);
        return $html;
    }

    private function privacy_contact_value($value)
    {
        $value = html_entity_decode(strip_tags((string)$value), ENT_QUOTES, 'UTF-8');
        $value = $this->repair_privacy_mojibake($value);
        $value = preg_replace('/[\r\n\t]+/u', ' ', $value);
        $value = preg_replace('/\s{2,}/u', ' ', $value);
        $value = trim($value);
        if (function_exists('mb_substr')) return mb_substr($value, 0, 1000, 'UTF-8');
        return substr($value, 0, 1000);
    }

    private function privacy_contact_fields_from_row($row, $content_html = '')
    {
        $parsed = $this->privacy_contact_fields_from_html($content_html);
        if (isset($row['contact_fields']) && is_array($row['contact_fields'])) {
            $stored = $row['contact_fields'];
            foreach (array('corporation_name','office_address','contact_number','dpo_email','note') as $key) {
                if (isset($stored[$key]) && trim((string)$stored[$key]) !== '') {
                    $parsed[$key] = $this->privacy_contact_value($stored[$key]);
                }
            }
        }
        return $parsed;
    }

    private function privacy_contact_fields_from_html($html)
    {
        $fields = array(
            'corporation_name' => '',
            'office_address' => '',
            'contact_number' => '',
            'dpo_email' => '',
            'note' => '',
        );
        $html = $this->repair_privacy_mojibake((string)$html);

        if ($html !== '' && class_exists('DOMDocument')) {
            $previous = libxml_use_internal_errors(true);
            $dom = new DOMDocument('1.0', 'UTF-8');
            $loaded = $dom->loadHTML('<!doctype html><html><body><div id="privacy-contact-parser">' . $html . '</div></body></html>');
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
            if ($loaded) {
                $xpath = new DOMXPath($dom);
                $dds = $xpath->query('//*[@id="privacy-contact-parser"]//dd');
                if ($dds && $dds->length) {
                    $keys = array('corporation_name','office_address','contact_number','dpo_email');
                    foreach ($keys as $i => $key) {
                        if ($dds->item($i)) $fields[$key] = $this->privacy_contact_value($dds->item($i)->textContent);
                    }
                }
                $note = $xpath->query('//*[@id="privacy-contact-parser"]//*[contains(concat(" ", normalize-space(@class), " "), " privacy-policy__effective-date ")]')->item(0);
                if ($note) {
                    $note_html = $this->privacy_dom_inner_html($note);
                    $note_html = preg_replace('#<br\s*/?>#i', "\n", $note_html);
                    $fields['note'] = $this->privacy_contact_value($note_html);
                }
            }
        }

        // Recover values from content that was previously flattened by a
        // contenteditable browser session before the fixed-field editor existed.
        if ($fields['corporation_name'] === '' || $fields['office_address'] === '' || $fields['contact_number'] === '' || $fields['dpo_email'] === '') {
            $plain = preg_replace('#<(?:br\s*/?|/p|/div|/dd|/dt|/li)>#i', "\n", $html);
            $plain = html_entity_decode(strip_tags($plain), ENT_QUOTES, 'UTF-8');
            $plain = $this->repair_privacy_mojibake($plain);
            $lines = preg_split('/\r\n|\r|\n/', $plain);
            $clean = array();
            foreach ($lines as $line) {
                $line = trim(preg_replace('/\s{2,}/u', ' ', $line));
                if ($line !== '') $clean[] = $line;
            }
            $matchers = array(
                'corporation_name' => array('Corporation', 'Name'),
                'office_address' => array('Corporation', 'Office Address'),
                'contact_number' => array('Corporation', 'Contact Number'),
                'dpo_email' => array('DPO', 'Email Address'),
            );
            foreach ($matchers as $key => $parts) {
                if ($fields[$key] !== '') continue;
                foreach ($clean as $i => $line) {
                    $matched = true;
                    foreach ($parts as $part) {
                        if (stripos($line, $part) === false) { $matched = false; break; }
                    }
                    if (!$matched) continue;
                    $last = end($parts);
                    $pos = stripos($line, $last);
                    $tail = $pos === false ? '' : trim(substr($line, $pos + strlen($last)), " :-\t");
                    if ($tail === '' && isset($clean[$i + 1])) $tail = $clean[$i + 1];
                    $fields[$key] = $this->privacy_contact_value($tail);
                    break;
                }
            }
            if ($fields['note'] === '') {
                $note_lines = array();
                foreach ($clean as $line) {
                    if (stripos($line, 'This Privacy Policy is effective') !== false || stripos($line, 'Revised on') !== false) $note_lines[] = $line;
                }
                if ($note_lines) $fields['note'] = $this->privacy_contact_value(implode(' ', $note_lines));
            }
        }

        // Existing Cablelink defaults are used only when a legacy value cannot
        // be recovered. They remain editable values; the labels stay fixed.
        if ($fields['corporation_name'] === '') $fields['corporation_name'] = 'Cable Link & Holdings Corporation';
        if ($fields['office_address'] === '') $fields['office_address'] = '8210 Dr. A. Santos Ave. San Isidro Parañaque City';
        if ($fields['contact_number'] === '') $fields['contact_number'] = '8825 6789';
        if ($fields['dpo_email'] === '') $fields['dpo_email'] = 'clhc_dpo@cablelink.com.ph';
        if ($fields['note'] === '') $fields['note'] = 'This Privacy Policy is effective on November 2, 2019. Revised on July 2024.';
        return $fields;
    }

    private function privacy_contact_fields_to_html($fields)
    {
        $fields = is_array($fields) ? $fields : array();
        $name = htmlspecialchars(isset($fields['corporation_name']) ? $fields['corporation_name'] : '', ENT_QUOTES, 'UTF-8');
        $address = htmlspecialchars(isset($fields['office_address']) ? $fields['office_address'] : '', ENT_QUOTES, 'UTF-8');
        $number = htmlspecialchars(isset($fields['contact_number']) ? $fields['contact_number'] : '', ENT_QUOTES, 'UTF-8');
        $email_raw = isset($fields['dpo_email']) ? trim((string)$fields['dpo_email']) : '';
        $email = htmlspecialchars($email_raw, ENT_QUOTES, 'UTF-8');
        $note_raw = isset($fields['note']) ? trim((string)$fields['note']) : '';
        $note = nl2br(htmlspecialchars($note_raw, ENT_QUOTES, 'UTF-8'), false);
        $email_html = filter_var($email_raw, FILTER_VALIDATE_EMAIL)
            ? '<a href="mailto:' . $email . '">' . $email . '</a>'
            : $email;

        $html = '<dl>'
            . '<div><dt>Corporation\'s Name</dt><dd>' . $name . '</dd></div>'
            . '<div><dt>Corporation\'s Office Address</dt><dd>' . $address . '</dd></div>'
            . '<div><dt>Corporation\'s Contact Number</dt><dd>' . $number . '</dd></div>'
            . '<div><dt>DPO Email Address</dt><dd>' . $email_html . '</dd></div>'
            . '</dl>';
        if ($note !== '') $html .= '<p class="privacy-policy__effective-date">' . $note . '</p>';
        return $html;
    }

    /**
     * Allow only the small subset of rich text required by the legal page.
     * Structural website classes, scripts, inline styles and event handlers
     * remain controlled by the CI3 view rather than client-entered content.
     */
    private function sanitize_privacy_html($html)
    {
        $html = trim((string)$html);
        if ($html === '') return '';

        $allowed_tags = '<p><br><strong><b><em><i><u><ul><ol><li><h3><h4><a><dl><dt><dd><div>';
        if (!class_exists('DOMDocument')) {
            $html = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', '', $html);
            $html = strip_tags($html, $allowed_tags);
            $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
            $html = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
            $html = preg_replace('/href\s*=\s*(["\'])\s*(?:javascript|data):.*?\1/i', 'href="#"', $html);
            return trim($html);
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapper_id = 'privacy-richtext-root';
        $loaded = $dom->loadHTML('<!doctype html><html><body><div id="' . $wrapper_id . '">' . $html . '</div></body></html>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if (!$loaded) return trim(strip_tags($html, $allowed_tags));

        $root = $dom->getElementById($wrapper_id);
        if (!$root) return trim(strip_tags($html, $allowed_tags));
        $this->sanitize_privacy_dom_children($root);

        $clean = '';
        foreach ($root->childNodes as $child) $clean .= $dom->saveHTML($child);
        return trim($clean);
    }

    private function sanitize_privacy_dom_children($parent)
    {
        $allowed = array('p','br','strong','b','em','i','u','ul','ol','li','h3','h4','a','dl','dt','dd','div');
        $children = array();
        foreach ($parent->childNodes as $child) $children[] = $child;

        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($child);
                continue;
            }
            if ($child->nodeType !== XML_ELEMENT_NODE) continue;

            $tag = strtolower($child->nodeName);
            if (!in_array($tag, $allowed, true)) {
                $this->sanitize_privacy_dom_children($child);
                while ($child->firstChild) $parent->insertBefore($child->firstChild, $child);
                $parent->removeChild($child);
                continue;
            }

            $attrs = array();
            if ($child->hasAttributes()) {
                foreach ($child->attributes as $attr) $attrs[] = $attr->name;
            }
            foreach ($attrs as $attr_name) {
                $keep = false;
                if ($tag === 'a' && in_array(strtolower($attr_name), array('href','target','rel'), true)) $keep = true;
                if (in_array($tag, array('p','ul','ol'), true) && strtolower($attr_name) === 'class') $keep = true;
                if (!$keep) $child->removeAttribute($attr_name);
            }

            if ($tag === 'a') {
                $href = trim((string)$child->getAttribute('href'));
                if ($href !== '' && preg_match('/^(?:javascript|data):/i', $href)) $child->removeAttribute('href');
                $target = (string)$child->getAttribute('target');
                if ($target !== '' && $target !== '_blank') $child->removeAttribute('target');
                if ($child->getAttribute('target') === '_blank') $child->setAttribute('rel', 'noopener noreferrer');
            }

            if ($child->hasAttribute('class')) {
                $classes = preg_split('/\s+/', trim((string)$child->getAttribute('class')));
                $safe = array();
                foreach ($classes as $class) {
                    if (in_array($class, array('privacy-policy__list','privacy-policy__list--lettered','privacy-policy__effective-date'), true)) $safe[] = $class;
                }
                if ($safe) $child->setAttribute('class', implode(' ', array_unique($safe)));
                else $child->removeAttribute('class');
            }

            $this->sanitize_privacy_dom_children($child);
        }
    }

    private function require_post()
    {
        if (strtoupper($this->input->method(TRUE)) !== 'POST') show_404();
    }

    private function is_safe_http_url($value)
    {
        $value = trim((string) $value);
        if ($value === '' || filter_var($value, FILTER_VALIDATE_URL) === false) return false;
        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
        return in_array($scheme, array('http', 'https'), true);
    }

    private function save_upload($field, $relative_directory, $allowed_types, $max_size_kb, $old_filename = '')
    {
        $absolute_directory = FCPATH . trim($relative_directory, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($absolute_directory) && !mkdir($absolute_directory, 0755, true)) {
            $this->session->set_flashdata('admin_error', 'Upload directory could not be created.');
            return false;
        }

        $original = basename((string) $_FILES[$field]['name']);
        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $basename = pathinfo($original, PATHINFO_FILENAME);
        $basename = preg_replace('/[^A-Za-z0-9_-]+/', '_', $basename);
        $basename = trim($basename, '_-');
        if ($basename === '') $basename = 'media';
        $new_name = $basename . '_' . date('YmdHis') . '_' . substr(md5(uniqid('', true)), 0, 6) . '.' . $extension;

        $config = array(
            'upload_path' => $absolute_directory,
            'allowed_types' => $allowed_types,
            'max_size' => (int) $max_size_kb,
            'file_name' => $new_name,
            'remove_spaces' => TRUE,
            'overwrite' => FALSE,
        );
        $this->upload->initialize($config, TRUE);
        if (!$this->upload->do_upload($field)) {
            $this->session->set_flashdata('admin_error', strip_tags($this->upload->display_errors('', '')));
            return false;
        }

        $data = $this->upload->data();
        // Keep previous files when replacing media. Legacy records can share filenames,
        // so automatic deletion here could break another page that still references it.
        return $data['file_name'];
    }

    private function redirect_upload_error($path, $id)
    {
        redirect($path . ($id ? '?edit=' . $id : ''));
    }

    private function flash_success($message)
    {
        $this->session->set_flashdata('admin_success', $message);
    }

    private function flash_error($message)
    {
        $this->session->set_flashdata('admin_error', trim(strip_tags($message)));
    }
}
