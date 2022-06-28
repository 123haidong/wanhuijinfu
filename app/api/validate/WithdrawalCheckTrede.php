<?php
namespace app\api\validate;

use think\Validate;

class WithdrawalCheckTrede extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'cash_id'   => 'require|number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'pay_type.number'            => '抱歉，支付类型只允许填写数字',
        'cash_id.require'           => '提现流水ID必须',
        'cash_id.number'            => '抱歉，提现流水ID只允许填写数字',
    ];
}