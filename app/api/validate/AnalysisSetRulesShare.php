<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetRulesShare extends Validate
{
    protected $rule =   [
        'id'                    => 'require|number',
		'adminuser_id'          => 'require|number',
        'optimize_share_price'  => 'require|float|<=:0.29|>=:0.00',
        'is_optimize_share_price'=> 'require|regex:[1-2]{1}',
    
    ];
    
    protected $message  =   [
        'id.require'            => '用户id必须',
		'id.number'             => '用户id规则错误',
		'adminuser_id.number'   => '机构ID规则错误',
		'adminuser_id.require'  => '机构ID必须',
        'optimize_share_price.require'      => '分润金额不能为空',
        'optimize_share_price.float'        => '分润金额格式错误',
        'optimize_share_price.<='           => '分润金额0~0.29',
        'optimize_share_price.>='           => '分润金额0~0.29',
        'is_optimize_share_price.require'   => '分润规则是否启用必须',
        'is_optimize_share_price.regex'     => '分润规则是否启用格式不正确',
        
    ];  
}