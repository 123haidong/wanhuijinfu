<?php
namespace app\api\validate;

use think\Validate;

class GoodsUpdateRules extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'goods_id'  => 'require|number',
        'late_in'   => 'require|number',
        'late_deduction'   => 'require|number',
        'assessment_one_month'   => 'require|number',
        'assessment_one_money'   => 'require|number|float',
        'assessment_one_deduction'   => 'require|number|float',
        'overdue_state_id'   => 'require|regex:[1-2]',
        'camouflage_state_id'   => 'require|regex:[1-2]',
        'traffic_state_id'   => 'require|regex:[1-2]',
        'is_traffic_id'   => 'require|regex:[1-2]',
        'traffic_deduction'   => 'require|number|float',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'goods_id.require' => 'POS产品ID必须',
        'goods_id.number'  => 'POS产品ID必须为数字',
        'late_in.require'  => '逾期月份必须',
        'late_in.number'  => '逾期月份必须为数字',
        
        'late_deduction.require'  => '逾期扣除金额必须',
        'late_deduction.number'  => '逾期扣除金额必须为数字/小数',
        'late_deduction.float'  => '逾期扣除金额必须为数字/小数',

        'assessment_one_money.require'  => '激活相差月份必须',
        'assessment_one_money.number'  => '激活相差月份必须为数字',

        'assessment_one_deduction.require'  => '扣除金额必须',
        'assessment_one_deduction.number'  => '扣除金额必须为数字/小数',
        'assessment_one_deduction.float'  => '扣除金额必须为数字/小数',

        'traffic_deduction.require'  => '流量卡扣费金额必须',
        'traffic_deduction.number'  => '流量卡扣费金额数字/小数',
        'traffic_deduction.float'  => '流量卡扣费金额数字/小数',

        'overdue_state_id.require'  =>   '是否逾期必须',
        'overdue_state_id.regex'  =>   '是否逾期为 1或2 ',
        'camouflage_state_id.require'       => '是否伪激活必须',
        'camouflage_state_id.regex'       => '是否伪激活为 1或2 ',
        'traffic_state_id.require'       => '流量卡考核状态必须',
        'traffic_state_id.regex'       => '流量卡考核状态 1或2 ',
        'is_traffic_id.require'       => '流量卡必须与否必须',
        'is_traffic_id.regex'       => '流量卡必须与否 1或2 '

    ];  
}