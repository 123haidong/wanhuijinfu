<?php
namespace app\api\validate;

use think\Validate;

class SystemMoney extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
		'goodsid'           => 'require|number',
		'token'             => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'goodsid.require'      => '机器id必须',
		'goodsid.number'       => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}