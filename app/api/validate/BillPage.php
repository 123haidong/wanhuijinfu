<?php
namespace app\api\validate;

use think\Validate;

class BillPage extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'type'      => 'number',
		'date'      => 'date',
		'token'     => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'type.number'          => '属性值必须是数字',
		'date.date'            => '时间格式不正确',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}