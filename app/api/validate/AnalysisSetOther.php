<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetOther extends Validate
{
    protected $rule =   [

        'id'            => 'require|number',
        'partner_id'    => 'require|number',
        'traffic_cash'  => 'require|number',
        'vip_divided'   => 'require|number|float',
        'platform_id' => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '用户id格式错误',
        'partner_id.require'=> '指定用户id必须',
		'partner_id.number' => '指定用户id格式错误',
        'vip_divided.require'       => 'Vip分成必须',
        'vip_divided.number'        => 'Vip分成格式错误',
        'vip_divided.float'        => 'Vip分成格式错误',
        'traffic_cash.require'       => '流量卡分成必填',
        'traffic_cash.number'        => '流量卡分成只能填写数字',
        'platform_id.require'       => 'POS平台ID必须',
        'platform_id.number'        => 'POS平台ID格式错误',
    ];  
}