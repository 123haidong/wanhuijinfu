<?php
namespace app\api\validate;

use think\Validate;

class PaidkqSeWithholding extends Validate
{
    protected $rule =   [
        'id'             => 'require|number',
        'institutions_id'=> 'require|number',
        'goods_id'         => 'require|number',
        'pos_service'   => 'require|number',
        'pos_sms_id'   => 'require|alphaDash',
        'sim_charge'   => 'require|number',
        'sim_sms_id'   => 'require|alphaDash',
        'deduction_time'   => 'require|number'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'institutions_id.require'           => '机构ID必须',
        'institutions_id.number'            => '抱歉，机构ID只允许填写数字',
        'goods_id.require'            => '产品类型ID必须',
        'goods_id.number'            => '产品类型ID为数字',
        'pos_service.require'           =>  '服务费必须',
        'pos_service.number'            => '服务费为数字',
        'pos_sms_id.require'           =>  '服务短信编码必须',
        'pos_sms_id.alphaDash'            => '快服务短信编码为字母、数字、-、_',
        'sim_sms_id.require'           =>  'SIM服务短信编码必须',
        'sim_sms_id.alphaDash'            => 'SIM服务短信编码为字母、数字、-、_',
        'sim_charge.require'           => 'SIM服务费必须',
        'sim_charge.alphaNum'            => 'SIM服务费为数字',
        'deduction_time.require'           => 'SIM过期时间必须',
        'deduction_time.alphaNum'            => 'SIM过期时间为数字'
    ];
}