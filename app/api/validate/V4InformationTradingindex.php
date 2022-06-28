<?php
namespace app\api\validate;

use think\Validate;

class V4InformationTradingindex extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'keyword'   => 'length:1,40',
		'token'     => 'require|alphaNum',
        'month'     => 'require|date',
        'goods_id'  => 'number',
        'platfrom'  => 'number'
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'month.require'        => '月份必须',
        'month.date'        => '月份格式不正确',
        'goods_id.number'            => '抱歉，机器类型只允许填写数字',
        'platfrom.number'            => '抱歉，平台只允许填写数字',

    ];  
}