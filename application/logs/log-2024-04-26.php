<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-26 00:16:27 --> Query error: Unknown column 'bu.phone_no' in 'where clause' - Invalid query: SELECT `bu`.*
FROM `block_user_data` as `bu`
WHERE `bu`.`phone_no` = '9283749823'
ERROR - 2024-04-26 00:16:42 --> Query error: Column 'cctv_evm' cannot be null - Invalid query: INSERT INTO `cctv_survey` (`d_id`, `con_id`, `cctv_evm`, `evm`, `evm_no`, `collection_center`, `collection_no`) VALUES ('11', '104~ALAPPUZHA', NULL, NULL, NULL, NULL, NULL)
ERROR - 2024-04-26 00:31:14 --> Query error: Unknown column 'bu.phone_no' in 'where clause' - Invalid query: SELECT `bu`.*
FROM `block_user_data` as `bu`
WHERE `bu`.`phone_no` = '9238479283'
ERROR - 2024-04-26 00:31:34 --> The upload path does not appear to be valid.
ERROR - 2024-04-26 00:34:13 --> Query error: Unknown column 'bu.phone_no' in 'where clause' - Invalid query: SELECT `bu`.*
FROM `block_user_data` as `bu`
WHERE `bu`.`phone_no` = '9234983429'
ERROR - 2024-04-26 00:35:36 --> Query error: Unknown column 'bu.phone_no' in 'where clause' - Invalid query: SELECT `bu`.*
FROM `block_user_data` as `bu`
WHERE `bu`.`phone_no` = '9032697667'
ERROR - 2024-04-26 00:41:29 --> Query error: Unknown column 'bu.phone_no' in 'where clause' - Invalid query: SELECT `bu`.*
FROM `block_user_data` as `bu`
WHERE `bu`.`phone_no` = '9032697667'
ERROR - 2024-04-26 00:42:23 --> Query error: Unknown column 'bu.phone_no' in 'where clause' - Invalid query: SELECT `bu`.*
FROM `block_user_data` as `bu`
WHERE `bu`.`phone_no` = '8500049783'
ERROR - 2024-04-26 00:53:32 --> Query error: Unknown column 'bu.did' in 'on clause' - Invalid query: SELECT `bu`.*, `district`.`did` as `did`, `district`.`dist_name`, `constituency`.`cid` as `cid`, `constituency`.`con_name`
FROM `block_user_data` as `bu`
LEFT JOIN `district` ON `district`.`did`=`bu`.`did`
LEFT JOIN `constituency` ON `constituency`.`cid`=`bu`.`con_id`
ERROR - 2024-04-26 01:10:10 --> Severity: error --> Exception: Call to a member function getassembly_details() on null C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 178
ERROR - 2024-04-26 01:12:48 --> Severity: error --> Exception: Call to a member function getdistricts() on null C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 178
ERROR - 2024-04-26 01:37:41 --> Query error: Unknown column 'bu.phone_no' in 'where clause' - Invalid query: SELECT `bu`.*
FROM `block_user_data` as `bu`
WHERE `bu`.`phone_no` = '9238947982'
ERROR - 2024-04-26 01:56:40 --> Severity: error --> Exception: Call to a member function get_stcons_details() on null C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 174
ERROR - 2024-04-26 01:56:54 --> Severity: error --> Exception: Call to a member function get_cons_details() on null C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 174
ERROR - 2024-04-26 01:57:39 --> Severity: error --> Exception: Call to undefined method Blocks_model::get_cons_details() C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 174
ERROR - 2024-04-26 02:08:44 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 276
ERROR - 2024-04-26 02:09:34 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 276
ERROR - 2024-04-26 02:09:48 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 276
ERROR - 2024-04-26 02:14:28 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\blocks\controllers\Blocks.php 276
ERROR - 2024-04-26 15:27:57 --> Query error: Column 'evm_comp_date' cannot be null - Invalid query: INSERT INTO `evm_data` (`d_id`, `con_id`, `block_id`, `evm_count`, `evm_in`, `evm_out`, `evm_pass`, `evm_others`, `evm_total`, `evm_cctv`, `evm_cert`, `evm_status`, `evm_nvr`, `evm_hd`, `evm_comp_date`, `evm_remarks`) VALUES ('11', '105', '57', '', '3', '3', '3', '3', '12', 'EVMCCTV_26996.jpeg', 'EVMCER_26996.jpeg', '1', '1', '2', NULL, NULL)
ERROR - 2024-04-26 17:23:54 --> Query error: Column 'evm_comp_date' cannot be null - Invalid query: INSERT INTO `evm_data` (`d_id`, `con_id`, `block_id`, `evm_count`, `evm_in`, `evm_out`, `evm_pass`, `evm_others`, `evm_total`, `evm_cctv`, `evm_cert`, `evm_status`, `evm_nvr`, `evm_hd`, `evm_comp_date`, `evm_remarks`) VALUES ('9', '88', '33', '', '2', '2', '2', '2', '8', 'EVMCCTV_37476.jpeg', 'EVMCER_37476.pdf', '1', '2', '2', NULL, NULL)
ERROR - 2024-04-26 19:27:52 --> Query error: Column 'evm_comp_date' cannot be null - Invalid query: INSERT INTO `evm_data` (`d_id`, `con_id`, `block_id`, `evm_count`, `evm_in`, `evm_out`, `evm_pass`, `evm_others`, `evm_total`, `evm_cctv`, `evm_cert`, `evm_status`, `evm_nvr`, `evm_hd`, `evm_comp_date`, `evm_remarks`) VALUES ('11', '102', '49', '', '2', '2', '2', '2', '8', 'EVMCCTV_99595.jpeg', 'EVMCER_99595.pdf', '1', '1', '2', NULL, NULL)
ERROR - 2024-04-26 19:34:53 --> Query error: Unknown column 'Array' in 'field list' - Invalid query: INSERT INTO `evm_data` (`d_id`, `con_id`, `block_id`, `evm_count`, `evm_in`, `evm_out`, `evm_pass`, `evm_others`, `evm_total`, `evm_cctv`, `evm_cert`, `evm_status`, `evm_nvr`, `evm_hd`, `evm_comp_date`, `evm_remarks`) VALUES ('11', '104', '55', '2', '1', '1', '1', '1', '4', 'EVMCCTV_74251.jpeg', 'EVMCER_74251.pdf', '1', '1', '1', Array, '')
ERROR - 2024-04-26 19:35:42 --> Query error: Unknown column 'Array' in 'field list' - Invalid query: INSERT INTO `evm_data` (`d_id`, `con_id`, `block_id`, `evm_count`, `evm_in`, `evm_out`, `evm_pass`, `evm_others`, `evm_total`, `evm_cctv`, `evm_cert`, `evm_status`, `evm_nvr`, `evm_hd`, `evm_comp_date`, `evm_remarks`) VALUES ('11', '104', '55', '2', '1', '1', '1', '1', '4', 'EVMCCTV_87738.jpeg', 'EVMCER_87738.pdf', '1', '1', '1', Array, '')
ERROR - 2024-04-26 19:36:22 --> Query error: Unknown column 'Array' in 'field list' - Invalid query: INSERT INTO `evm_data` (`d_id`, `con_id`, `block_id`, `evm_count`, `evm_in`, `evm_out`, `evm_pass`, `evm_others`, `evm_total`, `evm_cctv`, `evm_cert`, `evm_status`, `evm_nvr`, `evm_hd`, `evm_comp_date`, `evm_remarks`) VALUES ('11', '104', '55', '2', '1', '1', '1', '1', '4', 'EVMCCTV_96939.jpeg', 'EVMCER_96939.pdf', '1', '1', '1', Array, '')
ERROR - 2024-04-26 19:36:36 --> Query error: Unknown column 'Array' in 'field list' - Invalid query: INSERT INTO `evm_data` (`d_id`, `con_id`, `block_id`, `evm_count`, `evm_in`, `evm_out`, `evm_pass`, `evm_others`, `evm_total`, `evm_cctv`, `evm_cert`, `evm_status`, `evm_nvr`, `evm_hd`, `evm_comp_date`, `evm_remarks`) VALUES ('11', '104', '55', '2', '1', '1', '1', '1', '4', 'EVMCCTV_18749.jpeg', 'EVMCER_18749.pdf', '1', '1', '1', Array, '')
ERROR - 2024-04-26 19:40:37 --> Query error: Unknown column 'Array' in 'field list' - Invalid query: INSERT INTO `evm_data` (`d_id`, `con_id`, `block_id`, `evm_count`, `evm_in`, `evm_out`, `evm_pass`, `evm_others`, `evm_total`, `evm_cctv`, `evm_cert`, `evm_status`, `evm_nvr`, `evm_hd`, `evm_comp_date`, `evm_remarks`) VALUES ('11', '104', '55', '2', '1', '1', '1', '1', '4', 'EVMCCTV_33222.jpeg', 'EVMCER_33222.pdf', '1', '1', '1', Array, Array)
