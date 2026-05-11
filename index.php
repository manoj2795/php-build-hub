<?php
/**
 * Bootstrap the application
 */
require_once 'config/config.php';
require_once 'helpers/Database.php';
require_once 'helpers/SessionHelper.php';
require_once 'app/Core.php';
require_once 'app/Controller.php';

// Init Core Library
$init = new Core();
