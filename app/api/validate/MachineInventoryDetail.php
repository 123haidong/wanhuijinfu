<?php
namespace app\api\validate;

use think\Validate;

class MachineInventoryDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'type'      => 'number',
		'token'     => 'require|alphaNum',
        'name' => 'chsDash',
        'page' => 'number',
        'pagesize' => 'number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'type.number'          => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'name.chsDash' => '用户名称格式不正确',
        'page.number' => '页码',
        'pagesize.number' => '每页条数',
    ];  
}