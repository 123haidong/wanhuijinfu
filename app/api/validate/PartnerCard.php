<?php
namespace app\api\validate;

use think\Validate;

class PartnerCard extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
		'token'             => 'require|alphaNum',
	    'bank'              => 'require|length:4,30|chs',
	    'cardnumber'        => 'require|length:16,19|number',
		'name'              => 'require|length:2,12|chs',
		'idnumber'          => 'require',
		'safetycode'        => 'require',
		'identity'			=> 'regex:[1-2]{1}'

    ];
    
    protected $message  =   [
		'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
		'idnumber.require'    => '身份证号码必须',
		'name.require'         => '用户真名必须',
		'name.length'          => '用户真名只能在2到4位',
		'name.chs'             => '抱歉，只允许填写中文',
		'cardnumber.require'   => '银行卡号必须',
		'cardnumber.number'    => '银行卡号必须是数字',
		'cardnumber.length'    => '银行卡号只能在16位到19位',
		'safetycode.require'   => '安全码必须',
		'identity.regex' 	   => '身份码格式错误'
    ];  
}