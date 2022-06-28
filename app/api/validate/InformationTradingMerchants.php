<?php
namespace app\api\validate;

use think\Validate;

class InformationTradingMerchants extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'month'     => 'require|date',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'month.require'        => '月份必须',
        'month.date'        => '月份格式不正确',
    ];  
}