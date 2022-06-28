<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetRulesCard extends Validate
{
    protected $rule =   [
        'id'                    => 'require|number',
		'adminuser_id'          => 'require|number',
        'optimize_amount'        => 'require|number|<=:50000|>=:8000',
        'optimize_number'        => 'require|number|<=:5|>=:0',
        'is_optimize_card'=> 'require|regex:[1-2]{1}',
    ];
    
    protected $message  =   [
        'id.require'            => '用户id必须',
		'id.number'             => '用户id规则错误',
		'adminuser_id.number'   => '机构ID规则错误',
		'adminuser_id.require'  => '机构ID必须',
        'optimize_amount.require'=> '单笔金额必须',
        'optimize_amount.float'  => '单笔金额格式错误',
        'optimize_amount.<='  => '单笔金额8000~50000',
        'optimize_amount.>='  => '单笔金额8000~50000',
        'optimize_number.require'   => '交易笔数不能为空',
        'optimize_number.number'   => '交易笔数不能为空',
        'optimize_number.>='   => '交易笔数0~5',
        'optimize_number.<='   => '交易笔数0~5',
        'is_optimize_card.require' => '卡类规则是否启用必须',
        'is_optimize_card.regex' => '卡类规则是否启用格式不正确'
    ];  
}