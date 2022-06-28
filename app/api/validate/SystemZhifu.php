<?php
namespace app\api\validate;

use think\Validate;

class SystemZhifu extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
        'truename'          => 'require|length:2,12|chs',
		'zhifubao'          => 'require|email',
		'safetycode'        => 'require',
		'token'             => 'require|alphaNum',
    ];
    
    protected $message  =   [
	    'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'truename.require'     => '用户真名必须',
		'truename.length'      => '用户真名只能在2到4位',
		'truename.chs'         => '抱歉，只允许填写中文',
		'zhifubao.require'     => '支付宝帐号必须',
		'zhifubao.email'       => '支付宝帐号格式不正确',
		'safetycode.require'   => '安全码必须',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}