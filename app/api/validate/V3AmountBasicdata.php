<?php
namespace app\api\validate;

use think\Validate;

class V3AmountBasicdata extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'month'     => 'date',
        'keyword'   => 'length:1,40',
        'refresh'   => 'require|number',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
        'month.date'        => '月份格式不正确',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
        'refresh.require'       => '刷新类型必须',
        'refresh.number'        => '抱歉，刷新类型只允许填写数字',
    ];
}