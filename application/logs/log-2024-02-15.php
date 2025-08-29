<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-02-15 07:06:27 --> 404 Page Not Found: ../modules/admin/controllers/Admin/emp_additonal_history
ERROR - 2024-02-15 07:09:15 --> 404 Page Not Found: ../modules/admin/controllers/Admin/emp_additonal_history
ERROR - 2024-02-15 11:58:38 --> Query error: Unknown column 'task.e_id' in 'on clause' - Invalid query: SELECT `add`.*, `employee_det`.`id` as `eid`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `dep_task`.`id`, `dep_task`.`department`, `dep_task`.`task_list`
FROM `additional_task_details` as `add`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `dep_task` ON `dep_task`.`id` = `add`.`task_type`
WHERE `add`.`e_id` IS NULL
ORDER BY date(task.created_date) DESC
ERROR - 2024-02-15 11:58:54 --> Query error: Unknown column 'task.created_date' in 'order clause' - Invalid query: SELECT `add`.*, `employee_det`.`id` as `eid`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `dep_task`.`id`, `dep_task`.`department`, `dep_task`.`task_list`
FROM `additional_task_details` as `add`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`add`.`e_id`
LEFT JOIN `dep_task` ON `dep_task`.`id` = `add`.`task_type`
WHERE `add`.`e_id` IS NULL
ORDER BY date(task.created_date) DESC
ERROR - 2024-02-15 12:40:40 --> Severity: error --> Exception: Too few arguments to function Admin_model::get_add_task_reports(), 0 passed in C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php on line 1938 and exactly 1 expected C:\xampp\htdocs\iwork\application\modules\admin\models\Admin_model.php 569
ERROR - 2024-02-15 08:11:08 --> 404 Page Not Found: ../modules/admin/controllers/Admin/additonal_task_reports
ERROR - 2024-02-15 08:11:10 --> 404 Page Not Found: ../modules/admin/controllers/Admin/additonal_task_reports
