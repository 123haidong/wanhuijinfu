<?php
namespace app\api\validate;

use think\Validate;

class RateRecord extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'page'      => 'number',
		'pagesize'  => 'number',
        'status'    =>'number'
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
        'status.number'          => '状态必须是数字',
    ];
}