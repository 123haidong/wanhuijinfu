<?php

namespace app\backend\controller;

use app\BaseController;
use think\facade\Db;
use app\backend\Business\Index as IndexBusiness;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class Index extends BaseController
{
    public function index()
    {
        var_dump(55545);
        die;
        $cateId = $this->request->param("id",0,"intval");
        $demo = new IndexBusiness();
        $results = $demo->getDemoDataByCategoryId($cateId);
        var_dump($results);
    }
}
