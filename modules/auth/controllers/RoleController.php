<?php

namespace app\modules\auth\controllers;

use hcmgis\user\controllers\AuthRoleController as ControllersAuthRoleController;

class RoleController extends ControllersAuthRoleController
{
    public $isAdmin = true;
}