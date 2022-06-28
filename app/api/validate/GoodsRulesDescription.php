<?php
namespace app\api\validate;

use think\Validate;

class GoodsRulesDescription extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'goods_id'  => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'goods_id.require' => 'POS产品ID必须',
        'goods_id.number'  => 'POS产品ID必须为数字',
    ];  
}