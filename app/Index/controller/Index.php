<?php

namespace app\index\controller;

use app\BaseController;
use think\captcha;
use think\facade\Session;
use think\facade\View;

class Index extends BaseController
{
    public function index()
    {
        return view();
    }
}
