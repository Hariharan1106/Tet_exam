<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-11-29 10:57:53 --> 404 Page Not Found: ../modules/admin/controllers/Admin/get_team_members
ERROR - 2023-11-29 15:31:32 --> Severity: error --> Exception: Call to undefined method Admin_model::get_members_list() C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1488
ERROR - 2023-11-29 11:03:51 --> 404 Page Not Found: ../modules/admin/controllers/Admin/get_team_reports
ERROR - 2023-11-29 15:41:18 --> Severity: error --> Exception: Call to undefined method Admin_model::get_team_reports() C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1498
ERROR - 2023-11-29 15:43:01 --> Severity: error --> Exception: Call to undefined method Admin_model::get_all_team_reports() C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1498
ERROR - 2023-11-29 15:43:02 --> Severity: error --> Exception: Call to undefined method Admin_model::get_all_team_reports() C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1498
ERROR - 2023-11-29 15:43:02 --> Severity: error --> Exception: Call to undefined method Admin_model::get_all_team_reports() C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1498
ERROR - 2023-11-29 15:43:12 --> Query error: Unknown column 'task.task_comp_date' in 'field list' - Invalid query: SELECT `task`.`e_id`, `task`.`work_type`, `task`.`session_type`, `task`.`task_type`, `task`.`priority_type`, `task`.`project_name`, `task`.`depend_name`, `task`.`remarks`, `task`.`status`, `task`.`created_date`, `task`.`task_comp_date`, `employee_det`.`id`, `employee_det`.`emp_name`, `employee_det`.`report_mgr_id`, `managers`.`id`, `managers`.`emp_id` as `reprt_mger_id`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id` = `task`.`e_id`
LEFT JOIN `managers` ON `managers`.`id`=`employee_det`.`report_mgr_id`
WHERE `managers`.`emp_id` = 'INET0143'
