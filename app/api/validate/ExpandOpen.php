<?php
namespace app\api\validate;

use think\Validate;

class ExpandOpen extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'type'      => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
        'type.require'       => '用户type必须',
        'type.number'        => '抱歉，type只允许填写数字',
    ];  
}