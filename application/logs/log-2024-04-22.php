<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-22 00:09:06 --> Query error: Unknown column 'pls.con_id' in 'on clause' - Invalid query: SELECT `pc`.`map_code`, `pc`.`map_op_id`, GROUP_CONCAT(pc.pid) as pid, GROUP_CONCAT(pc.part_no) as part_no, GROUP_CONCAT(pc.part_name) as part_name, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `pc_users`.`puid` as `puid`, `pc_users`.`reg_id`, `pc_users`.`name`, `pc_users`.`pc_role`, `pc_users`.`ps_id`
FROM `polling_list` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pls`.`con_id`
LEFT JOIN `pc_users` ON `pc_users`.`puid`=`pls`.`map_sup_id`
WHERE `pc`.`map_op_id` != 0
AND `pc`.`map_code` != ''
GROUP BY `pc`.`map_code`
ERROR - 2024-04-22 00:49:45 --> Severity: error --> Exception: Cell coordinate can not be a range of cells. C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Worksheet.php 1178
ERROR - 2024-04-22 00:50:13 --> Severity: error --> Exception: Cell coordinate can not be a range of cells. C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Worksheet.php 1178
ERROR - 2024-04-22 00:50:16 --> Severity: error --> Exception: Cell coordinate can not be a range of cells. C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Worksheet.php 1178
ERROR - 2024-04-22 00:50:28 --> Severity: error --> Exception: Cell coordinate can not be a range of cells. C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Worksheet.php 1178
ERROR - 2024-04-22 00:57:18 --> Severity: error --> Exception: Cell coordinate can not be a range of cells. C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Worksheet.php 1178
ERROR - 2024-04-22 15:08:03 --> Severity: error --> Exception: Call to undefined method Election_model::getps_count() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1490
ERROR - 2024-04-22 15:15:51 --> Query error: Unknown column 'pcu.map_op_id' in 'where clause' - Invalid query: SELECT distinct(count(map_op_id)) as op_mapped
FROM `polling_list` as `pc`
WHERE `pcu`.`map_op_id` != '0'
AND `pc`.`con_id` IN('1', '2', '3', '4', '5', '6', '7')
ERROR - 2024-04-22 16:15:19 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'DISTINCT(cid) as cid
FROM `constituency` as `cons`
LEFT JOIN `constituency` O...' at line 1 - Invalid query: SELECT `pls`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `pc_users`.`puid` as `puid`, `pc_users`.`reg_id`, `pc_users`.`name`, `pc_users`.`pc_role`, DISTINCT(cid) as cid
FROM `constituency` as `cons`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pls`.`con_id`
LEFT JOIN `pc_users` ON `pc_users`.`puid`=`pls`.`map_op_id`
WHERE `cons`.`pc_id` = '9'
ERROR - 2024-04-22 16:16:45 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'DISTINCT(cid) as cid
FROM `constituency` as `cons`
LEFT JOIN `constituency` O...' at line 1 - Invalid query: SELECT `pls`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `pc_users`.`puid` as `puid`, `pc_users`.`reg_id`, `pc_users`.`name`, `pc_users`.`pc_role`, DISTINCT(cid) as cid
FROM `constituency` as `cons`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pls`.`con_id`
LEFT JOIN `pc_users` ON `pc_users`.`puid`=`pls`.`map_op_id`
WHERE `cons`.`pc_id` = '9'
ERROR - 2024-04-22 16:19:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pls`.`map_op_id` != '0'
AND `pc_users`.`pc_role` = '2'
ORDER BY `pls`....' at line 6 - Invalid query: SELECT `pls`.*, `district`.`did` as `did`, `district`.`dist_name`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `pc_users`.`puid` as `puid`, `pc_users`.`reg_id`, `pc_users`.`name`, `pc_users`.`pc_role`
FROM `polling_list` as `pls`
LEFT JOIN `district` ON `district`.`did`=`pls`.`d_id`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pls`.`con_id`
LEFT JOIN `pc_users` ON `pc_users`.`puid`=`pls`.`map_op_id`
WHERE `pls`.`con_id` IN()
AND `pls`.`map_op_id` != '0'
AND `pc_users`.`pc_role` = '2'
ORDER BY `pls`.`con_id` ASC
ERROR - 2024-04-22 16:19:57 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pls`.`map_op_id` != '0'
AND `pc_users`.`pc_role` = '2'
ORDER BY `pls`....' at line 6 - Invalid query: SELECT `pls`.*, `district`.`did` as `did`, `district`.`dist_name`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `pc_users`.`puid` as `puid`, `pc_users`.`reg_id`, `pc_users`.`name`, `pc_users`.`pc_role`
FROM `polling_list` as `pls`
LEFT JOIN `district` ON `district`.`did`=`pls`.`d_id`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pls`.`con_id`
LEFT JOIN `pc_users` ON `pc_users`.`puid`=`pls`.`map_op_id`
WHERE `pls`.`con_id` IN()
AND `pls`.`map_op_id` != '0'
AND `pc_users`.`pc_role` = '2'
ORDER BY `pls`.`con_id` ASC
ERROR - 2024-04-22 23:06:22 --> Severity: error --> Exception: Call to undefined method Election_model::getps_count() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1491
ERROR - 2024-04-22 20:40:41 --> 404 Page Not Found: ../modules/assembly/controllers/Assembly/getcons_operators
ERROR - 2024-04-22 20:45:21 --> Severity: error --> Exception: syntax error, unexpected 'getcons_operators' (T_STRING), expecting function (T_FUNCTION) or const (T_CONST) C:\xampp\htdocs\klelection\application\modules\assembly\controllers\Assembly.php 706
ERROR - 2024-04-22 21:32:43 --> Severity: error --> Exception: syntax error, unexpected ''/idcards/essential_service/ES' (T_CONSTANT_ENCAPSED_STRING) C:\xampp\htdocs\klelection\application\modules\assembly\controllers\Assembly.php 742
