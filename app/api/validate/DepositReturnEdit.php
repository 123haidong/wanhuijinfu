<?php
namespace app\api\validate;

use think\Validate;

class DepositReturnEdit extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'return_id'     => 'require|number',
        'platfrom_id'   => 'number',
        'goods_id'      => 'number',
        'return_deposit' => 'number',
        'draw_object'   => 'number',
        'apply_conditions' => 'number',
        'status_id'     => 'number',
        'month_late'    => 'number',
        'trading_amount' => 'number',
        'can_carry'     => 'number'
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户id必须为数字',
        'return_id.require'       => '退还押金内容ID必须',
        'return_id.number'        => '退还押金内容ID格式不正确',
        'platfrom_id.number'      => '平台id必须为数字',
        'goods_id.number'         => '机型ID必须为数字',
        'return_deposit.number'   => '退还押金必须为数字',
        'draw_object.number'        => '划扣对象必须为数字',
        'apply_conditions.number'   => '申请条件必须为数字',
        'status_id.number'          => '用户id必须为数字',
        'month_late.number'         => '激活起月份d必须为数字',
        'trading_amount.number'     => '累计交易必须为数字',
        'can_carry.number'          => '提现金额必须为数字',
    ];  
}