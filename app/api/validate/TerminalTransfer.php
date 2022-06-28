<?php
namespace app\api\validate;

use think\Validate;

class TerminalTransfer extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'pos_sn'    => 'alphaNum',
        'partnerid'=> 'require|number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'pos_sn.alphaNum'        => '机具SN必须',
        'partnerid.require'           => '合伙人id必须',
        'partnerid.number'            => '抱歉，合伙人ID只允许填写数字',
    ];  
}