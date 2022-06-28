<?php
namespace app\api\validate;

use think\Validate;

class WithdrawalRejected extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'str'   => 'require|length:2,100',
        'pid'     => 'require|number',
        'cash_id' => 'require|number'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'str.require'      => '驳回说明必须',
        'str.length:2,100'      => '驳回说明位数不正确',
        'pid.require'           => '代理商ID必须',
        'pid.number'            => '抱歉，代理商ID只允许填写数字',
        'cash_id.require'           => '流水ID必须',
        'cash_id.number'            => '抱歉，流水ID只允许填写数字',
    ];
}