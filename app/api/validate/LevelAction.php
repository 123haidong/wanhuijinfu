<?php
namespace app\api\validate;

use think\Validate;

class LevelAction extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'price' => 'require|float',
        'trading_limits' => 'require|float',
        'purchase_details' => 'require',
        'cycle' => 'require|number',
        'is_show' => 'require|number',
        'level_id'   => 'require|number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'price.require'     => '价格必须',
        'price.float'    => '价格只能为数字',
        'trading_limits.require'       => '限额字段必须',
        'trading_limits.float'        => '抱歉，限额只允许填写数字',
        'purchase_details.require'       => '购买详情字段必须',
        'cycle.require'       => '周期字段必须',
        'cycle.number'        => '抱歉，周期只允许填写数字',
        'is_show.require'            => '是否显示必须',
        'is_show.number'            => '抱歉，是否展示只允许填写数字',
        'level_id.require'            => '等级显示必须',
        'level_id.number'            => '抱歉，等级只允许填写数字',
    ];
}