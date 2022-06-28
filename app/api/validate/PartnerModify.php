<?php
namespace app\api\validate;

use think\Validate;

class PartnerModify extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
	    'nickname'          => 'require|chsDash',
		'token'             => 'require|alphaNum',
    ];
    
    protected $message  =   [
		'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
	    'nickname.require'     => '个人昵称必须',
        'nickname.chsDash'     => '个人昵称格式不正确',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}