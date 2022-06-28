<?php
namespace app\api\validate;

use think\Validate;

class V3VcommercialShow extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'month'     => 'date',
        'keyword'   => 'length:1,40',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
        'month.date'        => '月份格式不正确',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
    ];
}