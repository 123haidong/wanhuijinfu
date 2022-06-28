<?php
namespace app\api\validate;

use think\Validate;

class WithholdingDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_sn'    => 'alphaNum',
        'status_id'    => 'number',
        'agent_id'    => 'number',
        'goods_id'    => 'number',
        'page'     => 'require|number',
        'pagesize'     => 'require|number',
        'withhold_type' => 'number'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'pos_sn.alphaNum'      => 'SN格式错误',
        'status_id.number'        => '抱歉，状态只允许填写数字',
        'agent_id.number'        => '抱歉，机构只允许填写数字',
        'goods_id.number'        => '抱歉，产品只允许填写数字',
        'withhold_type.number'        => '抱歉，类型必须',
        'page.require'          => '页码必须存在',
        'page.number'          => '当前页必须是数字',
        'pagesize.require'      => '分页数必须存在',
        'pagesize.number'      => '分页数必须是数字',
    ];
}