<?php
namespace app\api\validate;

use think\Validate;

class CheckIp extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'bankpass'      	=> 'require|length:6,18',

    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'bankpass.require' 		=> '操作密码必须',
        'bankpass.length' 		=> '操作密码长度6~18位',
    ];  
}