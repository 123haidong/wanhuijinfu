<?php
namespace app\api\validate;

use think\Validate;

class MerchantrateAction extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'registration_code'         => 'min:60',
        'sweep' => 'require|float',
        'credit_card' => 'require|float',
        'cloud' => 'require|float',
        'debit_card' => 'require|float',
        'cap_values' => 'require|number',
        'platform_id'   => 'require|number',
        'merchants_type'   => 'require|number',
        'goods_id'   => 'require',
        'state_id'   => 'require|number',
        'merchantrate_id'   => 'number',
        "status"     => 'number',
        'url'             => 'require'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'registration_code.min:60'         => '图片格式不正确',
        'sweep.require'       => '字段必须',
        'sweep.float'        => '抱歉，只允许填写数字',
        'credit_card.require'       => '字段必须',
        'credit_card.float'        => '抱歉，只允许填写数字',
        'cap_values.require'       => '字段必须',
        'cap_values.number'        => '抱歉，只允许填写数字',
        'cloud.require'       => '字段必须',
        'cloud.float'        => '抱歉，只允许填写数字',
        'debit_card.require'       => '字段必须',
        'debit_card.float'        => '抱歉，只允许填写数字',
        'platform_id.require'            => '抱歉，平台id必须',
        'platform_id.number'            => '抱歉，平台id只允许填写数字',
        'merchants_type.require'            => '抱歉，展示平台id必须',
        'merchants_type.number'            => '抱歉，展示平台id只允许填写数字',
        'goods_id.require'            => '抱歉，产品id必须',
        'state_id.require'            => '抱歉，状态必须',
        'state_id.number'            => '抱歉，状态只允许填写数字',
        'merchantrate_id.number'            => '抱歉，状态只允许填写数字',
        "status.number"                    => "开启状态格式错误",
        'url.require'                       => '抱歉，链接必须',
    ];
}