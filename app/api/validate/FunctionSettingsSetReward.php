<?php
namespace app\api\validate;

use think\Validate;

class FunctionSettingsSetReward extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'platform_id'       => 'number',
        "is_referral"       => "require|number",
        "referral_bonuses"  => "require|float"
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'platform_id.number'   => '抱歉，平台ID允许填写数字',
        "is_referral.require"  => "奖励开关必须",
        "is_referral.number"   => "奖励开关格式不正确",
        "referral_bonuses.require"  => "奖励金必须",
        "referral_bonuses.number"   => "奖励金格式不正确"
    ];  
}