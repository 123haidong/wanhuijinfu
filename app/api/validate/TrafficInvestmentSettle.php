<?php
namespace app\api\validate;

use think\Validate;

class TrafficInvestmentSettle extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'investment_id'=> 'require|number',
        'settle_data'   => 'require'
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'investment_id.require' => '机构ID必须',
        'investment_id.number'  => '机构ID格式不正确',
        'settle_data.require'   => '设置的数据不能为空'
    ];  
}