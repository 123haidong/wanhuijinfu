<?php
namespace app\api\validate;

use think\Validate;

class MachineTerminalRemove extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_sn'    => 'require|length:0,50',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'pos_sn.require'          => 'SN必须',
		'pos_sn.length'      => 'SN：0~50位',
    ];  
}