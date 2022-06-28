<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetOptimal extends Validate
{
    protected $rule =   [
		'id'                => 'require|number',
        'partner_id'        => 'require|number',
        'platform_id'       => 'require|number',
        'optimal_credit'    => 'require|float',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '用户id格式不正确',
        'partner_id.require'=> '指定用户id必须',
		'partner_id.number' => '指定用户id格式不正确',
        'platform_id.require'=> 'POS平台id必须',
		'platform_id.number' => 'POS平台id格式不正确',
        'optimal_credit.require' => '信用卡结算值必须',
        'optimal_credit.float'   => '信用卡结算值格式不正确',
    ];  
}