<?php
namespace app\api\validate;

use think\Validate;

class V1SetOptimal extends Validate
{
    protected $rule =   [
        'partner_id' => 'require|number',
        'optimal_cloud' => 'require|float',
        'optimal_credit' => 'require|float',
		'id'        => 'require|number',
		'token'     => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'partner_id.require'=> '客户id必须',
		'partner_id.number' => '抱歉，只允许填写数字',
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'optimal_cloud.require'       => '用户id必须',
        'optimal_cloud.float'        => '抱歉，只允许填写数字',
        'optimal_credit.require'       => '用户id必须',
        'optimal_credit.float'        => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
    ];  
}