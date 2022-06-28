<?php
namespace app\api\validate;

use think\Validate;

class V4CheckId extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'type'        => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
        'type.require'       => '平台类型必须',
        'type.number'        => '抱歉，平台类型只允许填写数字',
    ];  
}