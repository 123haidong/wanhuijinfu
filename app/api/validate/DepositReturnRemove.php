<?php
namespace app\api\validate;

use think\Validate;

class DepositReturnRemove extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'return_id'     => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户id必须为数字',
        'return_id.require'        => '押金退还条目id必须',
        'return_id.number'         => '押金退还条目id格式不正确',
    ];  
}