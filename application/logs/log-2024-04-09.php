<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-09 10:34:59 --> 404 Page Not Found: ../modules/election/controllers/Election/ac_reports
ERROR - 2024-04-09 11:48:15 --> 404 Page Not Found: ../modules/election/controllers/Election/update_ps_details
ERROR - 2024-04-09 15:27:20 --> Query error: Unknown column 'pd.pid' in 'where clause' - Invalid query: UPDATE `polling_list` SET `crit_status` = '1', `status` = 1
WHERE `pd`.`pid` = '790'
AND `pd`.`df` = 0
AND `status` = 0
AND `crit_status` = 0
ERROR - 2024-04-09 15:28:40 --> Query error: Unknown column 'pd.pid' in 'where clause' - Invalid query: UPDATE `polling_list` SET `crit_status` = '1', `status` = 1
WHERE `pd`.`pid` = '790'
AND `pd`.`df` = 0
AND `status` = 0
AND `crit_status` = 0
ERROR - 2024-04-09 15:33:56 --> Query error: Unknown column 'pd.pid' in 'where clause' - Invalid query: UPDATE `polling_list` SET `crit_status` = '1', `status` = 1
WHERE `pd`.`pid` = '790'
AND `pd`.`df` = 0
AND `status` = 0
AND `crit_status` = 0
ERROR - 2024-04-09 15:36:01 --> Query error: Unknown column 'pd.pid' in 'where clause' - Invalid query: UPDATE `polling_list` SET `crit_status` = '1', `status` = 1
WHERE `pd`.`pid` = '791'
AND `pd`.`df` = 0
AND `status` = 0
AND `crit_status` = 0
ERROR - 2024-04-09 12:47:18 --> 404 Page Not Found: ../modules/election/controllers/Election/ac_reports
ERROR - 2024-04-09 12:57:26 --> 404 Page Not Found: ../modules/election/controllers/Election/ac_reports
ERROR - 2024-04-09 12:57:27 --> 404 Page Not Found: ../modules/election/controllers/Election/ac_reports
ERROR - 2024-04-09 16:27:42 --> Severity: error --> Exception: Call to undefined method Election_model::getassembly_reports() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 957
ERROR - 2024-04-09 16:27:42 --> Severity: error --> Exception: Call to undefined method Election_model::getassembly_reports() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 957
ERROR - 2024-04-09 16:27:43 --> Severity: error --> Exception: Call to undefined method Election_model::getassembly_reports() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 957
ERROR - 2024-04-09 16:29:06 --> Severity: error --> Exception: Call to undefined method Election_model::getassembly_reports() C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 957
ERROR - 2024-04-09 13:07:52 --> 404 Page Not Found: /index
ERROR - 2024-04-09 16:51:01 --> Severity: error --> Exception: Too few arguments to function Election::aseembly_reports(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 947
ERROR - 2024-04-09 17:09:52 --> Severity: error --> Exception: Too few arguments to function Election::aseembly_reports(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 947
ERROR - 2024-04-09 17:11:09 --> Severity: error --> Exception: Too few arguments to function Election::aseembly_reports(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 947
ERROR - 2024-04-09 17:11:35 --> Severity: error --> Exception: Too few arguments to function Election::aseembly_reports(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 947
ERROR - 2024-04-09 17:11:40 --> Severity: error --> Exception: Too few arguments to function Election_model::getassembly_reports(), 1 passed in C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php on line 969 and exactly 2 expected C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 227
ERROR - 2024-04-09 17:12:09 --> Severity: error --> Exception: Too few arguments to function Election::aseembly_reports(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 947
ERROR - 2024-04-09 17:12:55 --> Severity: error --> Exception: Too few arguments to function Election_model::getassembly_reports(), 1 passed in C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php on line 969 and exactly 2 expected C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 227
ERROR - 2024-04-09 17:13:09 --> Severity: error --> Exception: Too few arguments to function Election_model::getassembly_reports(), 1 passed in C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php on line 969 and exactly 2 expected C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 227
ERROR - 2024-04-09 17:13:46 --> Query error: Unknown column 'Array' in 'where clause' - Invalid query: SELECT `pcons`.*, `constituency`.`cid` as `cid`, `constituency`.`con_name`
FROM `polling_list` as `pcons`
LEFT JOIN `constituency` ON `constituency`.`cid`=`pcons`.`con_id`
WHERE `pcons`.`d_id` = '1'
AND `pcons`.`con_id` = Array
ERROR - 2024-04-09 17:20:03 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\election\views\aseembly_reports.php 115
ERROR - 2024-04-09 20:43:35 --> Severity: error --> Exception: Call to undefined method Reports_model::get_all_assembly_reports() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 90
ERROR - 2024-04-09 20:53:23 --> Severity: error --> Exception: Call to undefined method Reports_model::getpolling_list_data() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 35
ERROR - 2024-04-09 22:21:46 --> Severity: error --> Exception: Call to undefined method Reports_model::getpolling_list_data() C:\xampp\htdocs\klelection\application\modules\reports\controllers\Reports.php 35
ERROR - 2024-04-09 20:33:25 --> 404 Page Not Found: ../modules/election/controllers/Election/registration
ERROR - 2024-04-09 21:34:10 --> 404 Page Not Found: ../modules/election/controllers/Election/insert_reg_details
