<?php
namespace app\api\validate;

use think\Validate;

class CheckPartnerId extends Validate
{
    protected $rule =   [
        'partner_id'        => 'number',
        'id'        => 'require|number',
    ];
    
    protected $message  =   [
		'partner_id.number'        => '抱歉，只允许填写数字',
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
    ];  
}