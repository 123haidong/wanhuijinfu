<?php
namespace app\api\validate;

use think\Validate;

class V4AnalysisSettlement extends Validate
{
    protected $rule =   [
        'partnerid' => 'require|number',
		'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'type'        => 'require|number',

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
    ];  
}