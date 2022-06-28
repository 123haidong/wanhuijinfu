<?php
namespace app\api\validate;

use think\Validate;

class SystemSafety extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'type'      => 'require|regex:^[a-z]+\/[a-z]+$',
		'token'     => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'         => '用户id必须',
		'id.number'          => '抱歉，只允许填写数字',
		'type.require'       => '输入类型必须',
		'type.regex'         => '输入类型格式不正确',
		'token.require'      => 'token码必须',
		'token.alphaNum'     => 'token码格式错误',
    ];  
}