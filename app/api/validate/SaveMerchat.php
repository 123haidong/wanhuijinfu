<?php
namespace app\api\validate;

use think\Validate;

class SaveMerchat extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'pos_sn'   => 'require',
        'creditcard' => 'require',
        'debitcard' => 'require',
        'debitmoney' => 'require',
        'cloudpay' => 'require',
        'codepay' => 'require',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'pos_sn.require'        => '机具SN必须',
        'creditcard.require'     => '信用卡费率必须',
        'debitcard.require'     => '借记卡费率必须',
        'debitmoney.require'     => '借记卡金额必须',
        'cloudpay.require'     => '云闪付费率必须',
        'codepay.require'     => '扫码支付费率必须',
    ];  
}