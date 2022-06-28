<?php
namespace app\api\validate;

use think\Validate;

class TranfficAllotment extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'partner_id'    => 'require|number',
        'iccid'         => 'require'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '用户id格式不正确',
        'partner_id.require'   => '指定用户ID必须',
        'partner_id.number'    => '指定用户ID格式不正确',
        'iccid.require'        => 'ICCID必须'
    ];
}