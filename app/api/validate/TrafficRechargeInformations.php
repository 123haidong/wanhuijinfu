<?php
namespace app\api\validate;

use think\Validate;

class TrafficRechargeInformations extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'traffic_id'=> 'require|number'
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'traffic_id.require' => '物联卡ID必须',
        'traffic_id.number' => '物联卡ID格式不正确'
    ];  
}