<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-03-05 19:04:31 --> Severity: error --> Exception: syntax error, unexpected ',' C:\xampp\htdocs\iwork\application\modules\admin\models\Admin_model.php 359
ERROR - 2024-03-05 19:05:01 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ') NOT IN('1')' at line 6 - Invalid query: SELECT DISTINCT(`task_details`.`e_id`) as logid, `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`, `emp`.`role_type`, `managers`.`id` as `mid`, `managers`.`emp_name` as `reprt_mger_name`
FROM `employee_det` as `emp`
LEFT JOIN `managers` ON `managers`.`id`=`emp`.`report_mgr_id`
LEFT JOIN `task_details` ON `task_details`.`e_id`=`emp`.`id`
WHERE `emp`.`id` NOT IN(SELECT task_details.e_id FROM task_details where date(task_details.created_date)=2024-03-05)
AND emp.role_type) NOT IN('1')
ERROR - 2024-03-05 19:05:13 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ') NOT IN(1)' at line 6 - Invalid query: SELECT DISTINCT(`task_details`.`e_id`) as logid, `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`, `emp`.`role_type`, `managers`.`id` as `mid`, `managers`.`emp_name` as `reprt_mger_name`
FROM `employee_det` as `emp`
LEFT JOIN `managers` ON `managers`.`id`=`emp`.`report_mgr_id`
LEFT JOIN `task_details` ON `task_details`.`e_id`=`emp`.`id`
WHERE `emp`.`id` NOT IN(SELECT task_details.e_id FROM task_details where date(task_details.created_date)=2024-03-05)
AND emp.role_type) NOT IN(1)
ERROR - 2024-03-05 19:09:21 --> Query error: Unknown column 'task_details.e_id' in 'field list' - Invalid query: SELECT DISTINCT(`task_details`.`e_id`) as logid, `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`, `emp`.`role_type`, `managers`.`id`, `managers`.`emp_name` as `reprt_mger_name`
FROM `employee_det` as `emp`
LEFT JOIN `managers` ON `managers`.`id`=`emp`.`report_mgr_id`
LEFT JOIN `login_log` ON `login_log`.`e_id`=`emp`.`id`
WHERE `emp`.`id` IN(SELECT task_details.e_id FROM task_details where date(task_details.created_date)=2024-03-05)
AND `emp`.`role_type` NOT IN(1)
