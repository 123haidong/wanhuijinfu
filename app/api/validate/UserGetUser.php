<?php
namespace app\api\validate;

use think\Validate;

class UserGetUser extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'partner_id'    => 'require|number',
        
    ];
    
    protected $message  =   [
        'partner_id.require'    => '用户id必须',
        'partner_id.number'     => '用户ID为数字',
        'id.require'            => '指定用户id必须',
        'id.number'             => '指定用户id为数字',
    ];  
}