<?php
namespace app\api\validate;

use think\Validate;

class PartnerLoginByCode extends Validate
{
    protected $rule =   [
        'id'             => 'require|number',
        'code'              => 'require|number|length:6'
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'mobile.require'        => '电话号码必须',
		'mobile.number'         => '抱歉，只允许填写数字',
		'mobile.regex'          => '电话号码格式不正确',
		'mobile.length'         => '电话号码必须为11位',
        'code.require'         => '手机验证码必须',
        'code.number'          => '手机验证码必须是数字',
        'code.length'          => '手机验证码只能在6位',
    ];  
}