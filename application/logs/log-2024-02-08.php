<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-02-08 11:50:00 --> Severity: error --> Exception: syntax error, unexpected '.' C:\xampp\htdocs\iwork\application\modules\admin\views\add_task_data.php 115
ERROR - 2024-02-08 11:08:42 --> 404 Page Not Found: ../modules/admin/controllers/Admin/add_project
ERROR - 2024-02-08 12:05:31 --> Severity: Compile Error --> Cannot use [] for reading C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1763
ERROR - 2024-02-08 12:05:34 --> Severity: Compile Error --> Cannot use [] for reading C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1763
ERROR - 2024-02-08 12:05:36 --> Severity: Compile Error --> Cannot use [] for reading C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1763
ERROR - 2024-02-08 12:05:37 --> Severity: Compile Error --> Cannot use [] for reading C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1763
ERROR - 2024-02-08 12:05:38 --> Severity: Compile Error --> Cannot use [] for reading C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1763
ERROR - 2024-02-08 12:05:39 --> Severity: Compile Error --> Cannot use [] for reading C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1763
ERROR - 2024-02-08 12:05:39 --> Severity: Compile Error --> Cannot use [] for reading C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1763
ERROR - 2024-02-08 12:05:40 --> Severity: Compile Error --> Cannot use [] for reading C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1763
ERROR - 2024-02-08 16:47:42 --> Severity: error --> Exception: Call to a member function get_project_reports() on null C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1766
ERROR - 2024-02-08 16:48:05 --> Severity: error --> Exception: Call to a member function get_project_reports() on null C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1766
ERROR - 2024-02-08 16:48:06 --> Severity: error --> Exception: Call to a member function get_project_reports() on null C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1766
ERROR - 2024-02-08 16:49:06 --> Severity: error --> Exception: Call to a member function get_project_reports() on null C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1766
ERROR - 2024-02-08 16:49:27 --> Severity: error --> Exception: Call to a member function get_project_reports() on null C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1766
ERROR - 2024-02-08 16:49:28 --> Severity: error --> Exception: Call to a member function get_project_reports() on null C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1766
ERROR - 2024-02-08 16:49:29 --> Severity: error --> Exception: Call to a member function get_project_reports() on null C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1766
ERROR - 2024-02-08 16:49:29 --> Severity: error --> Exception: Call to a member function get_project_reports() on null C:\xampp\htdocs\iwork\application\modules\admin\controllers\Admin.php 1766
ERROR - 2024-02-08 16:51:35 --> Query error: Unknown column 'project_det.state' in 'on clause' - Invalid query: SELECT `pro`.*, `states`.`id` as `sid`, `states`.`state_name`, `states`.`s_name`
FROM `project_det` as `pro`
LEFT JOIN `states` ON `states`.`id`=`project_det`.`state`
ORDER BY date(pro.post_dt) DESC
