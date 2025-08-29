<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-01 01:02:55 --> Query error: Unknown column 'ven_name' in 'field list' - Invalid query: INSERT INTO `coordinators_data` (`did`, `con_id`, `ven_name`, `ven_mobile`, `activity_name`, `remarks`, `req_date`) VALUES ('11', '104~ALAPPUZHA', 'sadasdasd', '5645645645', '1', 'dgsd \r\nsdfsdf\r\nsdfds\r\nsdfsdfdsf', '2024-04-27')
ERROR - 2024-04-01 01:03:11 --> Query error: Unknown column 'did' in 'field list' - Invalid query: INSERT INTO `materials_data` (`did`, `con_id`, `ven_name`, `ven_mobile`, `activity_name`, `remarks`, `req_date`) VALUES ('11', '104~ALAPPUZHA', 'sadasdasd', '5645645645', '1', 'dgsd \r\nsdfsdf\r\nsdfds\r\nsdfsdfdsf', '2024-04-27')
ERROR - 2024-04-01 12:06:54 --> Query error: Unknown column 'bd.d_id' in 'on clause' - Invalid query: SELECT `md`.*, `district`.`did` as `did`, `district`.`dist_name`, `constituency`.`cid` as `cid`, `constituency`.`con_name`
FROM `materials_data` as `md`
LEFT JOIN `district` ON `district`.`did`=`bd`.`d_id`
LEFT JOIN `constituency` ON `constituency`.`cid`=`bd`.`con_id`
