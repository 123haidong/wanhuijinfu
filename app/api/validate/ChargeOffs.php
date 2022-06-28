<?php
namespace app\api\validate;

use think\Validate;

class ChargeOffs extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'partner_id'    => 'require|number',
        'token'         => 'require|alphaNum',
        'price'         => 'require|number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'price.require'        => '金额必须',
        'price.number'         => '抱歉，金额只允许填写数字',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
        'partner_id.require'   => '下级id必须',
        'partner_id.number'    => '抱歉，下级只允许填写数字',
    ];
}