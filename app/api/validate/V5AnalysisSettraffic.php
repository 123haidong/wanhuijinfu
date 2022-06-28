<?php
namespace app\api\validate;

use think\Validate;

class V5AnalysisSettraffic extends Validate
{
    protected $rule =   [
        'partnerid' => 'require|number',
		'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'type'        => 'require|number',
        'traffic_cash'=> 'require|number'
    ];
    
    protected $message  =   [
        'partnerid.require'=> '客户id必须',
		'partnerid.number' => '抱歉，只允许填写数字',
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
        'type.require'       => '用户id必须',
        'type.number'        => '抱歉，只允许填写数字',
        'traffic_cash.require'       => '流量成本字段必须',
        'traffic_cash.number'        => '抱歉，只允许填写数字',
    ];  
}