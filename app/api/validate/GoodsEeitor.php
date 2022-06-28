<?php
namespace app\api\validate;

use think\Validate;

class GoodsEeitor extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'goods_id'        => 'number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'goods_id.number'        => '抱歉，机型只允许填写数字',
    ];  
}