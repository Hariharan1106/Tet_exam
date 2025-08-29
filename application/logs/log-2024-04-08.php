<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-08 00:24:01 --> Severity: error --> Exception: Call to undefined method Election_model::getpolling_list_data() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 797
ERROR - 2024-04-08 00:45:12 --> Query error: Table 'klelection.polling_data' doesn't exist - Invalid query: SELECT `pd`.*, `district`.`did` as `did`, `district`.`dist_name`, `constituency`.`cid` as `cid`, `constituency`.`con_name`
FROM `polling_data` as `pd`
LEFT JOIN `district` ON `district`.`did`=`pd`.`d_id`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pd`.`con_id`
WHERE `pd`.`d_id` = '1'
ORDER BY `pd`.`part_name` ASC
ERROR - 2024-04-08 01:48:53 --> Query error: Unknown column 'pd.pid' in 'where clause' - Invalid query: UPDATE `polling_list` SET `crit_status` = '1', `status` = 1
WHERE `pd`.`pid` = '594'
AND `pd`.`d_id` = '1'
AND `pd`.`part_no` = '1'
AND `pd`.`status` = 0
AND `pd`.`crit_status` = 0
ERROR - 2024-04-08 11:36:13 --> Query error: Unknown column 'pd.df' in 'where clause' - Invalid query: SELECT `pd`.*, `district`.`did` as `did`, `district`.`dist_name`, `constituency`.`cid` as `cid`, `constituency`.`con_name`
FROM `polling_list` as `pd`
LEFT JOIN `district` ON `district`.`did`=`pd`.`d_id`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pd`.`con_id`
WHERE `pd`.`d_id` = '2'
AND `pd`.`df` = 0
ORDER BY `pd`.`part_no` ASC, `constituency`.`con_name` ASC
ERROR - 2024-04-08 16:42:08 --> Severity: error --> Exception: syntax error, unexpected '.' C:\xampp\htdocs\klelection\application\modules\election\views\district_dashboard.php 15
ERROR - 2024-04-08 19:28:16 --> Query error: Column 'con_id' in field list is ambiguous - Invalid query: SELECT distinct(con_id) as conid
FROM `polling_list` as `pcons`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pcons`.`con_id`
WHERE `pcons`.`d_id` = '1'
ERROR - 2024-04-08 19:29:07 --> Query error: Column 'con_id' in field list is ambiguous - Invalid query: SELECT distinct(con_id)
FROM `polling_list` as `pcons`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pcons`.`con_id`
WHERE `pcons`.`d_id` = '1'
