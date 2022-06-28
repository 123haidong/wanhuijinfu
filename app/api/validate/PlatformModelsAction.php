<?php
namespace app\api\validate;

use think\Validate;

class PlatformModelsAction extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'goods_name'              => 'require|length:2,12',
        'state_id'                => 'require|number',
        'platform_id'   => 'number',
        'active_conditions' => 'require|number',
        'active_cash' => 'require|number',
        'standard_conditions' =>  'require|number',
        'instructions' => 'require',
        'act_money'    =>  'number',
        'standard_cash'    =>  'number',
        'goods_id'         => 'number'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'state_id.require'           => '状态必须',
        'state_id.number'            => '抱歉，状态只允许填写数字',
        'goods_name.require'         => '用户真名必须',
        'goods_name.length'          => '用户真名只能在2到4位',
        'platform_id.number'            => '抱歉，平台id只允许填写数字',
        'active_conditions.require'           => '有无激活字段必须',
        'active_conditions.number'            => '抱歉，有无激活字段只允许填写数字',
        'active_cash.require'           => '激活条件字段必须',
        'active_cash.number'            => '抱歉，激活条件只允许填写数字',
        'standard_conditions.require'           => '有无达标字段必须',
        'standard_conditions.number'            => '抱歉，有无达标只允许填写数字',
        'instructions.require'         => '说明必须',
        'act_money.number'        => '抱歉，激活机器返现金额只允许填写数字',
        'standard_cash.number'        => '抱歉，达标返现金额只允许填写数字',
        'goods_id.number'            => '抱歉，产品ID只允许填写数字',
    ];
}