<?php
namespace app\api\validate;

use think\Validate;

class DepositReturnAction extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'platfrom_id'   => 'require|number',
        'goods_id'      => 'require|number',
        'return_deposit' => 'require|number',
        //'draw_object'   => 'require|number',
        'apply_conditions' => 'require|number',
        'status_id'     => 'require|number',
        'month_late'    => 'number',
        'trading_amount' => 'number',
        'can_carry' => 'number',
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户id必须为数字',
        'platfrom_id.require'        => '平台id必须',
        'platfrom_id.number'         => '平台id必须为数字',
        'goods_id.require'        => '机型ID必须',
        'goods_id.number'         => '机型ID必须为数字',
        'return_deposit.require'        => '退还押金必须',
        'return_deposit.number'         => '退还押金必须为数字',
        //'draw_object.require'        => '划扣对象必须',
        //'draw_object.number'         => '划扣对象必须为数字',
        'apply_conditions.require'        => '申请条件必须',
        'apply_conditions.number'         => '申请条件必须为数字',
        'status_id.require'        => '用户id必须',
        'status_id.number'         => '用户id必须为数字',
        'month_late.number'         => '激活起月份d必须为数字',
        'trading_amount.number'         => '累计交易必须为数字',
        'can_carry.number'         => '可提现必须为数字',
    ];  
}