<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-21 03:08:26 --> Query error: Unknown column 'id' in 'where clause' - Invalid query: UPDATE `polling_list` SET `map_sup_id` = '9'
WHERE `id` IN('2877', '2719')
ERROR - 2024-04-21 03:09:17 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 255
ERROR - 2024-04-21 03:13:55 --> Severity: Warning --> Illegal string offset 'lock_eb' C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 257
ERROR - 2024-04-21 03:13:55 --> Severity: Warning --> Illegal string offset 'lock_eb' C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 257
ERROR - 2024-04-21 03:14:16 --> Severity: Warning --> Illegal string offset 'lock_eb' C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 257
ERROR - 2024-04-21 03:14:16 --> Severity: Warning --> Illegal string offset 'lock_eb' C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 257
ERROR - 2024-04-21 03:14:41 --> Severity: Warning --> Illegal string offset 'lock_eb' C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 259
ERROR - 2024-04-21 03:14:41 --> Severity: Warning --> Illegal string offset 'lock_eb' C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 259
ERROR - 2024-04-21 03:16:47 --> Severity: error --> Exception: Too few arguments to function Reports::inacps_mapping(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 194
ERROR - 2024-04-21 03:19:41 --> Severity: error --> Exception: Too few arguments to function Reports::inacps_mapping(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 194
ERROR - 2024-04-21 04:51:56 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 271
ERROR - 2024-04-21 04:59:53 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 271
ERROR - 2024-04-21 02:04:28 --> Severity: error --> Exception: syntax error, unexpected 'else' (T_ELSE) C:\xampp\htdocs\klelection\application\modules\assembly\controllers\Assembly.php 571
ERROR - 2024-04-21 05:40:45 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:41:37 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:42:47 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:43:40 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:49:33 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:49:39 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:49:44 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:50:42 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:54:49 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 05:55:19 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` = '2'' at line 6 - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`con_id` IN()
AND `pc`.`pc_role` = '2'
ERROR - 2024-04-21 06:19:17 --> Severity: error --> Exception: syntax error, unexpected '/' C:\xampp\htdocs\klelection\application\modules\assembly\models\Assembly_model.php 114
ERROR - 2024-04-21 06:20:33 --> Query error: Unknown column 'pc.part_no' in 'field list' - Invalid query: SELECT `pc`.`part_no`, `pc`.`ps_name`
FROM `pc_users` as `pc`
ERROR - 2024-04-21 06:21:36 --> Query error: Unknown column 'pc.ps_name' in 'field list' - Invalid query: SELECT `pc`.`pid`, `pc`.`part_no`, `pc`.`ps_name`
FROM `polling_list` as `pc`
WHERE `pc`.`pid` IN('1,100')
ERROR - 2024-04-21 06:25:14 --> Severity: Warning --> Illegal string offset 'PCDId' C:\xampp\htdocs\klelection\application\modules\assembly\models\Assembly_model.php 110
