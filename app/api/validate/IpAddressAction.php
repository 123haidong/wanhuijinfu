<?php
namespace app\api\validate;

use think\Validate;

class IpAddressAction extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
	    'telephone'         => 'number|regex:(1[3-9])[0-9]{9}|length:11',
        'phone'         => 'number|regex:(1[3-9])[0-9]{9}|length:11',
        'phone_one'         => 'number|regex:(1[3-9])[0-9]{9}|length:11',
        'ip'=>'ip',
        'bankpass'      	=> 'require|length:6,18',

    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，用户ID只允许填写数字',
		'telephone.number'     => '电话必须是数字',
		'telephone.regex'      => '电话格式不正确',
		'telephone.length'     => '电话只能在11位',
        'phone.number'     => '电话必须是数字',
        'phone.regex'      => '电话格式不正确',
        'phone.length'     => '电话只能在11位',
        'phone_one.number'     => '电话必须是数字',
        'phone_one.regex'      => '电话格式不正确',
        'phone_one.length'     => '电话只能在11位',
        'ip.ip'     => 'ip格式不正确',
        'bankpass.require' 		=> '操作密码必须',
        'bankpass.length' 		=> '操作密码长度6~18位',

    ];  
}