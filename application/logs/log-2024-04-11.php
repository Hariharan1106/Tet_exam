<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-04-11 12:45:42 --> Severity: error --> Exception: Call to a member function get_const_details() on null C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 38
ERROR - 2024-04-11 14:41:12 --> Query error: Unknown column 'wbpscount' in 'field list' - Invalid query: SELECT count(*) as partno, sum(case when critical = '1' then 1 else 0 end) AS criticalcount, sum(case when vulnerable = '1' then 1 else 0 end) AS vulcount, sum(case when lw = '1' then 1 else 0 end) AS bothcount, sum(case when others = '1' then 1 else 0 end) AS othercount, sum(case when wbpscount = '1' then 1 else 0 end) AS wbpscount, sum(case when sbcount = '1' then 1 else 0 end) AS sbcount, sum(case when crit_status = '1' then 1 else 0 end) AS pendingcount
FROM `polling_list` as `pd`
WHERE `pd`.`d_id` = '1'
ERROR - 2024-04-11 14:41:20 --> Query error: Unknown column 'wbps' in 'field list' - Invalid query: SELECT count(*) as partno, sum(case when critical = '1' then 1 else 0 end) AS criticalcount, sum(case when vulnerable = '1' then 1 else 0 end) AS vulcount, sum(case when lw = '1' then 1 else 0 end) AS bothcount, sum(case when others = '1' then 1 else 0 end) AS othercount, sum(case when wbps = '1' then 1 else 0 end) AS wbpscount, sum(case when sbcount = '1' then 1 else 0 end) AS sbcount, sum(case when crit_status = '1' then 1 else 0 end) AS pendingcount
FROM `polling_list` as `pd`
WHERE `pd`.`d_id` = '1'
ERROR - 2024-04-11 14:41:35 --> Query error: Unknown column 'sbcount' in 'field list' - Invalid query: SELECT count(*) as partno, sum(case when critical = '1' then 1 else 0 end) AS criticalcount, sum(case when vulnerable = '1' then 1 else 0 end) AS vulcount, sum(case when lw = '1' then 1 else 0 end) AS bothcount, sum(case when others = '1' then 1 else 0 end) AS othercount, sum(case when webps = '1' then 1 else 0 end) AS wbpscount, sum(case when sbcount = '1' then 1 else 0 end) AS sbcount, sum(case when crit_status = '1' then 1 else 0 end) AS pendingcount
FROM `polling_list` as `pd`
WHERE `pd`.`d_id` = '1'
ERROR - 2024-04-11 13:49:47 --> 404 Page Not Found: ../modules/election/controllers/Election/insert_survey_details
ERROR - 2024-04-11 14:48:56 --> 404 Page Not Found: ../modules/survey/controllers/Survey/evm_survey_reports
ERROR - 2024-04-11 18:24:54 --> Severity: error --> Exception: Call to a member function getevm_survey_reports() on null C:\xampp\htdocs\klelection\application\modules\survey\controllers\Survey.php 102
ERROR - 2024-04-11 18:30:07 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\klelection\application\modules\survey\views\evm_reports.php 53
ERROR - 2024-04-11 21:02:51 --> Severity: Compile Error --> Cannot redeclare Election_model::getreg_users() C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 322
ERROR - 2024-04-11 21:03:08 --> Severity: Compile Error --> Cannot redeclare Election_model::getreg_users() C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 322
ERROR - 2024-04-11 21:03:09 --> Severity: Compile Error --> Cannot redeclare Election_model::getreg_users() C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 322
ERROR - 2024-04-11 21:03:10 --> Severity: Compile Error --> Cannot redeclare Election_model::getreg_users() C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 322
ERROR - 2024-04-11 21:03:11 --> Severity: Compile Error --> Cannot redeclare Election_model::getreg_users() C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 322
ERROR - 2024-04-11 21:03:12 --> Severity: Compile Error --> Cannot redeclare Election_model::getreg_users() C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 322
ERROR - 2024-04-11 21:03:13 --> Severity: Compile Error --> Cannot redeclare Election_model::getreg_users() C:\xampp\htdocs\klelection\application\modules\election\models\Election_model.php 322
