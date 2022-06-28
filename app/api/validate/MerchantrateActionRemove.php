<?php
namespace app\api\validate;

use think\Validate;

class MerchantrateActionRemove extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'merchants_id'        => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'merchants_id.require'        => '注册码ID必须',
        'merchants_id.number'        => '抱歉，商户注册码ID只允许填写数字',
    ];  
}