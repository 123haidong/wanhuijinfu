<?php
namespace app\api\validate;

use think\Validate;

class MaleLineAction extends Validate
{
    protected $rule =   [
        'daily_limit' => 'require|number',
		'id'        => 'require|number',
        'monthly_limit' => 'require|number',
        'turnover' => 'require|number',
        'cashback_amount' => 'require|number',
        'cashback' => 'require|number',
        'reward_conditions' =>  'require|number',
        'model_id' =>  'require|number',
        'active_object' =>  'require|number',

    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'daily_limit.require'   => '日拿号限制',
        'daily_limit.number'    => '抱歉，日拿号限制只允许填写数字',
        'monthly_limit.require'   => '月拿号限制必须',
        'monthly_limit.number'    => '抱歉，月拿号限制只允许填写数字',
        'turnover.require'   => '交易额限制必须',
        'turnover.number'    => '抱歉，交易额只允许填写数字',
        'cashback_amount.require'   => '返现节点金额必须',
        'cashback_amount.number'    => '抱歉，返现节点金额只允许填写数字',
        'cashback.require'   => '返现金额必须',
        'cashback.number'    => '抱歉，返现金额只允许填写数字',
        'reward_conditions.require'   => '奖励条件必须',
        'reward_conditions.number'    => '抱歉，奖励条件只允许填写数字',
        'model_id.require'   => '公排模式必须',
        'model_id.number'    => '抱歉，公排模式只允许填写数字',
        'active_object.require'   => '活动对象必须',
        'active_object.number'    => '抱歉，活动对象只允许填写数字',
    ];  
}