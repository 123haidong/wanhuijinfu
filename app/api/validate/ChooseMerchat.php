<?php
namespace app\api\validate;

use think\Validate;

class ChooseMerchat extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'pos_sn'   => 'require',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'pos_sn.require'        => '机具SN必须',
    ];  
}