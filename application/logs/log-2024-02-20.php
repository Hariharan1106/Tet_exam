<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-02-20 16:07:42 --> Query error: Column 'a_id' cannot be null - Invalid query: INSERT INTO `additional_task_details` (`task_id`, `a_id`, `e_id`, `task_type`, `priority_type`, `project_name`, `description`, `due_date`, `approved_status`, `status`) VALUES (14, NULL, '63', '20', '1', 'I-NET - INET0001', 'Need report for the data', '2024-02-21', 1, 0)
ERROR - 2024-02-20 16:07:46 --> Query error: Column 'a_id' cannot be null - Invalid query: INSERT INTO `additional_task_details` (`task_id`, `a_id`, `e_id`, `task_type`, `priority_type`, `project_name`, `description`, `due_date`, `approved_status`, `status`) VALUES (15, NULL, '63', '20', '1', 'I-NET - INET0001', 'Need report for the data', '2024-02-21', 1, 0)
ERROR - 2024-02-20 16:08:50 --> Query error: Unknown column 'dep_task.taskid' in 'on clause' - Invalid query: SELECT `task`.*, `employee_det`.`id` as `eid`, `employee_det`.`emp_id`, `employee_det`.`emp_name`, `employee_det`.`mob_no`, `employee_det`.`email_id`, `employee_det`.`department`, `employee_det`.`designation`, `employee_det`.`report_mgr_id`, `employee_det`.`join_dt`, `employee_det`.`work_loc`, `dep_task`.`id` as `taskid`, `dep_task`.`department`, `dep_task`.`task_list`
FROM `task_details` as `task`
LEFT JOIN `employee_det` ON `employee_det`.`id`=`task`.`e_id`
LEFT JOIN `dep_task` ON `dep_task`.`taskid` = `task`.`task_type`
WHERE `task`.`status` = 0
AND `task`.`e_id` = '31'
ORDER BY date(task.created_date) DESC
