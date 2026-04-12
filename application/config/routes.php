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
|	https://codeigniter.com/user_guide/general/routing.html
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
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// web routes
$route['about'] = 'welcome/about';
$route['user_faq'] = 'welcome/user_faq';
$route['contact'] = 'welcome/contact';
$route['trading-alerts'] = 'welcome/how_it_works';
$route['login'] = 'welcome/login';
$route['active-user'] = 'user/active_user';
$route['signup'] = 'welcome/signup';
$route['my_path'] = 'welcome/my_path';
$route['signup_step_2/:any'] = 'welcome/signup_step_2';
$route['signup_step_2/:any/:any'] = 'welcome/signup_step_2';
$route['blog'] = 'welcome/blog';
$route['view_blog/:any'] = 'welcome/view_blog';
$route['user_panel'] = 'welcome/user_panel';
$route['signal_dashboard'] = 'welcome/signal_dashboard';
$route['signal_dashboard/:any'] = 'welcome/signal_dashboard';
$route['signal_dashboard/:any/:any'] = 'welcome/signal_dashboard';
$route['economic_calendar'] = 'welcome/economic_calendar';
$route['billing_address'] = 'welcome/billing_address';
$route['forex_news'] = 'welcome/forex_news';
$route['subscription_data'] = 'welcome/subscription_data';
$route['unsubscribe_package'] = 'welcome/unsubscribe_package';
$route['buy_subscription/:any'] = 'welcome/buy_subscription';
$route['subscription_payment_notification/:any'] = 'welcome/subscription_payment_notification';
$route['user_logout'] = 'welcome/user_logout';
$route['user_profile'] = 'welcome/user_profile';
$route['payment_form'] = 'welcome/payment_form';
$route['forgot_password'] = 'welcome/forgot_password';
$route['contact_submission'] = 'welcome/contact_submission';
$route['privacy'] = 'welcome/privacy';
$route['terms_of_use'] = 'welcome/terms_of_use';
$route['my_signals'] = 'welcome/my_signals';
$route['education'] = 'welcome/education';
$route['funded_trader'] = 'welcome/funded_trader';


// admin routes
$route['admin_login'] = 'welcome/admin_login';
$route['manage_category'] = 'admin/manage_category';
$route['create_category'] = 'admin/create_category';
$route['create_word'] = 'admin/create_word';
$route['manage_questions'] = 'admin/manage_questions';
$route['create_questions'] = 'admin/create_questions';
$route['manage_words'] = 'admin/manage_words';
$route['manage_flag_questions'] = 'admin/manage_flag_questions';
$route['advertisement_pricing'] = 'welcome/advertisement_pricing';
$route['quiz_instructions'] = 'welcome/quiz_instructions';
$route['start-quiz-exam/:any/:any'] = 'welcome/start_quiz_exam';
$route['finish_exam'] = 'welcome/finish_exam';
$route['exam_result_data'] = 'welcome/exam_result_data';
$route['view_questions/:any'] = 'admin/view_questions';
$route['view_winners/:any'] = 'admin/view_winners';
$route['create_add'] = 'admin/create_add';
$route['paypal_settings'] = 'admin/paypal_settings';
$route['question_flag_details/:any'] = 'admin/question_flag_details';
$route['change_category'] = 'admin/change_category';
$route['manage_user_questions'] = 'admin/manage_user_questions';
$route['manage_user_answers'] = 'admin/manage_user_answers';

// signals
$route['create_signals'] = 'admin/create_signals';
$route['edit_signals/:any'] = 'admin/edit_signals';
$route['manage_signals'] = 'admin/manage_signals';
$route['delete_signals/:any'] = 'admin/delete_signals';

// bloags
$route['create_blog'] = 'admin/create_blog';
$route['edit_blog/:any'] = 'admin/edit_blog';
$route['manage_blogs'] = 'admin/manage_blogs';
$route['delete_blog/:any'] = 'admin/delete_blog';

// cms pages
$route['privacy_policy'] = 'admin/privacy_policy';
$route['terms_and_conditions'] = 'admin/terms_and_conditions';

// broher accounts
$route['manage_broker_accounts'] = 'admin/manage_broker_accounts';
$route['manage_broker_accounts/:any'] = 'admin/manage_broker_accounts';

// subscription plan
$route['create_plan'] = 'admin/create_plan';
$route['edit_plan/:any'] = 'admin/edit_plan';
$route['manage_plan'] = 'admin/manage_plan';
$route['delete_plan/:any'] = 'admin/delete_plan';

// create member
$route['create_member'] = 'welcome/create_member';
$route['payment_notification'] = 'welcome/payment_notification';
$route['payment_notification/:any'] = 'welcome/payment_notification';

// faq
$route['create_faq'] = 'admin/create_faq';
$route['edit_faq/:any'] = 'admin/edit_faq';
$route['manage_faq'] = 'admin/manage_faq';
$route['delete_faq/:any'] = 'admin/delete_faq';

// testimonial
$route['create_testimonial'] = 'admin/create_testimonial';
$route['edit_testimonial/:any'] = 'admin/edit_testimonial';
$route['manage_testimonial'] = 'admin/manage_testimonial';
$route['delete_testimonial/:any'] = 'admin/delete_testimonial';

// banner
$route['create_banner'] = 'admin/create_banner';
$route['edit_banner/:any'] = 'admin/edit_banner';
$route['manage_banner'] = 'admin/manage_banner';
$route['delete_banner/:any'] = 'admin/delete_banner';