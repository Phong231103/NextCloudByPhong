<?php

declare(strict_types=1);

use OCP\Util;

Util::addScript(OCA\CRUDApp\AppInfo\Application::APP_ID, OCA\CRUDApp\AppInfo\Application::APP_ID . '-main');
Util::addStyle(OCA\CRUDApp\AppInfo\Application::APP_ID, OCA\CRUDApp\AppInfo\Application::APP_ID . '-main');

?>

<div id="crudapp"></div>
