<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSettlement extends Validate
{
    protected $rule =   [
		'id'            => 'require|number',
        'partner_id'    => 'require|number',
        'platform_id'   => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'            => '用户ID必须',
		'id.number'             => '用户ID只允许填写数字',
        'partner_id.require'    => '指定用户ID必须',
		'partner_id.number'     => '指定用户ID只允许填写数字',
        'platform_id.require' => 'POS平台ID必须',
        'platform_id.number'  => 'POS平台ID允许填写数字',
    ];  
}