<?php
namespace app\api\validate;

use think\Validate;

class PartnerTelephone extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
		'password'          => 'require|alphaNum',
		'newtelephone'      => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
		'telephone'         => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
		'code'              => 'require|number|length:6',
		'safetycode'        => 'require',
		'token'             => 'require|alphaNum',
    ];
    
    protected $message  =   [
		'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'telephone.require'    => '电话必须',
		'telephone.number'     => '电话必须是数字',
		'telephone.regex'      => '电话格式不正确',
		'telephone.length'     => '电话只能在11位',
		'code.require'         => '手机验证码必须',
		'code.number'          => '手机验证码必须是数字',
		'code.length'          => '手机验证码只能在6位',
		'newtelephone.require' => '新电话必须',
		'newtelephone.number'  => '新电话必须是数字',
		'newtelephone.regex'   => '新电话格式不正确',
		'newtelephone.length'  => '新电话只能在11位',
		'password.require'     => '密码必须',
        'password.alphaNum'    => '密码只能为字母和数字',
		'safetycode.require'   => '安全码必须',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}