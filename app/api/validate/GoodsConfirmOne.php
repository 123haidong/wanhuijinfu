<?php
namespace app\api\validate;

use think\Validate;

class GoodsConfirmOne extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'goods_id'        => 'require|number',
        'platform_id'   => 'require|number',
        'state_id'        => 'number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，用户id只允许填写数字',
        'goods_id.number'        => '抱歉，机型只允许填写数字',
        'goods_id.require'        => '抱歉，机型必须',
        'platform_id.require'    => '平台ID必须',
        'platform_id.number'    => '平台ID为数字',
        'state_id.number'       => '抱歉，状态只允许填写数字',
    ];
}