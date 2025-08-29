<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-11-24 05:50:02 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 05:50:24 --> 404 Page Not Found: ../modules/admin/controllers/Admin/bootstrap.bundle.min.js.map
ERROR - 2023-11-24 05:50:24 --> 404 Page Not Found: ../modules/admin/controllers/Admin/quill.min.js.map
ERROR - 2023-11-24 05:50:24 --> 404 Page Not Found: ../modules/admin/controllers/Admin/chart.umd.js.map
ERROR - 2023-11-24 05:50:24 --> 404 Page Not Found: ../modules/admin/controllers/Admin/bootstrap.bundle.min.js.map
ERROR - 2023-11-24 05:50:24 --> 404 Page Not Found: ../modules/admin/controllers/Admin/quill.min.js.map
ERROR - 2023-11-24 06:02:38 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:04:03 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:05:31 --> Severity: error --> Exception: syntax error, unexpected 'org_emp' (T_STRING) C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 200
ERROR - 2023-11-24 06:05:32 --> Severity: error --> Exception: syntax error, unexpected 'org_emp' (T_STRING) C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 200
ERROR - 2023-11-24 06:05:50 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:08:02 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:08:12 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:09:16 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:09:48 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:10:05 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:11:49 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:12:39 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:12:51 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:13:39 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:14:36 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:18:21 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:18:40 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:18:51 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:19:33 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:20:02 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:26:23 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:26:24 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:26:28 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 06:26:30 --> 404 Page Not Found: ../modules/admin/controllers/Admin/assets
ERROR - 2023-11-24 16:05:21 --> Severity: error --> Exception: Call to undefined method Admin_model::get_projects_export() C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 1071
ERROR - 2023-11-24 16:20:04 --> Severity: error --> Exception: Too few arguments to function Admin::details_export(), 0 passed in C:\xampp\htdocs\ptracker\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 1114
ERROR - 2023-11-24 16:20:16 --> Severity: error --> Exception: Too few arguments to function Admin::details_export(), 0 passed in C:\xampp\htdocs\ptracker\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 1114
ERROR - 2023-11-24 16:20:17 --> Severity: error --> Exception: Too few arguments to function Admin::details_export(), 0 passed in C:\xampp\htdocs\ptracker\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 1114
ERROR - 2023-11-24 16:20:39 --> Severity: error --> Exception: Too few arguments to function Admin::details_export(), 0 passed in C:\xampp\htdocs\ptracker\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 1114
ERROR - 2023-11-24 16:30:41 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 1131
ERROR - 2023-11-24 16:53:23 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '*
FROM `employee_det`
WHERE `e_id` NOT IN(select e_id from login_log)
AND dat...' at line 1 - Invalid query: SELECT distinct(e_id), *
FROM `employee_det`
WHERE `e_id` NOT IN(select e_id from login_log)
AND date(date) = '2023-11-24'
ERROR - 2023-11-24 16:55:21 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '*
FROM `employee_det`
WHERE `e_id` NOT IN(select e_id from login_log)
AND dat...' at line 1 - Invalid query: SELECT distinct(e_id), *
FROM `employee_det`
WHERE `e_id` NOT IN(select e_id from login_log)
AND date(created_date) = '2023-11-24'
ERROR - 2023-11-24 16:55:41 --> Query error: Unknown column 'created_date' in 'where clause' - Invalid query: SELECT *
FROM `employee_det`
WHERE `id` NOT IN(select e_id from login_log)
AND date(created_date) = '2023-11-24'
ERROR - 2023-11-24 16:56:40 --> Query error: Column 'id' in IN/ALL/ANY subquery is ambiguous - Invalid query: SELECT *
FROM `employee_det`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`emp`.`id`
WHERE `id` NOT IN(select login_log.e_id from login_log)
AND date(login_log.created_date) = '2023-11-24'
ERROR - 2023-11-24 16:56:56 --> Query error: Column 'id' in IN/ALL/ANY subquery is ambiguous - Invalid query: SELECT *
FROM `employee_det`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`emp`.`id`
WHERE `id` NOT IN(select e_id from login_log)
AND date(created_date) = '2023-11-24'
ERROR - 2023-11-24 16:56:57 --> Query error: Column 'id' in IN/ALL/ANY subquery is ambiguous - Invalid query: SELECT *
FROM `employee_det`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`emp`.`id`
WHERE `id` NOT IN(select e_id from login_log)
AND date(created_date) = '2023-11-24'
ERROR - 2023-11-24 16:56:57 --> Query error: Column 'id' in IN/ALL/ANY subquery is ambiguous - Invalid query: SELECT *
FROM `employee_det`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`emp`.`id`
WHERE `id` NOT IN(select e_id from login_log)
AND date(created_date) = '2023-11-24'
ERROR - 2023-11-24 16:57:07 --> Query error: Column 'id' in IN/ALL/ANY subquery is ambiguous - Invalid query: SELECT *
FROM `employee_det`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`emp`.`id`
WHERE `id` NOT IN(select e_id from login_log)
AND date(created_date) = '2023-11-24'
ERROR - 2023-11-24 16:57:07 --> Query error: Column 'id' in IN/ALL/ANY subquery is ambiguous - Invalid query: SELECT *
FROM `employee_det`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`emp`.`id`
WHERE `id` NOT IN(select e_id from login_log)
AND date(created_date) = '2023-11-24'
ERROR - 2023-11-24 17:51:32 --> Query error: Unknown column 'created_date' in 'where clause' - Invalid query: SELECT `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`, `managers`.`id`, `managers`.`emp_name` as `reprt_mger_name`
FROM `employee_det` as `emp`
LEFT JOIN `managers` ON `managers`.`id`=`emp`.`report_mgr_id`
WHERE `emp`.`id` NOT IN(SELECT e_id FROM login_log)
AND date(created_date) = '2023-11-24'
ERROR - 2023-11-24 17:51:46 --> Query error: Operand should contain 1 column(s) - Invalid query: SELECT `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`, `managers`.`id`, `managers`.`emp_name` as `reprt_mger_name`
FROM `employee_det` as `emp`
LEFT JOIN `managers` ON `managers`.`id`=`emp`.`report_mgr_id`
WHERE `emp`.`id` NOT IN(SELECT e_id,created_date FROM login_log)
AND date(created_date) = '2023-11-24'
