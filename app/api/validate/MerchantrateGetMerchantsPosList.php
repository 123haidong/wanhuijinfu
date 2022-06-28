<?php
namespace app\api\validate;

use think\Validate;

class MerchantrateGetMerchantsPosList extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'merchants_id' => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'    => '用户id必须',
		'id.number'     => '抱歉，只允许填写数字',
        'merchants_id.require'=> '用户ID必须',
        'merchants_id.number' => '用户ID为数字',
    ];  
}