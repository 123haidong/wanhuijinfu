<?php
namespace app\api\validate;

use think\Validate;

class CheckFile extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '用户ID格式错误',
    ];  
}