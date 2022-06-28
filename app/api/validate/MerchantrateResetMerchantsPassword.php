<?php
namespace app\api\validate;

use think\Validate;

class MerchantrateResetMerchantsPassword extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'merchants_id' => 'require|number',
        'password' => 'length:6~18'
    ];
    
    protected $message  =   [
        'id.require'    => '用户id必须',
		'id.number'     => '抱歉，只允许填写数字',
        'merchants_id.require'=> '用户ID必须',
        'merchants_id.number' => '用户ID为数字',
        'password.length' => '密码为6~18位'
    ];  
}