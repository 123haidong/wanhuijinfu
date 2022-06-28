<?php
namespace app\api\validate;

use think\Validate;

class InformationRiskcontrol extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'keyword'   => 'length:1,40',
        'type'   => 'number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
        'type.number'            => '抱歉，筛选类型只允许填写数字',
    ];  
}