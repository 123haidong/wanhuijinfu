<?php
namespace app\api\validate;

use think\Validate;

class MachineTrafficList extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'traffic_card_id'        => 'alphaNum',
        'traffic_card_end_id'        => 'alphaNum',
		'page'      => 'number',
		'pagesize'  => 'number',
        'goods_id'  => 'alphaNum',
        'keyword'   => 'length:1,40|chsDash',
        'institutions_name'=>'number',
        'warehousing_month' =>'number',
        'expiry_month'      => 'number'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'traffic_card_id.alphaNum'     => '抱歉，流量卡格式不对',
        'traffic_card_end_id.alphaNum'     => '抱歉，流量卡格式不对',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
        'goods_id.number'      => '抱歉，只允许填写数字',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
        'institutions_name.number'          => '机构ID只允许填写数字',
        'warehousing_month.number'          => '入库月份必须为数字',
        'expiry_month.number'          => '到期月份必须为数字',
    ];  
}