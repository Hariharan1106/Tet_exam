<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-03-26 07:19:10 --> 404 Page Not Found: ../modules/admin/controllers/Admin/employees_in
ERROR - 2024-03-26 11:52:50 --> Severity: error --> Exception: Call to undefined method Admin_model::get_employees_in() C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 2094
ERROR - 2024-03-26 11:56:17 --> Severity: error --> Exception: Call to undefined method Admin_model::get_employees_notin() C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 2095
ERROR - 2024-03-26 12:19:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ') NOT IN('INETMASTER')' at line 7 - Invalid query: SELECT DISTINCT(`login_log`.`e_id`) as logid, `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`, `managers`.`id`, `managers`.`emp_name` as `reprt_mger_name`
FROM `employee_det` as `emp`
LEFT JOIN `managers` ON `managers`.`id`=`emp`.`report_mgr_id`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`emp`.`id`
WHERE `emp`.`id` IN(SELECT e_id FROM login_log)
AND date(login_log.created_date) = '2024-03-26'
AND emp.emp_id) NOT IN('INETMASTER')
ERROR - 2024-03-26 12:56:39 --> Severity: error --> Exception: Call to undefined method Admin_model::get_employees_notin() C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 2095
ERROR - 2024-03-26 13:01:10 --> Query error: Unknown column 'task_details.created_date' in 'where clause' - Invalid query: SELECT `task`.*, `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `dep_task`.`id`, `dep_task`.`department`, `dep_task`.`task_list`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `dep_task` ON `dep_task`.`id` = `task`.`task_type`
WHERE date(task_details.created_date) = '2024-03-26'
AND `emp`.`emp_id` NOT IN('INETMASTER')
ORDER BY date(task.created_date) DESC
ERROR - 2024-03-26 13:01:10 --> Query error: Unknown column 'task_details.created_date' in 'where clause' - Invalid query: SELECT `task`.*, `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `dep_task`.`id`, `dep_task`.`department`, `dep_task`.`task_list`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `dep_task` ON `dep_task`.`id` = `task`.`task_type`
WHERE date(task_details.created_date) = '2024-03-26'
AND `emp`.`emp_id` NOT IN('INETMASTER')
ORDER BY date(task.created_date) DESC
ERROR - 2024-03-26 13:01:20 --> Query error: Unknown column 'emp.emp_id' in 'where clause' - Invalid query: SELECT `task`.*, `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `dep_task`.`id`, `dep_task`.`department`, `dep_task`.`task_list`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `dep_task` ON `dep_task`.`id` = `task`.`task_type`
WHERE date(task.created_date) = '2024-03-26'
AND `emp`.`emp_id` NOT IN('INETMASTER')
ORDER BY date(task.created_date) DESC
ERROR - 2024-03-26 13:16:37 --> Query error: Unknown column 'login_log.e_id' in 'field list' - Invalid query: SELECT DISTINCT(task.e_id), `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
WHERE date(task.created_date) = '2024-03-26'
AND `employee_det`.`emp_id` NOT IN('INETMASTER')
AND `task`.`e_id` not in (select login_log.e_id)
ERROR - 2024-03-26 13:16:47 --> Query error: Unknown column 'login_log.e_id' in 'field list' - Invalid query: SELECT DISTINCT(task.e_id), `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `login_log`.`e_id`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
WHERE date(task.created_date) = '2024-03-26'
AND `employee_det`.`emp_id` NOT IN('INETMASTER')
AND `task`.`e_id` not in (select login_log.e_id)
ERROR - 2024-03-26 13:24:06 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '`,"2024-03-26"`' at line 7 - Invalid query: SELECT DISTINCT(task.e_id), `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `login_log`.`e_id` as `empid`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`employee_det`.`id`
WHERE date(task.created_date) = '2024-03-26'
AND `employee_det`.`emp_id` NOT IN('INETMASTER')
AND `task`.`e_id` in (select login_log.e_id where date(task.created_date) `,"2024-03-26"`
ERROR - 2024-03-26 13:24:35 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '`,2024-03-26`' at line 7 - Invalid query: SELECT DISTINCT(task.e_id), `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `login_log`.`e_id` as `empid`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`employee_det`.`id`
WHERE date(task.created_date) = '2024-03-26'
AND `employee_det`.`emp_id` NOT IN('INETMASTER')
AND `task`.`e_id` in (select login_log.e_id where date(task.created_date) `,2024-03-26`
ERROR - 2024-03-26 13:24:53 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '`2024-03-26`' at line 7 - Invalid query: SELECT DISTINCT(task.e_id), `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `login_log`.`e_id` as `empid`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`employee_det`.`id`
WHERE date(task.created_date) = '2024-03-26'
AND `employee_det`.`emp_id` NOT IN('INETMASTER')
AND `task`.`e_id` in (select login_log.e_id where date(login_log.created_date) `2024-03-26`
ERROR - 2024-03-26 13:25:21 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '`=2024-03-26`' at line 7 - Invalid query: SELECT DISTINCT(task.e_id), `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `login_log`.`e_id` as `empid`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`employee_det`.`id`
WHERE date(task.created_date) = '2024-03-26'
AND `employee_det`.`emp_id` NOT IN('INETMASTER')
AND `task`.`e_id` in (select login_log.e_id where date(login_log.created_date) `=2024-03-26`
ERROR - 2024-03-26 15:22:10 --> Severity: error --> Exception: Too few arguments to function Admin_model::get_emp_in(), 0 passed in C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php on line 2107 and exactly 1 expected C:\xampp\htdocs\iwork\application\modules\admin\models\Admin_model.php 671
ERROR - 2024-03-26 15:22:20 --> Severity: error --> Exception: Too few arguments to function Admin_model::get_emp_in(), 0 passed in C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php on line 2107 and exactly 1 expected C:\xampp\htdocs\iwork\application\modules\admin\models\Admin_model.php 671
