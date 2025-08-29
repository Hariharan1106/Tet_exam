<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-18 00:50:18 --> Severity: error --> Exception: Call to undefined method Reports_model::getparliments() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 153
ERROR - 2024-04-18 01:11:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` = '2'' at line 3 - Invalid query: SELECT COUNT(*) as registeredcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`con_id` IN()
AND `pcu`.`pc_role` = '2'
ERROR - 2024-04-18 01:11:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` = '2'' at line 3 - Invalid query: SELECT COUNT(*) as registeredcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`con_id` IN()
AND `pcu`.`pc_role` = '2'
ERROR - 2024-04-18 02:19:37 --> Query error: Unknown column 'pc.role' in 'where clause' - Invalid query: SELECT `pc`.*
FROM `pc_users` as `pc`
WHERE `pc`.`con_id` = '1'
AND `pc`.`role` = '2'
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 02:25:52 --> Severity: error --> Exception: Call to undefined method Reports_model::getps_map_details() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 181
ERROR - 2024-04-18 02:26:45 --> Severity: error --> Exception: Call to undefined method Reports_model::getps_map_details() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 181
ERROR - 2024-04-18 02:26:55 --> Severity: error --> Exception: Call to undefined method Reports_model::getps_map_details() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 181
ERROR - 2024-04-18 11:01:52 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ' group_concat(pc.part_no SEPARATOR, group_concat(pc.part_name SEPARATOR
FROM ...' at line 1 - Invalid query: SELECT `pc`.*, group_concat(pc.pid SEPARATOR, group_concat(pc.part_no SEPARATOR, group_concat(pc.part_name SEPARATOR
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 11:02:11 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ' group_concat(pc.part_no SEPARATOR, group_concat(pc.part_name SEPARATOR
FROM ...' at line 1 - Invalid query: SELECT `pc`.*, group_concat(pc.pid SEPARATOR, group_concat(pc.part_no SEPARATOR, group_concat(pc.part_name SEPARATOR
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 11:02:32 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ' group_concat(pc.part_no SEPARATOR, group_concat(pc.part_name SEPARATOR
FROM ...' at line 1 - Invalid query: SELECT `pc`.`d_id`, group_concat(pc.pid SEPARATOR, group_concat(pc.part_no SEPARATOR, group_concat(pc.part_name SEPARATOR
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 11:03:32 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ' group_concat(pc.part_name SEPARATOR
FROM `polling_list` as `pc`
WHERE `pc`.`...' at line 1 - Invalid query: SELECT `pc`.`d_id`, group_concat(pc.pid SEPARATOR ", ") as pid, group_concat(pc.part_no SEPARATOR, group_concat(pc.part_name SEPARATOR
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 11:04:57 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code...' at line 2 - Invalid query: SELECT `pc`.`d_id`, SUBSTRING_INDEX(GROUP_CONCAT(pc.part_no SEPARATOR ", ") as part_no
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 11:05:14 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code...' at line 2 - Invalid query: SELECT `pc`.`d_id`, SUBSTRING_INDEX(GROUP_CONCAT(pc.part_no SEPARATOR
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 11:05:50 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code...' at line 2 - Invalid query: SELECT `pc`.`d_id`, SUBSTRING_INDEX(GROUP_CONCAT(pc.part_no SEPARATOR
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 11:06:01 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code...' at line 2 - Invalid query: SELECT `pc`.`d_id`, SUBSTRING_INDEX(GROUP_CONCAT(pc.part_no SEPARATOR
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 11:06:20 --> Query error: Incorrect parameter count in the call to native function 'SUBSTRING_INDEX' - Invalid query: SELECT `pc`.`d_id`, SUBSTRING_INDEX(GROUP_CONCAT(pc.part_no SEPARATOR ", ")) as part_no
FROM `polling_list` as `pc`
WHERE `pc`.`con_id` = '1'
GROUP BY `pc`.`map_code`
ORDER BY `pc`.`con_id` ASC
ERROR - 2024-04-18 12:03:49 --> Query error: Unknown column 'bd.con_id' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `bd`.`con_id` = '104'
AND `bd`.`map_code` = '10'
ERROR - 2024-04-18 12:03:55 --> Query error: Unknown column 'bd.con_id' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `bd`.`con_id` IS NULL
AND `bd`.`map_code` IS NULL
ERROR - 2024-04-18 12:25:38 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 248
ERROR - 2024-04-18 12:33:08 --> Query error: Unknown column 'pol.con_id' in 'where clause' - Invalid query: UPDATE `polling_list` SET `map_op_id` = '3'
WHERE `pol`.`con_id` = '104'
AND `pol`.`map_code` = '10'
ERROR - 2024-04-18 12:33:58 --> Query error: Unknown column 'pol.con_id' in 'where clause' - Invalid query: UPDATE `polling_list` SET `map_op_id` = '3'
WHERE `pol`.`con_id` = '104'
AND `pol`.`map_code` = '10'
ERROR - 2024-04-18 12:34:43 --> Query error: Unknown column 'pol.con_id' in 'where clause' - Invalid query: UPDATE `polling_list` SET `map_op_id` = '2'
WHERE `pol`.`con_id` = '104'
AND `pol`.`map_code` = '10'
ERROR - 2024-04-18 12:35:43 --> Query error: Unknown column 'pol.con_id' in 'where clause' - Invalid query: UPDATE `polling_list` SET `map_op_id` = '2'
WHERE `pol`.`con_id` = '104'
AND `pol`.`map_code` = '10'
ERROR - 2024-04-18 12:58:08 --> Query error: Unknown column 'pol.map_op_code' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `pol`.`con_id` = '104'
AND `pol`.`map_code` = '313'
AND `pol`.`map_op_code` = 0
ERROR - 2024-04-18 12:58:16 --> Query error: Unknown column 'pol.map_op_code' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `pol`.`con_id` IS NULL
AND `pol`.`map_code` IS NULL
AND `pol`.`map_op_code` = 0
ERROR - 2024-04-18 12:58:36 --> Query error: Unknown column 'pol.map_op_code' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `pol`.`con_id` = '104'
AND `pol`.`map_code` = '480'
AND `pol`.`map_op_code` = 0
ERROR - 2024-04-18 12:58:49 --> Query error: Unknown column 'pol.map_op_code' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `pol`.`con_id` IS NULL
AND `pol`.`map_code` IS NULL
AND `pol`.`map_op_code` = 0
ERROR - 2024-04-18 12:59:04 --> Query error: Unknown column 'pol.map_op_code' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `pol`.`con_id` IS NULL
AND `pol`.`map_code` IS NULL
AND `pol`.`map_op_code` = 0
ERROR - 2024-04-18 12:59:14 --> Query error: Unknown column 'pol.map_op_code' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `pol`.`con_id` = '104'
AND `pol`.`map_code` = '313'
AND `pol`.`map_op_code` = 0
ERROR - 2024-04-18 12:59:20 --> Query error: Unknown column 'pol.map_op_code' in 'where clause' - Invalid query: SELECT `pol`.*
FROM `polling_list` as `pol`
WHERE `pol`.`con_id` IS NULL
AND `pol`.`map_code` IS NULL
AND `pol`.`map_op_code` = 0
ERROR - 2024-04-18 13:10:46 --> Severity: error --> Exception: Call to a member function get_allotted_ps() on null C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 300
ERROR - 2024-04-18 13:14:42 --> Severity: error --> Exception: Call to a member function get_allotted_ps() on null C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 302
ERROR - 2024-04-18 13:15:01 --> Severity: error --> Exception: Call to a member function get_allotted_ps() on null C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 302
ERROR - 2024-04-18 13:21:26 --> Query error: Not unique table/alias: 'constituency' - Invalid query: SELECT `pls`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `pc_users`.`puid` as `puid`, `pc_users`.`reg_id`, `pc_users`.`name`
FROM `polling_list` as `pls`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pcons`.`con_id`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pcons`.`con_id`
LEFT JOIN `pc_users` ON `pc_users`.`puid`=`pls`.`map_op_id`
WHERE `pls`.`con_id` = '104'
AND `pls`.`map_op_id` != 0
ORDER BY `pls`.`con_id` ASC
ERROR - 2024-04-18 13:21:49 --> Query error: Unknown column 'pcons.con_id' in 'on clause' - Invalid query: SELECT `pls`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `pc_users`.`puid` as `puid`, `pc_users`.`reg_id`, `pc_users`.`name`
FROM `polling_list` as `pls`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pcons`.`con_id`
LEFT JOIN `pc_users` ON `pc_users`.`puid`=`pls`.`map_op_id`
WHERE `pls`.`con_id` = '104'
AND `pls`.`map_op_id` != 0
ORDER BY `pls`.`con_id` ASC
ERROR - 2024-04-18 14:41:11 --> Severity: error --> Exception: Too few arguments to function Reports::acps_mapping(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 144
ERROR - 2024-04-18 14:43:39 --> Severity: error --> Exception: Too few arguments to function Reports::acps_mapping(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 144
ERROR - 2024-04-18 14:45:23 --> Query error: Unknown column 'pls.pc_role' in 'where clause' - Invalid query: SELECT `pls`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `pc_users`.`puid` as `puid`, `pc_users`.`reg_id`, `pc_users`.`name`
FROM `polling_list` as `pls`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pls`.`con_id`
LEFT JOIN `pc_users` ON `pc_users`.`puid`=`pls`.`map_op_id`
WHERE `pls`.`con_id` = '8'
AND `pls`.`map_op_id` != 0
AND `pls`.`pc_role` = '4'
ORDER BY `pls`.`con_id` ASC
ERROR - 2024-04-18 19:42:27 --> Severity: error --> Exception: Too few arguments to function Election::acop_registered(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1572
ERROR - 2024-04-18 19:48:37 --> Severity: error --> Exception: Too few arguments to function Election::acop_registered(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1572
ERROR - 2024-04-18 19:49:27 --> Severity: error --> Exception: Too few arguments to function Election::acop_registered(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1572
ERROR - 2024-04-18 19:50:24 --> Severity: error --> Exception: Too few arguments to function Election::acop_registered(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1572
ERROR - 2024-04-18 16:24:39 --> 404 Page Not Found: ../modules/election/controllers/Election/delete_userdetails
ERROR - 2024-04-18 20:03:26 --> Query error: Table 'klelection.employee_det' doesn't exist - Invalid query: UPDATE `employee_det` SET `status` = 0
WHERE `emp_id` IS NULL
ERROR - 2024-04-18 20:05:47 --> Severity: error --> Exception: Too few arguments to function Election::acop_registered(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1572
ERROR - 2024-04-18 20:27:16 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 2279
ERROR - 2024-04-18 23:16:52 --> Severity: error --> Exception: Too few arguments to function Reports_model::get_allotted_ps(), 1 passed in C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php on line 373 and exactly 2 expected C:\xampp\htdocs\klelection\application\modules\reports\models\Reports_model.php 193
ERROR - 2024-04-18 23:23:59 --> Severity: error --> Exception: Too few arguments to function Reports_model::get_allotted_ps(), 1 passed in C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php on line 390 and exactly 2 expected C:\xampp\htdocs\klelection\application\modules\reports\models\Reports_model.php 193
ERROR - 2024-04-18 19:54:19 --> 404 Page Not Found: ../modules/reports/controllers/Reports/get_operato
ERROR - 2024-04-18 23:24:23 --> Severity: error --> Exception: Too few arguments to function Reports_model::get_allotted_ps(), 1 passed in C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php on line 390 and exactly 2 expected C:\xampp\htdocs\klelection\application\modules\reports\models\Reports_model.php 193
