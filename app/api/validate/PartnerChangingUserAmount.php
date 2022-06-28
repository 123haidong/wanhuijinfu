<?php
namespace app\api\validate;

use think\Validate;

class PartnerChangingUserAmount extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'increase_act'                => 'require|number',
        'reduce_act'                => 'require|number',
        'increase_personal'                => 'require|number',
        'reduce_personal'                => 'require|number',
        'increase_payment'                => 'require|number',
        'reduce_payment'                => 'require|number',
        'increase_traffic'                => 'require|number',
        'reduce_traffic'                => 'require|number',
        'increase_activity'                => 'require|number',
        'reduce_activity'                => 'require|number',
        'increase_integral'                => 'require|number',
        'reduce_integral'                => 'require|number',
        'partner_id'         => 'require|number',
        'is_show'         => 'require|number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'increase_act.require'           => '字段必须',
        'increase_act.number'            => '抱歉，字段只允许填写数字',
        'reduce_act.require'           => '字段必须',
        'reduce_act.number'            => '抱歉，字段只允许填写数字',
        'increase_personal.require'           => '字段必须',
        'increase_personal.number'            => '抱歉，字段只允许填写数字',
        'reduce_personal.require'           => '字段必须',
        'reduce_personal.number'            => '抱歉，字段只允许填写数字',
        'increase_payment.require'           => '字段必须',
        'increase_payment.number'            => '抱歉，字段只允许填写数字',
        'reduce_payment.require'           => '字段必须',
        'reduce_payment.number'            => '抱歉，字段只允许填写数字',
        'increase_traffic.require'           => '字段必须',
        'increase_traffic.number'            => '抱歉，字段只允许填写数字',
        'reduce_traffic.require'           => '字段必须',
        'reduce_traffic.number'            => '抱歉，字段只允许填写数字',
        'increase_activity.require'           => '字段必须',
        'increase_activity.number'            => '抱歉，字段只允许填写数字',
        'reduce_activity.require'           => '字段必须',
        'reduce_activity.number'            => '抱歉，字段只允许填写数字',
        'increase_integral.require'           => '字段必须',
        'increase_integral.number'            => '抱歉，字段只允许填写数字',
        'reduce_integral.require'           => '字段必须',
        'reduce_integral.number'            => '抱歉，字段只允许填写数字',
        'partner_id.require'           => '用户ID字段必须',
        'partner_id.number'            => '抱歉，用户ID字段只允许填写数字',
        'is_show.require'           => '是否显示字段必须',
        'is_show.number'            => '抱歉，是否显示字段只允许填写数字',

    ];

}