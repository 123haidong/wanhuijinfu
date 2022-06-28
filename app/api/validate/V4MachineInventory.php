<?php
namespace app\api\validate;

use think\Validate;

class V4MachineInventory extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'type'      => 'number',
		'token'     => 'require|alphaNum',
        'receive_type'        => 'number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'type.number'          => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'receive_type.number'  => '抱歉，平台类别只允许填写数字',
    ];  
}