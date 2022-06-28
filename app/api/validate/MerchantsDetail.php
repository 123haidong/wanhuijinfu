<?php
namespace app\api\validate;

use think\Validate;

class MerchantsDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'pos_id'    => 'require|number',
        'partner_id'        => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'pos_id.require'       => '用户id必须',
        'pos_id.number'        => '抱歉，只允许填写数字',
        'partner_id.require'   => '商户id必须',
        'partner_id.number'    => '抱歉，只允许填写数字',
    ];  
}