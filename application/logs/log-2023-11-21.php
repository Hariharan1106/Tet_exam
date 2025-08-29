<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-11-21 12:32:20 --> Severity: error --> Exception: syntax error, unexpected 'exit' (T_EXIT) C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 12
ERROR - 2023-11-21 12:57:20 --> Query error: Unknown column 'dependency_details' in 'field list' - Invalid query: INSERT INTO `to_do_list_det` (`work_type`, `session_type`, `task_type`, `priority_type`, `project_name`, `dependency_details`, `remarks`) VALUES ('1', '3', '4', '2', 'Karnataka - Election', '6~Jayakumar.M~Management', 'Helloo')
ERROR - 2023-11-21 12:58:21 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`p_tracker`.`to_do_list_det`, CONSTRAINT `to_do_list_det_ibfk_1` FOREIGN KEY (`e_id`) REFERENCES `employee_det` (`id`)) - Invalid query: INSERT INTO `to_do_list_det` (`work_type`, `session_type`, `task_type`, `priority_type`, `project_name`, `dependency_type`, `description`) VALUES ('1', '3', '4', '2', 'Karnataka - Election', '6~Jayakumar.M~Management', 'Helloo')
ERROR - 2023-11-21 13:14:48 --> Severity: error --> Exception: Call to undefined method Admin_model::check_to_do_list_today() C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 726
ERROR - 2023-11-21 13:16:12 --> Query error: FUNCTION task.date does not exist. Check the 'Function Name Parsing and Resolution' section in the Reference Manual - Invalid query: SELECT count(*) as cnt
FROM `to_do_list_det` as `task`
WHERE `task`.`e_id` = '2'
AND task.date(created_date) = '2023-11-21'
ERROR - 2023-11-21 15:39:01 --> Query error: Unknown column 'task.e_id' in 'where clause' - Invalid query: SELECT *
FROM `task_details` as `emp`
WHERE `task`.`e_id` IS NULL
AND date(task.created_date) NOT IN('2023-11-21')
ERROR - 2023-11-21 17:26:54 --> Query error: Column 'e_id' cannot be null - Invalid query: INSERT INTO `task_details` (`e_id`, `work_type`, `session_type`, `task_type`, `priority_type`, `project_name`, `depend_name`, `remarks`) VALUES (NULL, '0', '3', '1', '1', 'Karnataka - Election', '25', 'ddddddddddddddddd')
ERROR - 2023-11-21 17:44:33 --> Severity: error --> Exception: syntax error, unexpected '{', expecting '(' C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 198
ERROR - 2023-11-21 17:44:46 --> Severity: error --> Exception: syntax error, unexpected '{', expecting '(' C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 198
ERROR - 2023-11-21 17:44:47 --> Severity: error --> Exception: syntax error, unexpected '{', expecting '(' C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 198
ERROR - 2023-11-21 17:44:47 --> Severity: error --> Exception: syntax error, unexpected '{', expecting '(' C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 198
ERROR - 2023-11-21 17:45:00 --> Severity: error --> Exception: syntax error, unexpected '{', expecting '(' C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 198
ERROR - 2023-11-21 17:46:04 --> Severity: error --> Exception: syntax error, unexpected '}' C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 198
ERROR - 2023-11-21 17:46:34 --> Severity: error --> Exception: syntax error, unexpected '}' C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 198
ERROR - 2023-11-21 17:46:56 --> Severity: error --> Exception: syntax error, unexpected '{', expecting '(' C:\xampp\htdocs\ptracker\application\modules\admin\views\add_task_data.php 200
ERROR - 2023-11-21 13:27:47 --> 404 Page Not Found: ../modules/admin/controllers/Admin/user_reports
ERROR - 2023-11-21 13:31:18 --> Severity: error --> Exception: syntax error, unexpected 'public' (T_PUBLIC), expecting end of file C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 832
ERROR - 2023-11-21 13:31:57 --> Severity: error --> Exception: syntax error, unexpected 'public' (T_PUBLIC), expecting end of file C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 832
ERROR - 2023-11-21 13:31:58 --> Severity: error --> Exception: syntax error, unexpected 'public' (T_PUBLIC), expecting end of file C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 832
ERROR - 2023-11-21 13:32:07 --> Severity: error --> Exception: syntax error, unexpected 'public' (T_PUBLIC), expecting end of file C:\xampp\htdocs\ptracker\application\modules\admin\controllers\Admin.php 832
ERROR - 2023-11-21 18:02:16 --> Query error: Unknown column 'emp.id' in 'field list' - Invalid query: SELECT *, `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task_details`.`e_id`
ORDER BY date(task.created_date) DESC
ERROR - 2023-11-21 18:02:30 --> Query error: Unknown column 'emp.id' in 'field list' - Invalid query: SELECT *, `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `emp`.`id`=`task_details`.`e_id`
ORDER BY date(task.created_date) DESC
ERROR - 2023-11-21 18:06:10 --> Query error: Unknown column 'emp.id' in 'field list' - Invalid query: SELECT `task`.*, `emp`.`id`, `emp`.`emp_id`, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `emp`.`id`=`task_details`.`e_id`
ORDER BY date(task.created_date) DESC
ERROR - 2023-11-21 18:08:18 --> Query error: Unknown column 'task_details.e_id' in 'on clause' - Invalid query: SELECT `task`.*, `employee_det`.`id`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task_details`.`e_id`
ORDER BY date(task.created_date) DESC
ERROR - 2023-11-21 14:47:44 --> 404 Page Not Found: ../modules/admin/controllers/Admin/employee_reports
