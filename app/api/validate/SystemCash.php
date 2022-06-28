<?php
namespace app\api\validate;

use think\Validate;

class SystemCash extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
		'cardnumber'        => 'require|number|length:16,19',
		'price'             => 'require|float|max:10000',
		'password'          => 'require|alphaNum',
		'safetycode'        => 'require',
		'token'             => 'require|alphaNum',
		'type'				=> 'number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'cardnumber.require'   => '银行卡号必须',
		'cardnumber.number'    => '抱歉，只允许填写数字',
		'cardnumber.length'    => '银行卡号只能在16位到19位',
		'price.require'        => '提现金额必须',
		'price.float'          => '提现金额格式不正确',
		'price.max'            => '每天最大只能提一万',
		'password.require'     => '验证码必须',
		'password.alphaNum'    => '密码格式错误',
		'safetycode.require'   => '安全码必须',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
		'type.number'		   => '状态必须为整形',	
    ];  
}