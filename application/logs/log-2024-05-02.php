<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-05-02 18:21:40 --> 404 Page Not Found: ../modules/survey/controllers/Survey/prepoll
ERROR - 2024-05-02 22:00:08 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 364
ERROR - 2024-05-02 18:35:00 --> 404 Page Not Found: ../modules/survey/controllers/Survey/insert_postpoll_details
ERROR - 2024-05-02 18:36:25 --> 404 Page Not Found: ../modules/survey/controllers/Survey/insert_postpoll_details
ERROR - 2024-05-02 18:37:14 --> 404 Page Not Found: ../modules/survey/controllers/Survey/insert_postpoll_details
ERROR - 2024-05-02 18:38:04 --> 404 Page Not Found: ../modules/survey/controllers/Survey/insert_postpoll_details
ERROR - 2024-05-02 18:38:13 --> 404 Page Not Found: ../modules/survey/controllers/Survey/insert_postpoll_details
ERROR - 2024-05-02 22:17:48 --> Query error: Column 'cr_photo' cannot be null - Invalid query: INSERT INTO `postpoll_details` (`pc_id`, `pc_build_name`, `strong_room_tot`, `cam_total`, `cr_photo`, `in_certificate`) VALUES ('17', 'Chittoor Municipal School', '23', '345', NULL, 'PP_INSC_47632.pdf')
ERROR - 2024-05-02 18:52:52 --> 404 Page Not Found: ../modules/survey/controllers/Survey/collection_center_reports
ERROR - 2024-05-02 22:29:22 --> Query error: Unknown column 'evm.d_id' in 'on clause' - Invalid query: SELECT `cc`.*, `district`.`did` as `did`, `district`.`dist_name`, `constituency`.`cid` as `cid`, `constituency`.`con_name`
FROM `collection_center` as `cc`
LEFT JOIN `district` ON `district`.`did`=`evm`.`d_id`
LEFT JOIN `constituency` ON `constituency`.`cid`=`evm`.`con_id`
ERROR - 2024-05-02 19:01:09 --> 404 Page Not Found: ../modules/survey/controllers/Survey/collection_export
ERROR - 2024-05-02 22:38:02 --> Severity: error --> Exception: Call to undefined method Survey_model::getpostpoll_reports() C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 943
ERROR - 2024-05-02 19:31:06 --> 404 Page Not Found: ../modules/survey/controllers/Survey/postalballot
