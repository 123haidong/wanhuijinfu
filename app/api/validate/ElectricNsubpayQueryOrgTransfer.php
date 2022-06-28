<?php
namespace app\api\validate;

use think\Validate;

class ElectricNsubpayQueryOrgTransfer extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'water_id'      => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'                   => '用户id必须',
		'id.number'                    => '抱歉，只允许填写数字',
		'water_id.number'          => '流水ID必须是数字',
		'water_id.require'         => '流水ID值必须',
    ];  
}