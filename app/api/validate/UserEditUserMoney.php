<?php
namespace app\api\validate;

use think\Validate;

class UserEditUserMoney extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'partner_id'      => 'require|number',
        'personalmoney_inc' => 'number|float',
        'personalmoney_cut' => 'number|float',
        'actmoney_inc'      => 'number|float',
        'actmoney_cut'      => 'number|float',
        'traffic_inc'       => 'number|float',
        'traffic_cut'       => 'number|float',
        'payment_inc'       => 'number|float',
        'payment_cut'       => 'number|float',
        'activity_money_inc'        => 'number|float',
        'activity_money_cut'        => 'number|float',
        'remaining_integral_inc'    => 'number|float',
        'remaining_integral_cut'    => 'number|float',
        'is_show'           => 'regex:[1-2]{1}'
    ];
    
    protected $message  =   [
        'id.require'    => '用户id必须',
		'id.number'     => '抱歉，只允许填写数字',
        'partner_id.require'=> '用户ID必须',
        'partner_id.number' => '用户ID为数字',
        'personalmoney_inc.number'  => '分润账户格式不正确',
        'personalmoney_inc.float'   => '分润账户格式不正确',
        'personalmoney_cut.number'  => '分润账户格式不正确',
        'personalmoney_cut.float'   => '分润账户格式不正确',
        'actmoney_inc.number'       => '返现账户格式不正确',
        'actmoney_inc.float'        => '返现账户格式不正确',
        'actmoney_cut.number'       => '返现账户格式不正确',
        'actmoney_cut.float'        => '返现账户格式不正确',
        'traffic_inc.number'       => '流量卡账户格式不正确',
        'traffic_cut.float'        => '流量卡账户格式不正确',
        'traffic_inc.number'       => '流量卡账户格式不正确',
        'traffic_cut.float'        => '流量卡账户格式不正确',
        'payment_inc.number'   => '贷款账户格式不正确',
        'payment_inc.float'    => '贷款账户格式不正确',
        'payment_cut.number'   => '贷款账户格式不正确',
        'payment_cut.float'    => '贷款账户格式不正确',
        'activity_money_inc.number' => '活动账户格式不正确',
        'activity_money_inc.float'  => '活动账户格式不正确',
        'activity_money_cut.number' => '活动账户格式不正确',
        'activity_money_cut.float'  => '活动账户格式不正确',
        'remaining_integral_inc.number' => '积分格式不正确',
        'remaining_integral_inc.float'  => '积分格式不正确',
        'remaining_integral_cut.number' => '积分格式不正确',
        'remaining_integral_cut.float'  => '积分格式不正确',
        'is_show.regex'             => "显示值为 1或2 1位"  
    ];  
}