<?php
namespace app\api\validate;

use think\Validate;

class AdminChangePassword extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
	    'new_password'      => 'require|length:6,18',
	    'password'       	=> 'require|length:6,18',
        'code'              => 'require|number|length:6'

    ];
    
    protected $message  =   [
		'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
	    'password.require'  	=> '原密码必须',
	    'new_password.require'  	=> '新密码必须',
        'password.length' 		=> '原密码密码长度6~18位',
        'new_password.length' 	=> '新密码长度6~18位',
        'code.require'         => '手机验证码必须',
        'code.number'          => '手机验证码必须是数字',
        'code.length'          => '手机验证码只能在6位',

    ];  
}