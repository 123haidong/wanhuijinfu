<?php
namespace app\api\validate;

use think\Validate;

class AdminChangeBankPassword extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
	    'operation_pass'      	=> 'require|length:6,18',
	    'password'       	=> 'require|length:6,18',
        'code'              => 'require|number|length:6'
	
    ];
    
    protected $message  =   [
		'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
	    'password.require'  	=> '登录密码必须',
	    'operation_pass.require'  	=> '支付密码必须',
        'password.length' 		=> '登录密码密码长度6~18位',
        'operation_pass.length' 		=> '支付密码长度6~18位',
        'code.require'         => '手机验证码必须',
        'code.number'          => '手机验证码必须是数字',
        'code.length'          => '手机验证码只能在6位',
    ];  
}