<?php
namespace app\api\validate;

use think\Validate;

class MachineTerminalMaintenance extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      =>'number',
        'pagesize'      =>'number',
        'pos_sn'      =>'alphaNum',
        'merchants_id'        => 'number',
        'platform_id'        => 'number',
        'goods_id'        => 'number',
        'keyword'   => 'length:1,40|chsDash',
        'institutions_id' => 'number',
        'state' => 'number',
        'time_limit' => 'number',
        'is_deductions' => 'number',
        'start' => 'date',
        'end'   => 'date',
        'traffic_state_id'  => 'regex:[1-2]{1}',
        'is_traffic_deduction' => 'regex:[1-2]{1}',
        "customer_no"   => 'length:1,100',

    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.require'     => '页码必须',
        'page.number'     => '抱歉，页码只允许填写数字',
        'pagesize.require'     => '页码条数必须',
        'pagesize.number'     => '抱歉，页码条数只允许填写数字',
        'pos_sn.alphaNum'       => 'SN格式错误',
        'merchants_id.number'        => '商户ID格式错误',
        'platform_id.number'        => '平台ID格式错误',
        'goods_id.number'        => '机型ID格式错误',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
        'institutions_id.number'        => '机构ID格式错误',
        'state.number'        => '状态ID格式错误',
        'time_limit.number'        => '逾期状态格式错误',
        'is_deductions.number'        => '考核状态格式错误',
        'start_time.date'      => '时间格式不正确',
        'end_time.date'        => '时间格式不正确',
        'traffic_state_id.regex'    => '扣款项目条件为1或2',
        'is_traffic_deduction.regex'    => '流量卡扣款项目条件为1或2',
        "customer_no.length"       => "商户编号搜索 过长。"
    ];  
}