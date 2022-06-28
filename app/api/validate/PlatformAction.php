<?php
namespace app\api\validate;

use think\Validate;

class PlatformAction extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'institutions_name'   => 'require|length:2,12',
        'alert_pay'         => 'min:60',
        'lines_show'        => 'min:60',
        'phone'             =>'max:12',
        'the_public'        =>'max:60',
        'sweep' => 'require|float',
        'credit_card' => 'require|float',
        'cloud' => 'require|float',
        'debit_card' => 'require|float',
        'cap_values' => 'require|number',
        'scan_code' => 'require|float',
        'traffic_cash'=> 'require|number',
        'optimal_credit'=>'require|float',
        'platform_id'   => 'number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'institutions_name.require'         => '用户真名必须',
        'institutions_name.length'          => '用户真名只能在2到4位',
        //'institutions_name.chsDash'             => '机构名称规则不正确',
        'alert_pay.min'         => '注册教程格式不正确',
        'lines_show.min'         => '额度说明格式不正确',
        'phone.require'    => '座机号格式不正确',
        'the_public.require'     => '公众号格式不正确',
        //'the_public.alphaNum'    => '公众号只能为字母和数字',
        'sweep.require'       => '字段必须',
        'sweep.float'        => '抱歉，只允许填写数字',
        'credit_card.require'       => '字段必须',
        'credit_card.float'        => '抱歉，只允许填写数字',
        'cap_values.require'       => '字段必须',
        'cap_values.number'        => '抱歉，只允许填写数字',
        'cloud.require'       => '字段必须',
        'cloud.float'        => '抱歉，只允许填写数字',
        'debit_card.require'       => '字段必须',
        'debit_card.float'        => '抱歉，只允许填写数字',
        'scan_code.require'       => '字段必须',
        'scan_code.float'        => '抱歉，只允许填写数字',
        'traffic_cash.require'       => '流量成本字段必须',
        'traffic_cash.number'        => '抱歉，只允许填写数字',
        'optimal_credit.require'       => '字段必须',
        'optimal_credit.float'        => '抱歉，只允许填写数字',
        'platform_id.number'            => '抱歉，平台id只允许填写数字',
    ];
}