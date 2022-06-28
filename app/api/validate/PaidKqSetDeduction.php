<?php
namespace app\api\validate;

use think\Validate;

class PaidKqSetDeduction extends Validate
{
    protected $rule =   [
        'id'             => 'require|number',
        'institutions_id'=> 'require|number',
        'key'            => 'alphaNum',
        'direct_agent'   => 'require|alphaNum',
        'level_number'   => 'require|alphaNum'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'institutions_id.require'           => '机构ID必须',
        'institutions_id.number'            => '抱歉，机构ID只允许填写数字',
        'key.alphaNum'            => '密钥为字母与数字',
        'direct_agent.require'           =>  '快钱直属代理商编号必须',
        'direct_agent.alphaNum'            => '快钱直属代理商编号为字母与数字',
        'level_number.require'           => '快钱一级编号必须',
        'level_number.alphaNum'            => '快钱一级编号为字母与数字'
    ];
}