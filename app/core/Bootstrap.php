<?php
// =============================================================
//  app/core/Bootstrap.php
//  Called once at the top of every public page.
//  Loads config → core classes → helpers → starts session.
// =============================================================

// 1. Config
require_once dirname(__DIR__) . '/config/config.php';

// 2. Core classes
require_once dirname(__DIR__) . '/core/Database.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/Flash.php';
require_once dirname(__DIR__) . '/core/AuditLog.php';

// 3. Models  (one file per database table)
require_once dirname(__DIR__) . '/models/UserModel.php';
require_once dirname(__DIR__) . '/models/StudentModel.php';
require_once dirname(__DIR__) . '/models/MedicalModel.php';
require_once dirname(__DIR__) . '/models/CertificateModel.php';

// 4. Helpers
require_once dirname(__DIR__) . '/helpers/HtmlHelper.php';
require_once dirname(__DIR__) . '/helpers/FileHelper.php';
require_once dirname(__DIR__) . '/helpers/DateHelper.php';

// 5. Start session
Auth::startSession();
