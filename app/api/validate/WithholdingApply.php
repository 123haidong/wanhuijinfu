<?php
namespace app\api\validate;

use think\Validate;

class WithholdingApply extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_sn'    => 'require|alphaNum',
        'merchant_id'    => 'require|alphaNum',
        'goods_id'    => 'require|number',
        'withhold_type' => 'require|number',
        'traffic_card_id'  => 'alphaNum',
        'partner_id'       => 'require|number',
        'agent_id'         => 'require|number'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'pos_sn.alphaNum'      => 'SN格式错误',
        'pos_sn.require'      => 'SN必须',
        'merchant_id.require'        => '商户号必须',
        'merchant_id.number'        => '抱歉，商户号格式不正确',
        'goods_id.number'        => '抱歉，产品只允许填写数字',
        'goods_id.require'       => '产品ID必须',
        'withholding_type.require'          => '代扣类型必须存在',
        'withholding_type.number'          => '代扣类型必须是数字',
        'traffic_card_id.alphaNum'      => '流量卡ID必须是数字',
        'partner_id.number'        => '抱歉，代理商ID只允许填写数字',
        'partner_id.require'       => '代理商ID必须',
        'agent_id.number'        => '抱歉，机构ID只允许填写数字',
        'agent_id.require'       => '机构ID必须',
    ];
}