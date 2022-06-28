<?php
namespace app\api\validate;

use think\Validate;

class V2AnalysisSetplay extends Validate
{
    protected $rule =   [
        'partnerid' => 'require|number',
		'id'        => 'require|number',
        'type'        => 'require|number',
		'token'     => 'require|alphaNum',
        'act_money'    =>  'require|number',
        'standard_cash'    =>  'require|number',
    ];
    
    protected $message  =   [
        'partnerid.require'=> '客户id必须',
		'partnerid.number' => '抱歉，只允许填写数字',
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'type.require'       => '用户type必须',
        'type.number'        => '抱歉，只允许填写数字',
        'act_money.require'       => '激活机器返现金额必须',
        'act_money.number'        => '抱歉，激活机器返现金额只允许填写数字',
        'standard_cash.require'       => '达标发现金额必须',
        'standard_cash.number'        => '抱歉，达标金额只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
    ];  
}