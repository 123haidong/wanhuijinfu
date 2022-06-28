<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetIsSwitch extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'partner_ids'        => 'require',
        'is_optimize_card'  => "regex:[1-2]{1}",
        'is_optimize_share_price'  => "regex:[1-2]{1}",
        'is_trading'  => "regex:[1-2]{1}",
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => 'ID只允许填写数字',
        'partner_ids.require'            => '代理商ID JSON array 不为空',
        'is_optimize_card.regex'    => "卡类规则开关为1或2", 
        'is_optimize_share_price.regex'    => "分润规则开关为1或2", 
        'is_trading.regex'    => "交易规则开关为1或2",
    ];  
}