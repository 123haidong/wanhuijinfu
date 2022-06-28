<?php
namespace app\api\validate;

use think\Validate;

class ElectricSilverActivityChanges extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      =>'number',
        'pagesize'      =>'number',
        'pos_sn'      =>'alphaNum',
        'goods_id'        => 'number',
        'keyword'   => 'length:1,40|chsDash',
        'institutions_id' => 'number',
        'act_code' => 'length:1,40',
        'traffic_code' => 'length:1,40',
        'state_id'     => 'number',
        'deal_month'   => 'dateFormat:Y-m',
        'act_time'   => 'dateFormat:Y-m-d'
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.require'     => '页码必须',
        'page.number'     => '抱歉，页码只允许填写数字',
        'pagesize.require'     => '页码条数必须',
        'pagesize.number'     => '抱歉，页码条数只允许填写数字',
        'pos_sn.alphaNum'       => 'SN格式错误',
        'goods_id.number'        => '机型ID格式错误',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
        'institutions_id.number'        => '机构ID格式错误',
        'act_code.length'    => '激活代码格式不正确',
        'traffic_code.length' => '流量卡代码格式不正确',
        'state_id.number' => '激活状态必须为数字',
        'deal_month.dateFormat'      => '月份格式不正确',
        'act_time.dateFormat'      => '日期格式不正确'
    ];  
}