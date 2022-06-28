<?php
namespace app\api\validate;

use think\Validate;

class V2AgentLog extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'token'     => 'require|alphaNum',
        'pos_sn'   =>'length:1,40',
        'start'      => 'length:1,40',
        'end'      => 'length:1,40',
        'type'    => 'regex:\[{.*\}]',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'pos_sn.length'   => 'SN格式错误',
        'start.length'   => '开始时间格式错误',
        'end.length'   => '结束格式错误',
        'type.regex'   => '账单类型',
    ];  
}