<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;

$route['profiler/(:num)'] = 'profiler/index/$1';
$route['profiler/raw_profiler/(:num)'] = 'profiler/raw_profiler/$1';
