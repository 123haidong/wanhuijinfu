<?php
namespace app\api\validate;

use think\Validate;

class MerchantsSetMerchantsReward extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'is_referral'       => 'require|number',
        'referral_amount'   => 'require|float|number',
        'is_upgrade'        => 'require|number',
        'upgrade_count'     => "require|number",
        "upgrade_level"     => "require|number",
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'is_referral.number'    => '奖励开关格式不正确',
        "is_referral.require"   => "奖励开关必须",
        'referral_amount.require'   => '奖励金额必须',
        'referral_amount.float'     => '奖励金额格式错误',
        'referral_amount.number'    => '奖励金额格式错误',
        "is_upgrade.require"    => '推荐奖励升级开关必须',
        "is_upgrade.number"     => "推荐奖励升级开关格式不正确",
        "upgrade_count.require" => "推荐升级人数必须",
        "upgrade_count.number"  => "推荐升级人数格式不正确",
        "upgrade_level.require" => "推荐升级的等级必须", 
        "upgrade_level.number"  => "推荐升级的等级格式不正确", 
    ];  
}