<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-12 08:27:57 --> 404 Page Not Found: ../modules/election/controllers/Election/getdistrict_prepoll
ERROR - 2024-04-12 08:27:58 --> 404 Page Not Found: ../modules/election/controllers/Election/getdistrict_prepoll
ERROR - 2024-04-12 08:29:36 --> 404 Page Not Found: ../modules/election/controllers/Election/getdistrict_prepoll
ERROR - 2024-04-12 13:25:54 --> Query error: Unknown column 'pd.crit_status' in 'where clause' - Invalid query: SELECT `bd`.*, `district`.`did` as `did`, `district`.`dist_name`, `constituency`.`cid` as `cid`, `constituency`.`con_name`
FROM `blocks_data` as `bd`
LEFT JOIN `district` ON `district`.`did`=`bd`.`d_id`
LEFT JOIN `constituency` ON `constituency`.`cid`=`bd`.`con_id`
WHERE `pd`.`crit_status` IS NULL
AND `pd`.`con_id` IS NULL
AND `bd`.`d_id` = '1'
ERROR - 2024-04-12 14:40:31 --> Severity: error --> Exception: Too few arguments to function Election::upload_strongroom(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1560
ERROR - 2024-04-12 14:41:29 --> Severity: error --> Exception: Too few arguments to function Election::upload_strongroom(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1560
ERROR - 2024-04-12 14:45:54 --> Severity: error --> Exception: Too few arguments to function Election::upload_strongroom(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1560
ERROR - 2024-04-12 14:46:46 --> Query error: Unknown column 'bd.reg_id' in 'where clause' - Invalid query: SELECT `bd`.*
FROM `blocks_data` as `bd`
WHERE `bd`.`reg_id` = 'DKAS0001'
ERROR - 2024-04-12 14:49:03 --> Query error: Unknown column 'bd.reg_id' in 'where clause' - Invalid query: SELECT `bd`.*
FROM `blocks_data` as `bd`
WHERE `bd`.`reg_id` = 'DKAS0001'
ERROR - 2024-04-12 14:50:09 --> Query error: Column 'name' cannot be null - Invalid query: INSERT INTO `pc_users` (`con_id`, `reg_id`, `name`, `email_id`, `phone_no`, `whaspp_no`, `voter_id`, `aadhar_no`, `df`, `status`, `pc_role`, `photo`, `reg_by`, `agree`) VALUES ('0', 'DKAS0001', NULL, NULL, NULL, NULL, '', NULL, 0, 1, '7', NULL, '58', 1)
ERROR - 2024-04-12 14:56:46 --> Severity: Warning --> explode() expects parameter 2 to be string, array given C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1592
ERROR - 2024-04-12 14:56:46 --> Severity: Warning --> count(): Parameter must be an array or an object that implements Countable C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1593
ERROR - 2024-04-12 14:56:46 --> Severity: Warning --> is_uploaded_file() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\system\libraries\Upload.php 161
ERROR - 2024-04-12 14:56:47 --> You did not select a file to upload.
ERROR - 2024-04-12 15:02:59 --> Severity: Warning --> is_uploaded_file() expects parameter 1 to be string, array given C:\xampp\htdocs\klelection\system\libraries\Upload.php 161
ERROR - 2024-04-12 15:02:59 --> You did not select a file to upload.
ERROR - 2024-04-12 15:03:29 --> You did not select a file to upload.
ERROR - 2024-04-12 15:04:22 --> You did not select a file to upload.
ERROR - 2024-04-12 15:10:34 --> The filetype you are attempting to upload is not allowed.
ERROR - 2024-04-12 15:11:24 --> The filetype you are attempting to upload is not allowed.
ERROR - 2024-04-12 15:12:04 --> The filetype you are attempting to upload is not allowed.
ERROR - 2024-04-12 11:55:35 --> Severity: error --> Exception: syntax error, unexpected 'else' (T_ELSE), expecting function (T_FUNCTION) or const (T_CONST) C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1614
ERROR - 2024-04-12 12:06:25 --> Severity: error --> Exception: syntax error, unexpected '$employee_det' (T_VARIABLE), expecting ',' or ')' C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1636
ERROR - 2024-04-12 15:36:53 --> Severity: error --> Exception: Too few arguments to function Election::getdistrict_prepoll(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1520
ERROR - 2024-04-12 15:37:26 --> Severity: error --> Exception: Too few arguments to function Election::getdistrict_prepoll(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1520
ERROR - 2024-04-12 15:37:27 --> Severity: error --> Exception: Too few arguments to function Election::getdistrict_prepoll(), 0 passed in C:\xampp\htdocs\klelection\system\core\CodeIgniter.php on line 532 and exactly 1 expected C:\xampp\htdocs\klelection\application\modules\election\controllers\Election.php 1520
ERROR - 2024-04-12 12:47:41 --> 404 Page Not Found: /index
ERROR - 2024-04-12 12:47:56 --> 404 Page Not Found: /index
ERROR - 2024-04-12 12:49:59 --> 404 Page Not Found: /index
