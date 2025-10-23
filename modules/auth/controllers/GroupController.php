<?php

namespace app\modules\auth\controllers;

use hcmgis\user\controllers\AuthGroupController as ControllersAuthGroupController;

class GroupController extends ControllersAuthGroupController
{
    public $isAdmin = true;
}