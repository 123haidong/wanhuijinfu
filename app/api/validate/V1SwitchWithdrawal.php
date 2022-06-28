<?php
namespace app\api\validate;

use think\Validate;

class V1SwitchWithdrawal extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'partner_id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'type'     => 'number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'partner_id.require'   => '用户下级id必须',
        'partner_id.number'    => '抱歉，只允许填写数字',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
        'type.require'         => '类型必须',
        'type.number'          => '抱歉，类型只允许填写数字',
    ];
}