<?php
namespace app\api\validate;

use think\Validate;

class PartnerRegedit extends Validate
{
    protected $rule =   [
	    'password'          => 'require|alphaNum',
        'telephone'         => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
		'referral'          => 'require|alphaNum|max:15',
		'code'              => 'require|number|length:6',
    ];
    
    protected $message  =   [
	    'password.require'     => '密码必须',
        'password.alphaNum'    => '密码只能为字母和数字',
		'telephone.require'    => '电话必须',
		'telephone.number'     => '电话必须是数字',
		'telephone.regex'      => '电话格式不正确',
		'telephone.length'     => '电话只能在11位',
		'referral.require'     => '推荐码必须',
		'referral.alphaNum'    => '推荐码格式不正确',
		'referral.max'         => '推荐码最大只能15位',
		'code.require'         => '手机验证码必须',
		'code.number'          => '手机验证码必须是数字',
		'code.length'          => '手机验证码只能在6位',
    ];  
}