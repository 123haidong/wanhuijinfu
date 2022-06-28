<?php
namespace app\api\validate;

use think\Validate;

class V7AnalysisSetplay extends Validate
{
    protected $rule =   [
        'partnerid' => 'require|number',
		'id'        => 'require|number',
        'title_array'        => 'require',
		'token'     => 'require|alphaNum',

    ];
    
    protected $message  =   [
        'partnerid.require'=> '客户id必须',
		'partnerid.number' => '抱歉，只允许填写数字',
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'title_array.require'       => '修改的值必须',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
    ];  
}