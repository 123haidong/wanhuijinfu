<?php
namespace app\api\validate;

use think\Validate;

class IntegralAgainst extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_id'        => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'keyword'   => 'length:1,10|chsDash',
        'token'     => 'require|alphaNum',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'pos_id.require'       => '机器id必须',
        'pos_id.number'        => '抱歉，只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
    ];
}