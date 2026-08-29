<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Modern';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['cadmin'] = 'Modern_admin/login';
$route['legacy-admin-login'] = 'Cindex';

/* Modern content admin. /cadmin now opens the new modern login; old Cindex remains at /legacy-admin-login. */
$route['admin/login'] = 'Modern_admin/login';
$route['admin/logout'] = 'Modern_admin/logout';
$route['admin'] = 'Modern_admin/dashboard';
$route['admin/carousel'] = 'Modern_admin/carousel';
$route['admin/carousel/save'] = 'Modern_admin/carousel_save';
$route['admin/carousel/toggle/(:num)'] = 'Modern_admin/carousel_toggle/$1';
$route['admin/promos'] = 'Modern_admin/promos';
$route['admin/promos/save'] = 'Modern_admin/promo_save';
$route['admin/promos/toggle/(:num)'] = 'Modern_admin/promo_toggle/$1';
$route['admin/promos/archive/(:num)'] = 'Modern_admin/promo_archive/$1';
$route['admin/promos/mechanics/save'] = 'Modern_admin/promo_mechanic_save';
$route['admin/promos/mechanics/delete/(:num)/(:num)'] = 'Modern_admin/promo_mechanic_delete/$1/$2';
$route['admin/tvc'] = 'Modern_admin/tvc';
$route['admin/tvc/save'] = 'Modern_admin/tvc_save';
$route['admin/tvc/toggle/(:num)'] = 'Modern_admin/tvc_toggle/$1';
$route['admin/offices'] = 'Modern_admin/offices';
$route['admin/offices/save'] = 'Modern_admin/office_save';
$route['admin/careers'] = 'Modern_admin/careers';
$route['admin/careers/save'] = 'Modern_admin/career_save';
$route['admin/careers/descriptions/save'] = 'Modern_admin/career_description_save';
$route['admin/careers/descriptions/delete/(:num)/(:num)'] = 'Modern_admin/career_description_delete/$1/$2';
$route['admin/troubleshooting'] = 'Modern_admin/troubleshooting';
$route['admin/troubleshooting/save'] = 'Modern_admin/troubleshooting_save';
$route['admin/applications'] = 'Modern_admin/applications';
$route['admin/applications/status/(:num)'] = 'Modern_admin/application_status/$1';
$route['admin/applications/document/(:num)/(:any)'] = 'Modern_admin/application_document/$1/$2';
$route['admin/catalog'] = 'Modern_admin/catalog';
$route['admin/faq'] = 'Modern_admin/faq';
$route['admin/faq/topic/save'] = 'Modern_admin/faq_topic_save';
$route['admin/faq/topic/toggle/(:num)'] = 'Modern_admin/faq_topic_toggle/$1';
$route['admin/faq/answers/save'] = 'Modern_admin/faq_answer_save';
$route['admin/faq/answers/toggle/(:num)/(:num)'] = 'Modern_admin/faq_answer_toggle/$1/$2';
$route['admin/faq/answers/delete/(:num)/(:num)'] = 'Modern_admin/faq_answer_delete/$1/$2';
$route['admin/advisories'] = 'Modern_admin/advisories';
$route['admin/advisories/save'] = 'Modern_admin/advisory_save';
$route['admin/advisories/toggle/(:num)'] = 'Modern_admin/advisory_toggle/$1';
$route['admin/advisories/details/save'] = 'Modern_admin/advisory_detail_save';
$route['admin/advisories/details/delete/(:num)/(:num)'] = 'Modern_admin/advisory_detail_delete/$1/$2';
$route['admin/channels'] = 'Modern_admin/channels';
$route['admin/channels/categories/save'] = 'Modern_admin/channel_category_save';
$route['admin/channels/categories/delete/(:num)'] = 'Modern_admin/channel_category_delete/$1';
$route['admin/channels/save'] = 'Modern_admin/channel_save';
$route['admin/channels/delete/(:num)'] = 'Modern_admin/channel_delete/$1';
$route['admin/catalog/packages/save'] = 'Modern_admin/package_save';
$route['admin/catalog/cabletv/save'] = 'Modern_admin/cabletv_save';
$route['admin/catalog/cabletv/toggle/(:num)'] = 'Modern_admin/cabletv_toggle/$1';
$route['admin/payment-partners'] = 'Modern_admin/payment_partners';
$route['admin/payment-partners/save'] = 'Modern_admin/payment_partner_save';
$route['admin/payment-partners/reorder'] = 'Modern_admin/payment_partner_reorder';
$route['admin/payment-partners/toggle/(:num)'] = 'Modern_admin/payment_partner_toggle/$1';
$route['admin/payment-partners/delete/(:num)'] = 'Modern_admin/payment_partner_delete/$1';
$route['admin/service-areas'] = 'Modern_admin/service_areas';
$route['admin/service-areas/save'] = 'Modern_admin/service_area_save';
$route['admin/service-areas/toggle/(:num)'] = 'Modern_admin/service_area_toggle/$1';
$route['admin/service-areas/subareas/save'] = 'Modern_admin/service_subarea_save';
$route['admin/service-areas/subareas/delete/(:num)/(:num)'] = 'Modern_admin/service_subarea_delete/$1/$2';
$route['admin/privacy'] = 'Modern_admin/privacy';
$route['admin/privacy/save'] = 'Modern_admin/privacy_save';

/* Modern frontend - clean public URLs. */
$route['home'] = 'Modern/index';
$route['about'] = 'Modern/about';
$route['advisories'] = 'Modern/advisories';
$route['apply'] = 'Modern/apply';
$route['faq'] = 'Modern/faq';
$route['support'] = 'Modern/faq';
$route['careers'] = 'Modern/careers';
$route['channels'] = 'Modern/channels';
$route['contact'] = 'Modern/contact';
$route['internet-plans'] = 'Modern/internet_plans';
$route['offices'] = 'Modern/offices';
$route['payment'] = 'Modern/payment';
$route['payment-facilities'] = 'Modern/payment';
$route['plans'] = 'Modern/plans';
$route['privacy'] = 'Modern/privacy';
$route['promos'] = 'Modern/promos';
$route['services'] = 'Modern/services';
$route['terms'] = 'Modern/terms';
$route['troubleshooting'] = 'Modern/troubleshooting';
$route['enterprise'] = 'Modern/services';

/* Keep the original Cablelink homepage available intentionally. */
$route['legacy'] = 'Index';

/* Backward-compatible aliases for links/bookmarks from the first modern build. */
$route['modern'] = 'Modern/index';
$route['modern/about'] = 'Modern/about';
$route['modern/advisories'] = 'Modern/advisories';
$route['modern/apply'] = 'Modern/apply';
$route['modern/faq'] = 'Modern/faq';
$route['modern/careers'] = 'Modern/careers';
$route['modern/channels'] = 'Modern/channels';
$route['modern/contact'] = 'Modern/contact';
$route['modern/internet-plans'] = 'Modern/internet_plans';
$route['modern/offices'] = 'Modern/offices';
$route['modern/payment'] = 'Modern/payment';
$route['modern/plans'] = 'Modern/plans';
$route['modern/privacy'] = 'Modern/privacy';
$route['modern/promos'] = 'Modern/promos';
$route['modern/services'] = 'Modern/services';
$route['modern/terms'] = 'Modern/terms';
$route['modern/troubleshooting'] = 'Modern/troubleshooting';
