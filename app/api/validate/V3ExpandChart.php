<?php
namespace app\api\validate;

use think\Validate;

class V3ExpandChart extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'type_id'      => 'number',
		'token'     => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'type_id.number'          => '属性值必须是数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}