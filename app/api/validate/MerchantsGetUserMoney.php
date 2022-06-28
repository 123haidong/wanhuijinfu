<?php
namespace app\api\validate;

use think\Validate;

class MerchantsGetUserMoney extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'merchants_id'    => 'require|number',
        'bankpass'      	=> 'require|length:6,18',
        
    ];
    
    protected $message  =   [
        'merchants_id.require'    => '用户id必须',
        'merchants_id.number'     => '用户ID为数字',
        'id.require'            => '指定用户id必须',
        'id.number'             => '指定用户id为数字',
        'bankpass.require' 		=> '操作密码必须',
        'bankpass.length' 		=> '操作密码长度6~18位',
    ];  
}