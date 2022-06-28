<?php
namespace app\api\validate;

use think\Validate;

class FunctionSettingsSetRules extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'freeze'      => 'require|number',
        'act_money'     => 'require|number',
        'activate_integral'     => 'require|number',
        'goods_id'     => 'require|number',
        'standard_cash' => 'number',
        'day_numbers' => 'number',
        'standard' => 'number'
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'freeze.number'          => '手刷交易金额必须是数字',
		'freeze.require'         => '手刷交易金额值必须',
        'act_money.number'        => '激活返现金额必须是数字',
        'act_money.require'       => '激活返现金额必须',
        'activate_integral.number'   => '奖励积分必须是数字',
        'activate_integral.require'  => '奖励积分必须',
        'goods_id.number'      => '机器类型值必须是数字',
        'goods_id.require'     => '机器类型值必须',
        'standard_cash.float' => '达标返现金额必须是数字',
        'day_numbers'         => '活动天数必须是数字',
        'standard'         => '达标交易金额必须是数字',
    ];  
}