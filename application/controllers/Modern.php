<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Modern extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Modern_content_model', 'modern_content');
        $this->load->helper(array('text', 'payment_instructions'));
    }

    private $pages = array(
        'home' => array('title'=>'Cablelink — High-Speed Internet & Cable TV', 'description'=>'', 'body_class'=>'', 'body_page'=>'home', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_modern_v2.css?v=20260828-promo-carousel'), 'scripts'=>array(), 'nav'=>'home'),
        'about' => array('title'=>'About Us — Cablelink', 'description'=>'Learn about Cablelink, its company history, mission, vision, and service roots in Metro Manila.', 'body_class'=>'page-about', 'body_page'=>'about', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_about.css?v=20260826'), 'scripts'=>array(), 'nav'=>'about'),
        'advisories' => array('title'=>'Advisories | Cablelink', 'description'=>'Official Cablelink customer advisories and channel updates.', 'body_class'=>'', 'body_page'=>'advisories', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_advisories.css?v=20260826'), 'scripts'=>array('assets/modern/js/pages/advisories.js?v=20260827-details'), 'nav'=>'advisories'),
        'apply' => array('title'=>'Apply for a New Connection — Cablelink', 'description'=>'', 'body_class'=>'', 'body_page'=>'apply', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_apply.css?v=20260826'), 'scripts'=>array('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', 'assets/modern/js/pages/apply-agreements.js?v=20260826', 'assets/modern/js/pages/apply-coverage.js?v=20260826'), 'nav'=>'apply'),
        'faq' => array('title'=>'Frequently Asked Questions — Cablelink', 'description'=>'Cablelink frequently asked questions for subscribers and non-subscribers.', 'body_class'=>'', 'body_page'=>'support', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_faq.css?v=20260828-single-clear'), 'scripts'=>array('assets/modern/js/pages/faq.js?v=20260827-search'), 'nav'=>'support'),
        'careers' => array('title'=>'Careers — Cablelink', 'description'=>'Explore featured career opportunities with Cablelink.', 'body_class'=>'page-careers', 'body_page'=>'careers', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_careers.css?v=20260827-vacancies'), 'scripts'=>array('assets/modern/js/pages/careers.js?v=20260826'), 'nav'=>'careers'),
        'channels' => array('title'=>'Cablelink — Channel Lineup', 'description'=>'', 'body_class'=>'', 'body_page'=>'channels', 'body_nav'=>'services', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_channels.css?v=20260828-navlinks'), 'scripts'=>array(), 'nav'=>'channels'),
        'contact' => array('title'=>'Contact Us — Cablelink', 'description'=>'Contact Cablelink customer service.', 'body_class'=>'', 'body_page'=>'contact', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_contact.css?v=20260826'), 'scripts'=>array('assets/modern/js/pages/contact.js?v=20260826'), 'nav'=>'contact'),
        'internet_plans' => array('title'=>'Plans & Pricing — Cablelink', 'description'=>'', 'body_class'=>'', 'body_page'=>'internet-plans', 'body_nav'=>'services', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_internet_plans.css?v=20260901-backgrounds'), 'scripts'=>array(), 'nav'=>'services'),
        'offices' => array('title'=>'Payment Centers — Cablelink', 'description'=>'Find Cablelink walk-in payment centers and office details.', 'body_class'=>'page-offices', 'body_page'=>'offices', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', 'assets/modern/css/site.css?v=20260901-google-map-embed', 'assets/modern/css/cablelink_offices.css?v=20260901-google-map-embed'), 'scripts'=>array('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', 'assets/modern/js/pages/offices.js?v=20260901-google-map-embed'), 'nav'=>'offices'),
        'payment' => array('title'=>'Cablelink — Payment Facilities', 'description'=>'', 'body_class'=>'', 'body_page'=>'payment', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_payment.css?v=20260828-modal-controls'), 'scripts'=>array('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', 'assets/modern/js/pages/payment.js?v=20260828-modal-controls'), 'nav'=>'payment'),
        'plans' => array('title'=>'Plans & Pricing — Cablelink', 'description'=>'', 'body_class'=>'', 'body_page'=>'tv-bundle-plans', 'body_nav'=>'services', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_plans.css?v=20260826'), 'scripts'=>array('assets/modern/js/pages/plans.js'), 'nav'=>'services'),
        'privacy' => array('title'=>'Cablelink Privacy Policy', 'description'=>'Cablelink Privacy Policy for Cable Link & Holdings Corporation services.', 'body_class'=>'', 'body_page'=>'privacy', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_privacy.css?v=20260826'), 'scripts'=>array(), 'nav'=>'privacy'),
        'promos' => array('title'=>'Cablelink — Promos & Exclusive Deals', 'description'=>'', 'body_class'=>'', 'body_page'=>'promos', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_promos.css?v=20260826'), 'scripts'=>array('assets/modern/js/pages/promos.js?v=20260828-no-modal-action'), 'nav'=>'promos'),
        'services' => array('title'=>'Services — Cablelink', 'description'=>'Explore Cablelink residential internet, cable TV, bundled, and enterprise service categories.', 'body_class'=>'', 'body_page'=>'services', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_services.css?v=20260826'), 'scripts'=>array(), 'nav'=>'services'),
        'terms' => array('title'=>'Terms of Service — Cablelink', 'description'=>'Cablelink Service Agreement - Terms and conditions governing the relationship between Cablelink and subscribers.', 'body_class'=>'', 'body_page'=>'terms', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_terms.css?v=20260826'), 'scripts'=>array(), 'nav'=>'terms'),
        'troubleshooting' => array('title'=>'Basic Troubleshooting — Cablelink', 'description'=>'Basic Cable TV and Internet troubleshooting guides for Cablelink subscribers.', 'body_class'=>'page-troubleshooting', 'body_page'=>'support', 'body_nav'=>'', 'styles'=>array('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap', 'assets/modern/css/site.css?v=20260826', 'assets/modern/css/cablelink_troubleshooting.css?v=20260831-image-modal'), 'scripts'=>array(), 'nav'=>'support'),
    );

    public function index() { $this->render('home'); }
    public function home() { $this->render('home'); }
    public function about() { $this->render('about'); }
    public function advisories() { $this->render('advisories'); }
    public function apply() { $this->render('apply'); }
    public function faq() { $this->render('faq'); }
    public function careers() { $this->render('careers'); }
    public function channels() { $this->render('channels'); }
    public function contact() { $this->render('contact'); }
    public function internet_plans() { $this->render('internet_plans'); }
    public function offices() { $this->render('offices'); }
    public function payment() { $this->render('payment'); }
    public function plans() { $this->render('plans'); }
    public function privacy() { $this->render('privacy'); }
    public function promos() { $this->render('promos'); }
    public function services() { $this->render('services'); }
    public function terms() { $this->render('terms'); }
    public function troubleshooting() { $this->render('troubleshooting'); }

    private function render($key)
    {
        if (!isset($this->pages[$key])) show_404();
        $p = $this->pages[$key];
        $content_data = array();

        if ($key === 'home') {
            $content_data['carousel_items'] = $this->modern_content->get_carousel(12);
            $content_data['promo_items'] = $this->modern_content->get_promos(5);
            $content_data['tvc_items'] = $this->modern_content->get_tvcs(12);
        } elseif ($key === 'promos') {
            $content_data['promo_items'] = $this->modern_content->get_promos();
        } elseif ($key === 'offices') {
            $content_data['office_items'] = $this->modern_content->get_offices();
        } elseif ($key === 'faq') {
            $content_data['faq_groups'] = $this->modern_content->get_faq_groups();
        } elseif ($key === 'advisories') {
            $content_data['advisory_items'] = $this->modern_content->get_advisories();
        } elseif ($key === 'careers') {
            $content_data['career_items'] = $this->modern_content->get_careers(true);
        } elseif ($key === 'channels') {
            $content_data['channel_lineups'] = $this->modern_content->get_channel_lineups();
        } elseif ($key === 'troubleshooting') {
            $content_data['troubleshooting_groups'] = $this->modern_content->get_troubleshooting();
        } elseif ($key === 'payment') {
            $content_data['payment_partners'] = $this->modern_content->get_payment_partners();
            $content_data['office_items'] = $this->modern_content->get_offices();
        } elseif ($key === 'apply') {
            $content_data['service_areas'] = $this->modern_content->get_service_areas();
            $content_data['internet_plans'] = $this->modern_content->get_internet_plans();
            $content_data['channel_lineups'] = $this->modern_content->get_channel_lineups();
            $content_data['cable_plans'] = $this->modern_content->get_cable_plans();
        } elseif ($key === 'privacy') {
            $content_data['privacy_page'] = $this->modern_content->get_cms_page('privacy_notice');
        } elseif ($key === 'plans' || $key === 'internet_plans') {
            $content_data['cable_plans'] = $this->modern_content->get_cable_plans();
            $content_data['channel_lineups'] = $this->modern_content->get_channel_lineups();
            $content_data['legacy_packages'] = $this->modern_content->get_legacy_packages();
            $content_data['internet_plans'] = $this->modern_content->get_internet_plans();
        }

        $faq_groups_for_search = isset($content_data['faq_groups'])
            ? $content_data['faq_groups']
            : $this->modern_content->get_faq_groups();
        $faq_search_entries = $this->modern_content->get_faq_search_entries($faq_groups_for_search);
        foreach ($faq_search_entries as &$faq_search_entry) {
            $faq_search_entry['href'] = site_url('faq') . '#' . $faq_search_entry['target'];
            unset($faq_search_entry['target']);
        }
        unset($faq_search_entry);

        $this->load->view('modern/template', array(
            'page_title' => $p['title'],
            'meta_description' => $p['description'],
            'body_class' => $p['body_class'],
            'body_page' => $p['body_page'],
            'nav_page' => $p['nav'],
            'stylesheets' => $p['styles'],
            'head_scripts' => $p['scripts'],
            'content_view' => 'modern/pages/' . $key,
            'content_data' => $content_data,
            'faq_search_entries' => $faq_search_entries
        ));
    }
}
