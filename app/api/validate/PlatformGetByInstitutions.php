<?php
namespace app\api\validate;

use think\Validate;

class PlatformGetByInstitutions extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'partner_id' => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'partner_id.require' => "服务商ID必须",
        "partner_id.number" => "服务商ID格式不正确"
    ];  
}