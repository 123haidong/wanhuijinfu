<?php
namespace app\api\validate;

use think\Validate;

class SettlementAction extends Validate
{
    protected $rule =   [
//        'sweep' => 'require|float',
//        'credit_card' => 'require|float',
//        'cloud' => 'require|float',
//        'debit_card' => 'require|float',
//        'cap_values' => 'require|number',
		'id'        => 'require|number',
        'arylist'   	=> 'require|regex:\[{.*\}]',
//        'scan_code' => 'require|float',
//        'optimal_credit' => 'require|float',
//        'traffic_cash' => 'require|number',
//        'proportion'   => 'require|float',
//        'level_id'   => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'arylist.require'  => 'pos机json必须',
        'arylist.regex'    => 'pos机json格式不正确'
//        'sweep.require'       => '扫码必须',
//        'sweep.float'        => '抱歉，扫码只允许填写浮点型',
//        'credit_card.require'       => '信用卡必须',
//        'credit_card.float'        => '抱歉，信用卡只允许填写浮点型',
//        'cap_values.require'       => '封顶值必须',
//        'cap_values.number'        => '抱歉，封顶值只允许填写数字',
//        'cloud.require'       => '云闪付必须',
//        'cloud.float'        => '抱歉，云闪付只允许填写浮点型',
//        'debit_card.require'       => '借记卡必须',
//        'debit_card.float'        => '抱歉，借记卡只允许填写浮点型',
//        'scan_code.require'       => '银联大码字段必须',
//        'scan_code.float'        => '抱歉，银联大码只允许填写浮点型',
//        'optimal_credit.require'       => '优享字段必须',
//        'optimal_credit.float'        => '抱歉，优享只允许填写浮点型',
//        'traffic_cash.require'       => '流量卡必须',
//        'traffic_cash.number'        => '抱歉，流量卡只允许填写数字',
//        'proportion.require'       => 'VIP分成比例必须',
//        'proportion.float'        => '抱歉，VIP分成比例只允许填写浮点型',
//        'level_id.require'            => '等级显示必须',
//        'level_id.number'            => '抱歉，等级只允许填写数字',
    ];  
}