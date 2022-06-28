<?php
namespace app\api\validate;

use think\Validate;

class V1PartnerAgentManagement extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'type'      => 'number',
		'token'     => 'require|alphaNum',
        'keyword'   => 'length:1,40',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'type.number'          => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
    ];  
}