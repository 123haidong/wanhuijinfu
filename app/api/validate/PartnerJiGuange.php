<?php
namespace app\api\validate;

use think\Validate;

class PartnerJiGuange extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
		'registrationID' => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
		'registrationID.require'   => '极光ID必须',
		'registrationID.alphaNum'   => '格式错误',
    ];  
}