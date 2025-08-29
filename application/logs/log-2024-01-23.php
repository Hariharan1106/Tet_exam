<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-01-23 15:36:11 --> Query error: Unknown column 'man.dept_name' in 'field list' - Invalid query: SELECT distinct(man.dept_name) as dept_name
FROM `department_det` as `man`
ORDER BY `man`.`dept_name` ASC
ERROR - 2024-01-23 15:36:34 --> Query error: Unknown column 'man.dept_name' in 'order clause' - Invalid query: SELECT distinct(man.department_name) as dept_name
FROM `department_det` as `man`
ORDER BY `man`.`dept_name` ASC
