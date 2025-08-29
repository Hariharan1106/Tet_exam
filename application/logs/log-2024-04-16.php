<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-16 00:24:57 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pc`.`pc_role` IN('1')' at line 5 - Invalid query: SELECT `pc`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `constituency`.`pc_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `pc_users` as `pc`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`pc_id` IN()
AND `pc`.`pc_role` IN('1')
ERROR - 2024-04-16 00:33:58 --> Severity: error --> Exception: Call to undefined method Election_model::getzone_users() C:\xampp\htdocs\klelection\application\modules\zone\controllers\Zone.php 74
ERROR - 2024-04-16 00:34:08 --> Severity: error --> Exception: Call to a member function getzone_users() on null C:\xampp\htdocs\klelection\application\modules\zone\controllers\Zone.php 74
ERROR - 2024-04-16 00:34:22 --> Severity: error --> Exception: Call to a member function getzone_users() on null C:\xampp\htdocs\klelection\application\modules\zone\controllers\Zone.php 74
ERROR - 2024-04-16 00:34:23 --> Severity: error --> Exception: Call to a member function getzone_users() on null C:\xampp\htdocs\klelection\application\modules\zone\controllers\Zone.php 74
ERROR - 2024-04-16 00:34:24 --> Severity: error --> Exception: Call to a member function getzone_users() on null C:\xampp\htdocs\klelection\application\modules\zone\controllers\Zone.php 74
ERROR - 2024-04-16 01:01:35 --> Query error: Unknown column 'pc.reg_by' in 'where clause' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `pc`.`reg_by` IS NULL
ERROR - 2024-04-16 01:01:57 --> Query error: Unknown column 'pc.con_id' in 'on clause' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `zd`.`z_id` = '1'
ERROR - 2024-04-16 01:02:13 --> Query error: Unknown column 'pc.con_id' in 'on clause' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pc`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `zd`.`z_id` = '1'
ERROR - 2024-04-16 01:02:16 --> Query error: Unknown column 'zd.con_id' in 'on clause' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `constituency` ON `constituency`.`cid`=`zd`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `zd`.`z_id` = '1'
ERROR - 2024-04-16 01:02:18 --> Query error: Unknown column 'zd.con_id' in 'on clause' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `constituency` ON `constituency`.`cid`=`zd`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `zd`.`z_id` = '1'
ERROR - 2024-04-16 01:02:18 --> Query error: Unknown column 'zd.con_id' in 'on clause' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `constituency` ON `constituency`.`cid`=`zd`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `zd`.`z_id` = '1'
ERROR - 2024-04-16 01:03:46 --> Query error: Not unique table/alias: 'parliment_constitution' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`zd`.`pc_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `zd`.`z_id` = '1'
ERROR - 2024-04-16 01:04:12 --> Query error: Unknown column 'constituency.cid' in 'field list' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `zd`.`z_id` = '1'
ERROR - 2024-04-16 01:04:39 --> Query error: Unknown column 'zd.con_id' in 'on clause' - Invalid query: SELECT `zd`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`, `constituency`.`d_id`, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`
FROM `zone_details` as `zd`
LEFT JOIN `constituency` ON `constituency`.`cid`=`zd`.`con_id`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
WHERE `zd`.`z_id` = '1'
ERROR - 2024-04-16 01:10:17 --> Query error: Unknown column 'constituency.pc_id' in 'on clause' - Invalid query: SELECT `con`.*, `parliment_constitution`.`pcid`, `parliment_constitution`.`pc_name`, `zone_details`.`zid`, `zone_details`.`pc_id`, `zone_details`.`z_id`
FROM `constituency` as `con`
LEFT JOIN `parliment_constitution` ON `parliment_constitution`.`pcid`=`constituency`.`pc_id`
LEFT JOIN `zone_details` ON `zone_details`.`pc_id`=`constituency`.`pc_id`
WHERE `zone_details`.`z_id` = '1'
ERROR - 2024-04-16 01:34:09 --> Severity: error --> Exception: syntax error, unexpected end of file C:\xampp\htdocs\klelection\application\modules\zone\views\zone_dashboard.php 197
ERROR - 2024-04-16 01:34:42 --> Severity: error --> Exception: syntax error, unexpected end of file C:\xampp\htdocs\klelection\application\modules\zone\views\zone_dashboard.php 202
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:49 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> preg_match() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Cell\DefaultValueBinder.php 95
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> mb_substr() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\application\third_party\PHPExcel\Shared\String.php 575
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\klelection\system\core\Exceptions.php:271) C:\xampp\htdocs\klelection\application\modules\zone\controllers\Zone.php 195
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\klelection\system\core\Exceptions.php:271) C:\xampp\htdocs\klelection\application\modules\zone\controllers\Zone.php 196
ERROR - 2024-04-16 01:42:50 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\klelection\system\core\Exceptions.php:271) C:\xampp\htdocs\klelection\application\modules\zone\controllers\Zone.php 197
ERROR - 2024-04-16 01:54:16 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')' at line 3 - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
ERROR - 2024-04-16 01:57:15 --> Severity: error --> Exception: Call to a member function getcounts() on null C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1888
ERROR - 2024-04-16 01:57:51 --> Severity: error --> Exception: Call to a member function getcounts() on null C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1888
ERROR - 2024-04-16 01:57:52 --> Severity: error --> Exception: Call to a member function getcounts() on null C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1888
ERROR - 2024-04-16 01:58:10 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')' at line 3 - Invalid query: SELECT count(*) as total, sum(case when pc_role = '1' then 1 else 0 end) AS akaccount, sum(case when pc_role = '2' then 1 else 0 end) AS acoperator, sum(case when pc_role = '3' then 1 else 0 end) AS inaccount, sum(case when pc_role = '4' then 1 else 0 end) AS insupcount
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
ERROR - 2024-04-16 02:04:18 --> Severity: error --> Exception: Call to a member function getac_details() on null C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1903
ERROR - 2024-04-16 10:43:03 --> Severity: error --> Exception: syntax error, unexpected '<' C:\xampp\htdocs\klelection\application\modules\election\views\registeredusers.php 82
ERROR - 2024-04-16 10:43:33 --> Severity: error --> Exception: syntax error, unexpected '<' C:\xampp\htdocs\klelection\application\modules\election\views\registeredusers.php 82
ERROR - 2024-04-16 16:04:11 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0' at line 3 - Invalid query: SELECT COUNT(DISTINCT pc_id)  as pcregisterd
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0
ERROR - 2024-04-16 16:11:00 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0' at line 3 - Invalid query: SELECT COUNT(DISTINCT pc_id)  as pcregisterd
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0
ERROR - 2024-04-16 16:13:48 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0' at line 3 - Invalid query: SELECT COUNT(DISTINCT pc_id)  as pcregisterd
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0
ERROR - 2024-04-16 16:13:49 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0' at line 3 - Invalid query: SELECT COUNT(DISTINCT pc_id)  as pcregisterd
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0
ERROR - 2024-04-16 16:14:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0' at line 3 - Invalid query: SELECT COUNT(DISTINCT pc_id)  as pcregisterd
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0
ERROR - 2024-04-16 16:16:13 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0' at line 3 - Invalid query: SELECT COUNT(DISTINCT pc_id)  as pcregisterd
FROM `pc_users` as `pcu`
WHERE `pcu`.`pc_id` IN()
AND `pcu`.`pc_role` IN('1', '2', '3', '4')
AND `pcu`.`pc_id` != 0
ERROR - 2024-04-16 13:11:51 --> 404 Page Not Found: ../modules/election/controllers/Election/images
ERROR - 2024-04-16 13:18:58 --> 404 Page Not Found: ../modules/election/controllers/Election/images
ERROR - 2024-04-16 13:27:33 --> 404 Page Not Found: ../modules/election/controllers/Election/images
ERROR - 2024-04-16 16:05:30 --> 404 Page Not Found: ../modules/election/controllers/Election/images
ERROR - 2024-04-16 16:06:27 --> 404 Page Not Found: ../modules/election/controllers/Election/images
ERROR - 2024-04-16 16:06:33 --> 404 Page Not Found: ../modules/election/controllers/Election/webcast_dashboard
ERROR - 2024-04-16 16:15:30 --> Severity: error --> Exception: syntax error, unexpected '.' C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1992
ERROR - 2024-04-16 22:52:40 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 395
ERROR - 2024-04-16 20:20:09 --> 404 Page Not Found: ../modules/survey/controllers/Survey/get_evmcount
ERROR - 2024-04-16 20:20:42 --> 404 Page Not Found: ../modules/survey/controllers/Survey/get_evmcount
ERROR - 2024-04-16 20:20:45 --> 404 Page Not Found: ../modules/survey/controllers/Survey/get_evmcount
ERROR - 2024-04-16 20:21:15 --> 404 Page Not Found: ../modules/survey/controllers/Survey/get_evmcount
ERROR - 2024-04-16 20:21:22 --> 404 Page Not Found: ../modules/survey/controllers/Survey/get_evmcount
ERROR - 2024-04-16 20:58:50 --> Severity: error --> Exception: syntax error, unexpected 'else' (T_ELSE), expecting function (T_FUNCTION) or const (T_CONST) C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 389
ERROR - 2024-04-16 21:13:09 --> 404 Page Not Found: ../modules/election/controllers/Election/images
ERROR - 2024-04-16 21:34:37 --> Severity: error --> Exception: syntax error, unexpected '$inps' (T_VARIABLE), expecting ')' C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 375
ERROR - 2024-04-16 21:35:11 --> Severity: error --> Exception: syntax error, unexpected '$inps' (T_VARIABLE), expecting ')' C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 375
ERROR - 2024-04-16 21:35:39 --> Severity: error --> Exception: syntax error, unexpected '$inps' (T_VARIABLE), expecting ')' C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 375
ERROR - 2024-04-16 21:36:14 --> Severity: error --> Exception: syntax error, unexpected '$inps' (T_VARIABLE), expecting ')' C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 375
ERROR - 2024-04-16 21:37:07 --> Severity: error --> Exception: syntax error, unexpected '$inps' (T_VARIABLE), expecting ')' C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 375
ERROR - 2024-04-16 21:37:33 --> Severity: error --> Exception: syntax error, unexpected '$inps' (T_VARIABLE), expecting ')' C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 375
ERROR - 2024-04-16 21:39:07 --> Severity: error --> Exception: syntax error, unexpected '$inps' (T_VARIABLE), expecting ')' C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 375
ERROR - 2024-04-16 21:39:25 --> Severity: error --> Exception: syntax error, unexpected '$inps' (T_VARIABLE), expecting ')' C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 375
ERROR - 2024-04-16 22:06:26 --> 404 Page Not Found: ../modules/survey/controllers/Survey/evmform_reports
ERROR - 2024-04-16 22:07:02 --> 404 Page Not Found: ../modules/survey/controllers/Survey/evmform_reports
ERROR - 2024-04-16 22:07:06 --> 404 Page Not Found: ../modules/survey/controllers/Survey/evmform_reports
