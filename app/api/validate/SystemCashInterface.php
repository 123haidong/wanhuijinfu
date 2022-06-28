<?php
namespace app\api\validate;

use think\Validate;

class SystemCashInterface extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
		'safetycode'        => 'require',
		'token'             => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'safetycode.require'   => '安全码必须',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
		'type.number'		   => '状态必须为整形',	
    ];  
}