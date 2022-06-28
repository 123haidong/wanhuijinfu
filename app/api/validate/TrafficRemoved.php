<?php
namespace app\api\validate;

use think\Validate;

class TrafficRemoved extends Validate{

    protected $rule = [
        "id" =>"require|number",
        "traffic_ids" => "require",
        "month" => "date"
    ];

    protected $message  =   [
        "id.require"    => "ID不能为空",
        "id.number"     => "ID格式错误",
        "traffic_ids.require" => "流量卡id不能为空",
        'month.date'  => "月份格式不正确"
    ];
}