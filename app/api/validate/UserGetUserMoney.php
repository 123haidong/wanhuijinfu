<?php
namespace app\api\validate;

use think\Validate;

class UserGetUserMoney extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'partner_id'    => 'require|number',
        'bankpass'      	=> 'require|length:6,18',
        
    ];
    
    protected $message  =   [
        'partner_id.require'    => '用户id必须',
        'partner_id.number'     => '用户ID为数字',
        'id.require'            => '指定用户id必须',
        'id.number'             => '指定用户id为数字',
        'bankpass.require' 		=> '操作密码必须',
        'bankpass.length' 		=> '操作密码长度6~18位',
    ];  
}