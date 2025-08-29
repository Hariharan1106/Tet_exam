<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-12-29 06:12:42 --> 404 Page Not Found: /index
ERROR - 2023-12-29 06:12:42 --> 404 Page Not Found: /index
ERROR - 2023-12-29 06:12:42 --> 404 Page Not Found: /index
ERROR - 2023-12-29 08:48:38 --> 404 Page Not Found: /index
ERROR - 2023-12-29 08:48:38 --> 404 Page Not Found: /index
ERROR - 2023-12-29 08:48:38 --> 404 Page Not Found: /index
ERROR - 2023-12-29 08:49:07 --> 404 Page Not Found: /index
ERROR - 2023-12-29 08:49:07 --> 404 Page Not Found: /index
ERROR - 2023-12-29 08:49:07 --> 404 Page Not Found: /index
ERROR - 2023-12-29 09:00:16 --> 404 Page Not Found: /index
ERROR - 2023-12-29 09:00:16 --> 404 Page Not Found: /index
ERROR - 2023-12-29 09:00:16 --> 404 Page Not Found: /index
ERROR - 2023-12-29 15:21:39 --> Query error: Unknown column 'department' in 'field list' - Invalid query: UPDATE `managers` SET `emp_name` = 'Satheesh K', `email_id` = 'satheesh@inetcsc.com', `designation` = 'Material Manager', `department` = 'Material And Logistics'
WHERE `emp_id` = ''
ERROR - 2023-12-29 16:26:48 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '(CAST(emp_id as SIGNED)) AS emp_id, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`...' at line 1 - Invalid query: SELECT `emp`.`id`, emp.(CAST(emp_id as SIGNED)) AS emp_id, `emp`.`emp_name`, `emp`.`mob_no`, `emp`.`email_id`, `emp`.`department`, `emp`.`designation`, `emp`.`report_mgr_id`, `emp`.`join_dt`, `emp`.`work_loc`, `managers`.`id` as `mid`, `managers`.`emp_name` as `reprt_mger_name`
FROM `employee_det` as `emp`
LEFT JOIN `managers` ON `managers`.`id`=`emp`.`report_mgr_id`
WHERE `emp`.`role_type` = 3
AND `emp`.`status` = 1
ORDER BY `emp_id` ASC
