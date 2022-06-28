<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetRulesData extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'adminuser_id' => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '用户id规则错误',
		'adminuser_id.number'          => '机构ID规则错误',
		'adminuser_id.require'        => '机构ID必须',
    ];  
}