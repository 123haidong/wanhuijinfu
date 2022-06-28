<?php
namespace app\api\validate;

use think\Validate;

class PaidTopPaid extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'platform_id'                => 'require|number',
        'adminuser_id'         => 'require|number',
        'amount'         => 'require|number',
        'withdrawal_password'         => 'require|alphaNum',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'platform_id.require'           => '平台必须',
        'platform_id.number'            => '抱歉，平台只允许填写数字',
        'adminuser_id.require'            => '抱歉，机构必须',
        'adminuser_id.number'            => '抱歉，机构ID只允许填写数字',
        'amount.require'            => '抱歉，充值金额必须',
        'amount.number'            => '抱歉，充值金额格式不正确',
        'withdrawal_password.require'     => '密码必须',
        'withdrawal_password.alphaNum'    => '密码只能为字母和数字',
    ];
}