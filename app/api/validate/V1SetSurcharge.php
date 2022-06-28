<?php
namespace app\api\validate;

use think\Validate;

class V1SetSurcharge extends Validate
{
    protected $rule =   [
        'partner_id' => 'require|number',
        'poundage' => 'require|float',
        'point' => 'require|float',
		'id'        => 'require|number',
		'token'     => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'partner_id.require'=> '客户id必须',
		'partner_id.number' => '抱歉，只允许填写数字',
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'poundage.require'       => '附加成本必须',
        'poundage.float'        => '抱歉，只允许填写数字',
        'point.require'       => '附加费率必须',
        'point.float'        => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
    ];  
}