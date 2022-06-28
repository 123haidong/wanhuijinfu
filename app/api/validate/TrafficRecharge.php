<?php
namespace app\api\validate;

use think\Validate;

class TrafficRecharge extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'traffic_id'=> 'require|number',
        'recharge_money' => "require|number|float"
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'traffic_id.require' => '物联卡ID必须',
        'traffic_id.number' => '物联卡ID格式不正确过',
        'recharge_money.require' => '充值金额必须', 
        'recharge_money.number' => '充值金额格式不正确', 
        'recharge_money.float' => '充值金额格式不正确', 
    ];  
}