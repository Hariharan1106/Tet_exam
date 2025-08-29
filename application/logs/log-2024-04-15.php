<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-15 01:17:57 --> Query error: Column 'reg_id' cannot be null - Invalid query: INSERT INTO `pc_users` (`con_id`, `reg_id`, `name`, `email_id`, `phone_no`, `whaspp_no`, `voter_id`, `aadhar_no`, `df`, `status`, `pc_role`, `photo`, `reg_by`, `agree`) VALUES ('0', NULL, '23', '', '3223423423', '2342345464', '', '456456456456', 0, 1, '0', 'USER_18314.png', '18', 1)
ERROR - 2024-04-15 01:48:45 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '*) as registeredcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`reg_by` = '74'' at line 1 - Invalid query: SELECT pcu.COUNT(*) as registeredcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`reg_by` = '74'
ERROR - 2024-04-15 02:03:45 --> Severity: error --> Exception: Call to a member function getaccon_details() on null C:\xampp\htdocs\klelection\application\modules\assembly\controllers\Assembly.php 48
ERROR - 2024-04-15 02:15:27 --> Severity: error --> Exception: Call to a member function getaccon_details() on null C:\xampp\htdocs\klelection\application\modules\assembly\controllers\Assembly.php 48
ERROR - 2024-04-15 02:16:01 --> Severity: error --> Exception: Call to a member function getaccon_details() on null C:\xampp\htdocs\klelection\application\modules\assembly\controllers\Assembly.php 48
ERROR - 2024-04-15 08:31:34 --> 404 Page Not Found: ../modules/assembly/controllers/Assembly/registeredusers
ERROR - 2024-04-15 08:57:22 --> 404 Page Not Found: ../modules/assembly/controllers/Assembly/index
ERROR - 2024-04-15 09:02:02 --> 404 Page Not Found: ../modules/assembly/controllers/Assembly/registeredusers
ERROR - 2024-04-15 09:26:58 --> 404 Page Not Found: ../modules/assembly/controllers/Assembly/registeredusers
ERROR - 2024-04-15 09:37:03 --> Severity: error --> Exception: syntax error, unexpected '}' C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1176
ERROR - 2024-04-15 18:20:18 --> Query error: Unknown column 'pd.pc_id' in 'where clause' - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pd`.`pc_id` IN(Array, Array, Array, Array, Array)
ERROR - 2024-04-15 18:20:27 --> Query error: Unknown column 'Array' in 'where clause' - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN(Array, Array, Array, Array, Array)
ERROR - 2024-04-15 18:25:00 --> Query error: Unknown column 'Array' in 'where clause' - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN(Array)
ERROR - 2024-04-15 18:27:17 --> Severity: error --> Exception: syntax error, unexpected '=' C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 45
ERROR - 2024-04-15 18:27:23 --> Severity: error --> Exception: syntax error, unexpected '=' C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 45
ERROR - 2024-04-15 18:29:27 --> Severity: Warning --> implode(): Invalid arguments passed C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 51
ERROR - 2024-04-15 18:31:06 --> Severity: Warning --> implode(): Invalid arguments passed C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 66
ERROR - 2024-04-15 18:31:25 --> Severity: error --> Exception: syntax error, unexpected '=>' (T_DOUBLE_ARROW), expecting ',' or ')' C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 66
ERROR - 2024-04-15 18:31:37 --> Severity: error --> Exception: syntax error, unexpected '=>' (T_DOUBLE_ARROW) C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 66
ERROR - 2024-04-15 18:31:53 --> Severity: error --> Exception: syntax error, unexpected ',' C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 66
ERROR - 2024-04-15 18:32:06 --> Severity: Warning --> implode(): Invalid arguments passed C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 66
ERROR - 2024-04-15 18:35:26 --> Severity: Warning --> explode() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 40
ERROR - 2024-04-15 18:35:26 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')' at line 3 - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
ERROR - 2024-04-15 18:36:58 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')' at line 3 - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
ERROR - 2024-04-15 18:39:06 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')' at line 3 - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
ERROR - 2024-04-15 18:39:07 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')' at line 3 - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
ERROR - 2024-04-15 18:39:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')' at line 3 - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
ERROR - 2024-04-15 19:08:32 --> Query error: Unknown column 'count' in 'field list' - Invalid query: SELECT DISTINCT(count) as pcregisterd
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN('Array\'2\',\'1\',\'4\',\'3\',\'5\',')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0
ERROR - 2024-04-15 15:44:21 --> 404 Page Not Found: ../modules/election/controllers/Election/images
ERROR - 2024-04-15 20:13:42 --> Query error: Unknown column 'pcu.pc_id' in 'where clause' - Invalid query: SELECT `pc`.*, `users`.`id`, `users`.`name` as `regname`, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `users` ON `users`.`id`=`pc`.`reg_by`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pcu`.`pc_id` IN('\'2\',\'1\',\'4\',\'3\',\'5\',')
AND `pc`.`pc_role` = '1'
ERROR - 2024-04-15 20:16:54 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ''\'2\',\'1\',\'4\',\'3\',\'5\','
AND `pc`.`pc_role` = '1'' at line 5 - Invalid query: SELECT `pc`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE pc.pc_id in '\'2\',\'1\',\'4\',\'3\',\'5\','
AND `pc`.`pc_role` = '1'
ERROR - 2024-04-15 20:21:22 --> Severity: error --> Exception: Function name must be a string C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 118
ERROR - 2024-04-15 20:21:31 --> Severity: Warning --> implode(): Invalid arguments passed C:\xampp\htdocs\klelection\application\modules\zone\models\Zone_model.php 118
ERROR - 2024-04-15 22:09:04 --> 404 Page Not Found: ../modules/zone/controllers/Zone/zonedashboard_export
ERROR - 2024-04-15 22:27:14 --> 404 Page Not Found: ../modules/election/controllers/Election/images
ERROR - 2024-04-15 22:31:06 --> 404 Page Not Found: ../modules/election/controllers/Election/images
