<?php
namespace app\api\validate;

use think\Validate;

class LuckyDrawEditorRule extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'monthly_amount'                => 'float',
        'consumption_integral'                => 'number',
        'merchants_type'                => 'number',
        'conditions'                => 'number',
        'monthly_lottery_number'                => 'number',
        'state_id'                 =>'number',
        'partner_settlement'       => 'number'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'monthly_amount.float'            => '抱歉，金额只允许填写数字',
        'consumption_integral.number'            => '抱歉，积分只允许填写数字',
        'merchants_type.number'            => '抱歉，商户类型只允许填写数字',
        'conditions.number'            => '抱歉，条件只允许填写数字',
        'monthly_lottery_number.number'            => '抱歉，次数只允许填写数字',
        'state_id.number'            => '抱歉，开关只允许填写数字',
        'partner_settlement.number'            => '抱歉，服务商结算只允许填写数字',

    ];
}