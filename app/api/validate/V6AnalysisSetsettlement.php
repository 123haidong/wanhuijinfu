<?php
namespace app\api\validate;

use think\Validate;

class V6AnalysisSetsettlement extends Validate
{
    protected $rule =   [
        'partnerid' => 'require|number',
        'sweep' => 'require|float',
        'credit_card' => 'require|float',
        'cloud' => 'require|float',
        'debit_card' => 'require|float',
        'cap_values' => 'require|number',
        'scan_code' => 'require|float',
		'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'type'        => 'require|number',
    ];
    
    protected $message  =   [
        'partnerid.require'=> '客户id必须',
		'partnerid.number' => '抱歉，只允许填写数字',
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'sweep.require'       => '用户id必须',
        'sweep.float'        => '抱歉，只允许填写数字',
        'credit_card.require'       => '用户id必须',
        'credit_card.float'        => '抱歉，只允许填写数字',
        'cap_values.require'       => '用户id必须',
        'cap_values.number'        => '抱歉，只允许填写数字',
        'cloud.require'       => '用户id必须',
        'cloud.float'        => '抱歉，只允许填写数字',
        'debit_card.require'       => '用户id必须',
        'debit_card.float'        => '抱歉，只允许填写数字',
        'scan_code.require'       => '字段必须',
        'scan_code.float'        => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
        'type.require'       => '用户id必须',
        'type.number'        => '抱歉，只允许填写数字',
    ];  
}