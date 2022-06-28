<?php
namespace app\api\validate;

use think\Validate;

class PageIndex extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'keyword'   => 'length:1,11|chsDash',
		'type'      => 'number',
		'time'      => 'date',
		'token'     => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'keyword.length'       => '关键词在1到10个字符',
		'keyword.chsDash'      => '关键词不符合规则',
		'type.number'          => '属性值必须是数字',
		'time.date'            => '时间格式不正确',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}