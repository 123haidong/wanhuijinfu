<?php
namespace app\api\validate;

use think\Validate;

class V4BillTransaction extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'name'       => 'length:1,11|chsDash',
		'pos_sn'     => 'length:0,30',
		'start_time' => 'date',
        'end_time'   => 'date',
		'token'      => 'require|alphaNum',
        'card_type'        => 'number',
        'transaction_type'        => 'number',
        'receive_type'        => 'number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'name.length'          => '关键词在1到10个字符',
		'name.chsDash'         => '关键词不符合规则',
		'pos_sn.length'        => 'sn必须',
		'start_time.date'      => '时间格式不正确',
        'end_time.date'        => '时间格式不正确',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'card_type.number'            => '抱歉，卡类型只允许填写数字',
        'transaction_type.number'            => '抱歉，交易类型只允许填写数字',
        'receive_type.number'            => '抱歉，平台只允许填写数字',
    ];  
}