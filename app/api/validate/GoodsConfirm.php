<?php
namespace app\api\validate;

use think\Validate;

class GoodsConfirm extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'goods_id'        => 'require|number',
        'state_id'        => 'number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，用户id只允许填写数字',
        'goods_id.number'        => '抱歉，机型只允许填写数字',
        'goods_id.require'        => '抱歉，机型必须',
        'state_id.number'       => '抱歉，状态只允许填写数字',
    ];  
}