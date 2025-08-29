<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-08-12 00:06:04 --> Severity: Warning --> array_map(): Argument #2 should be an array C:\xampp\htdocs\tet\application\modules\admin\views\zonedashboard.php 96
ERROR - 2025-08-12 00:06:16 --> Severity: Warning --> array_map(): Argument #2 should be an array C:\xampp\htdocs\tet\application\modules\admin\views\zonedashboard.php 96
ERROR - 2025-08-12 00:36:12 --> Query error: Table 'tet_db.md' doesn't exist - Invalid query: SELECT `user_form`.*, `master_data`.`s_no`, `master_data`.`c_code`, `cities`.`cid`, `master_data`.`s_no`, `master_data`.`building_name` as `b_name`, `cities`.`cid`, `cities`.`c_name` as `c_name`
FROM `user_form`
LEFT JOIN `master_data` ON `master_data`.`s_no` = `user_form`.`centre_name`
LEFT JOIN `md` ON `md`.`c_code` = `user_form`.`centre_code`
LEFT JOIN `cities` ON `cities`.`cid` = `user_form`.`city_name`
WHERE DATE_FORMAT(user_form.exam_date, ('%Y-%m-%d ')) = '2025-07-31'
ERROR - 2025-08-12 00:37:08 --> Query error: Not unique table/alias: 'master_data' - Invalid query: SELECT `user_form`.*, `master_data`.`s_no`, `master_data`.`c_code`, `cities`.`cid`, `master_data`.`s_no`, `master_data`.`building_name` as `b_name`, `cities`.`cid`, `cities`.`c_name` as `c_name`
FROM `user_form`
LEFT JOIN `master_data` ON `master_data`.`s_no` = `user_form`.`centre_name`
LEFT JOIN `master_data` ON `master_data`.`c_code` = `user_form`.`centre_code`
LEFT JOIN `cities` ON `cities`.`cid` = `user_form`.`city_name`
WHERE DATE_FORMAT(user_form.exam_date, ('%Y-%m-%d ')) = '2025-07-31'
ERROR - 2025-08-12 00:38:06 --> Query error: Table 'tet_db.md' doesn't exist - Invalid query: SELECT `user_form`.*, `master_data`.`s_no`, `md`.`c_code`, `cities`.`cid`, `master_data`.`s_no`, `master_data`.`building_name` as `b_name`, `cities`.`cid`, `cities`.`c_name` as `c_name`
FROM `user_form`
LEFT JOIN `master_data` ON `master_data`.`s_no` = `user_form`.`centre_name`
LEFT JOIN `md` ON `md`.`c_code` = `user_form`.`centre_code`
LEFT JOIN `cities` ON `cities`.`cid` = `user_form`.`city_name`
WHERE DATE_FORMAT(user_form.exam_date, ('%Y-%m-%d ')) = '2025-07-31'
ERROR - 2025-08-12 00:38:49 --> Query error: Table 'tet_db.md' doesn't exist - Invalid query: SELECT `user_form`.*, `master_data`.`s_no`, `md`.`c_code`, `cities`.`cid`, `master_data`.`s_no`, `master_data`.`building_name` as `b_name`, `cities`.`cid`, `cities`.`c_name` as `c_name`, `master_data` as `md`
FROM `user_form`
LEFT JOIN `master_data` ON `master_data`.`s_no` = `user_form`.`centre_name`
LEFT JOIN `md` ON `md`.`c_code` = `user_form`.`centre_code`
LEFT JOIN `cities` ON `cities`.`cid` = `user_form`.`city_name`
WHERE DATE_FORMAT(user_form.exam_date, ('%Y-%m-%d ')) = '2025-07-31'
ERROR - 2025-08-12 00:39:48 --> Query error: Table 'tet_db.md1' doesn't exist - Invalid query: SELECT `user_form`.*, `master_data`.`s_no`, `md1`.`c_code`, `cities`.`cid`, `master_data`.`s_no`, `master_data`.`building_name` as `b_name`, `cities`.`cid`, `cities`.`c_name` as `c_name`, `master_data` as `md1`
FROM `user_form`
LEFT JOIN `master_data` ON `master_data`.`s_no` = `user_form`.`centre_name`
LEFT JOIN `md1` ON `md1`.`c_code` = `user_form`.`centre_code`
LEFT JOIN `cities` ON `cities`.`cid` = `user_form`.`city_name`
WHERE DATE_FORMAT(user_form.exam_date, ('%Y-%m-%d ')) = '2025-07-31'
ERROR - 2025-08-12 01:33:19 --> Severity: error --> Exception: Call to undefined method Admin_model::get_date() C:\xampp\htdocs\tet\application\modules\admin\controllers\Admin.php 252
ERROR - 2025-08-12 01:46:06 --> Query error: Unknown column 'master_data.center_code' in 'field list' - Invalid query: SELECT `user_form`.*, `master_data`.`s_no`, `cities`.`cid`, `master_data`.`s_no`, `master_data`.`building_name` as `b_name`, `master_data`.`s_no`, `master_data`.`center_code` as `c_code`, `cities`.`cid`, `cities`.`c_name` as `c_name`
FROM `user_form`
LEFT JOIN `master_data` ON `master_data`.`s_no` = `user_form`.`centre_name`
LEFT JOIN `cities` ON `cities`.`cid` = `user_form`.`city_name`
WHERE DATE_FORMAT(user_form.exam_date, ('%Y-%m-%d ')) = '2025-07-30'
ERROR - 2025-08-12 06:55:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:55:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:55:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:55:44 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:55:44 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:55:44 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:55:52 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:55:52 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:41 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:41 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:41 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:41 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:56:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:58:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:58:03 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:58:53 --> 404 Page Not Found: /index
ERROR - 2025-08-12 06:58:53 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:05:54 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:05:54 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:06:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:06:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:06:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:06:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:07:22 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:07:22 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:07:22 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:08:00 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:08:00 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:08:00 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:08:01 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:08:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:08:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:08:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:08:34 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:17 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:17 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:17 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:09:17 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:10:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:10:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:10:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:10:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:12:28 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:12:28 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:12:28 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:12:28 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:12:46 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:12:46 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:16 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:16 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:16 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:16 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:25 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:25 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:39 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:19:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:22:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:22:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:22:41 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:22:41 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:22:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:22:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:22:52 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:22:52 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:23:16 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:23:16 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:23:16 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:23:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:23:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:23:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:23:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:23:44 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 07:25:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:25:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:55:29 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at C:\xampp\htdocs\tet\application\third_party\PHPExcel\Writer\Excel2007.php:404) C:\xampp\htdocs\tet\system\helpers\url_helper.php 564
ERROR - 2025-08-12 07:30:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:30:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:30:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:30:53 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:30:53 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:31:15 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:31:15 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:45:59 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:45:59 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:46:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:46:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:56:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:56:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:56:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:56:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:59:28 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:59:28 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:59:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:59:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:59:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:59:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 07:59:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:00:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:00:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:00:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:00:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:00:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:00:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:00:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:00:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:01:32 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:01:32 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:04:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:04:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:04:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:04:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:32:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:32:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:36:18 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:36:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:36:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:36:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:36:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:36:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:36:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:27 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:27 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:27 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:27 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:42 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:42 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:42 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:42 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 08:37:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:25:45 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`tet_db`.`user_form`, CONSTRAINT `fk_building_name` FOREIGN KEY (`centre_name`) REFERENCES `master_data` (`s_no`)) - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-30', '1', 'Haryana', '0', '0', 'zfdgafdg', '9856424352', 'TET_8570.pdf')
ERROR - 2025-08-12 12:26:30 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`tet_db`.`user_form`, CONSTRAINT `fk_building_name` FOREIGN KEY (`centre_name`) REFERENCES `master_data` (`s_no`)) - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-30', '1', 'Haryana', '0', '0', 'fgsfhsfdhsfhs', '5262346234', 'TET_6671.pdf')
ERROR - 2025-08-12 08:59:12 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 12:29:48 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`tet_db`.`user_form`, CONSTRAINT `fk_building_name` FOREIGN KEY (`centre_name`) REFERENCES `master_data` (`s_no`)) - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-31', '1', 'Haryana', '0', '0', 'sfgsdfgs', '4265625763', 'TET_1002.png')
ERROR - 2025-08-12 12:32:33 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`tet_db`.`user_form`, CONSTRAINT `fk_building_name` FOREIGN KEY (`centre_name`) REFERENCES `master_data` (`s_no`)) - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-31', '1', 'Haryana', '0', '0', 'fdsfdsgs', 'sfgsdfhsdf', 'TET_6417.png')
ERROR - 2025-08-12 12:33:23 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`tet_db`.`user_form`, CONSTRAINT `fk_building_name` FOREIGN KEY (`centre_name`) REFERENCES `master_data` (`s_no`)) - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-30', '1', 'Haryana', '0', '0', 'fdgsfdg', '3122452452', 'TET_4760.pdf')
ERROR - 2025-08-12 12:35:31 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`tet_db`.`user_form`, CONSTRAINT `fk_building_name` FOREIGN KEY (`centre_name`) REFERENCES `master_data` (`s_no`)) - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-31', '1', 'Haryana', '92', '0', 'sgfdhfdh', '4362436243', 'TET_7024.jpg')
ERROR - 2025-08-12 12:36:11 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`tet_db`.`user_form`, CONSTRAINT `fk_building_name` FOREIGN KEY (`centre_name`) REFERENCES `master_data` (`s_no`)) - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-30', '1', 'Haryana', '84', '0', 'dsgadg', '3245214364', 'TET_7918.pdf')
ERROR - 2025-08-12 12:37:34 --> Query error: Cannot add or update a child row: a foreign key constraint fails (`tet_db`.`user_form`, CONSTRAINT `fk_building_name` FOREIGN KEY (`centre_name`) REFERENCES `master_data` (`s_no`)) - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-31', '2', 'Haryana', '95', '0', 'dsfsdgdf', '9784573463', 'TET_3752.png')
ERROR - 2025-08-12 09:09:22 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 09:11:11 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 09:12:09 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 09:13:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:13:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:13:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:13:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:14:08 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 12:44:22 --> Query error: Column 'session' cannot be null - Invalid query: INSERT INTO `user_form` (`exam_date`, `session`, `state_name`, `city_name`, `centre_name`, `name`, `mobile_number`, `upload`) VALUES ('2025-07-31', NULL, 'Haryana', '89', '323', 'adasd', '3141312432', 'TET_5166.jpg')
ERROR - 2025-08-12 09:15:29 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 09:16:00 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 09:16:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:16:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:16:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:16:40 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:27:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:27:33 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:27:34 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:27:34 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:30:05 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 09:30:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:30:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:45 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:45 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:45 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:45 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:45 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:45 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:32:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:39:28 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:39:28 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:40:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:40:19 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:48:15 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:48:16 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:48:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:48:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:48:45 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:48:45 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:50:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:50:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:50:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:50:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:50:46 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:50:46 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:50:59 --> 404 Page Not Found: /index
ERROR - 2025-08-12 09:50:59 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:11:38 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:11:38 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:12:23 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:12:23 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:12:23 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:12:23 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:15:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:15:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:21:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:21:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:21:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:21:50 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:21:50 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:21:50 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:25:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:25:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:56:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:56:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:56:38 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:56:38 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:56:38 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:56:39 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:56:41 --> 404 Page Not Found: /index
ERROR - 2025-08-12 10:56:41 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:00:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:00:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:00:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:00:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:01:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:01:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:01:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:01:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:22 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:22 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:22:22 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:33:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:33:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:36:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:36:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:39:12 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:39:12 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:39:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:39:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:43:59 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:43:59 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:44:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:44:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:49:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:49:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:49:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:49:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:49:55 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:49:55 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:49:55 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:49:55 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:50:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:50:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:50:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:50:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:51:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:51:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:51:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:51:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:52:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:53:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:53:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:53:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:53:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:55:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:55:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:55:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:55:11 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:58:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:58:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:58:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:58:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:59:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:59:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:59:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 11:59:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:48 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:00:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:01:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:01:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:01:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:01:05 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:01:43 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:01:43 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:01:43 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:01:44 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:03:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:03:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:03:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:03:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:03:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:03:57 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:03:58 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:04:06 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:04:06 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:04:06 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:04:06 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:29 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:51 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:51 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:05:51 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:07:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:07:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:07:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:07:08 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:07:25 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:07:25 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:07:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:07:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:14:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:14:35 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:27:01 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:27:01 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:27:01 --> 404 Page Not Found: /index
ERROR - 2025-08-12 12:27:01 --> 404 Page Not Found: /index
ERROR - 2025-08-12 13:54:52 --> 404 Page Not Found: /index
ERROR - 2025-08-12 13:54:52 --> 404 Page Not Found: /index
ERROR - 2025-08-12 13:54:52 --> 404 Page Not Found: /index
ERROR - 2025-08-12 13:54:52 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:43:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:43:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:43:13 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:43:14 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:44:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:44:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:44:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:44:31 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:44:45 --> 404 Page Not Found: ../modules/admin/controllers/Admin/check_center_data
ERROR - 2025-08-12 14:45:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:45:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:45:37 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:45:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:45:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:45:49 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:03 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:03 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:03 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:17 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:17 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:17 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:26 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:47 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:47 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:46:47 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:20 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:20 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:20 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:21 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:27 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:27 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:27 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:27 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:30 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:50 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:50 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:50 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:50 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:56 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:56 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:56 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:47:56 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:48:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:48:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:48:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:48:02 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:48:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:48:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:48:07 --> 404 Page Not Found: /index
ERROR - 2025-08-12 14:48:07 --> 404 Page Not Found: /index
