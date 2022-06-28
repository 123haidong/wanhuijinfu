<?php
namespace app\api\validate;

use think\Validate;

class PartnerLogin extends Validate
{
    protected $rule =   [
	    'password'          => 'require',
		'telephone'         => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
    ];
    
    protected $message  =   [
		'telephone.require'    => '电话必须',
		'telephone.number'     => '电话必须是数字',
		'telephone.regex'      => '电话格式不正确',
		'telephone.length'     => '电话只能在11位',
		'password.require'     => '密码必须',
    ];  
}