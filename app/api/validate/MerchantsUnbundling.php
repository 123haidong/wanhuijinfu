<?php
namespace app\api\validate;

use think\Validate;

class MerchantsUnbundling extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_sn'      =>'require|alphaNum',

    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'pos_sn.require'          => 'SN必须',
        'pos_sn.alphaNum'       => 'SN格式错误',
    ];  
}