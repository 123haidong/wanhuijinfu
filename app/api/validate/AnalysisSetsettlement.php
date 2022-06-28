<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetsettlement extends Validate
{
    protected $rule =   [
        'id'         => 'require|number',
        'partner_id'     => 'require|number',
        'platform_id' => 'require|number',
        'sweep'         => 'require|float',
        'credit_card'   => 'require|float',
        'cloud'         => 'require|float',
        'debit_card'    => 'require|float',
        'cap_values'    => 'require|number',
        'scan_code'     => 'require|float',
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '抱歉，只允许填写数字',
        'partner_id.require'=> '指定用户id必须',
		'partner_id.number' => '指定用户id为数字',
        'platform_id.require'   => 'POS平台ID必须',
        'platform_id.number'    => 'POS平台ID为数字',
        'sweep.require'         => '扫码支付结算比例必须',
        'sweep.float'           => '扫码支付结算比例格式不正确',
        'credit_card.require'   => '信用卡结算比例必须',
        'credit_card.float'     => '信用卡结算比例格式不正确',
        'cloud.require'         => '云闪付必须',
        'cloud.float'           => '云闪付格式不正确',
        'debit_card.require'    => '借记卡结算比例必须',
        'debit_card.float'      => '借记卡结算比例格式不正确',
        'cap_values.require'    => '封顶值必须',
        'cap_values.number'     => '封顶值格式不正确',
        'scan_code.require'     => '银联扫码必须',
        'scan_code.float'       => '银联扫码格式不正确',
    ];  
}