<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-11-09 16:58:48 --> Query error: Unknown column 'emp.work_loc' in 'order clause' - Invalid query: SELECT distinct(pro.state)as state, `project_name`
FROM `project_det` as `pro`
ORDER BY `emp`.`work_loc` ASC
ERROR - 2023-11-09 17:28:33 --> Query error: Unknown column 'pro.state' in 'order clause' - Invalid query: SELECT distinct(emp.emp_name)as emp_name, `emp`.`department`, `emp`.`id` as `e_id`
FROM `employee_det` as `emp`
ORDER BY `pro`.`state` ASC
