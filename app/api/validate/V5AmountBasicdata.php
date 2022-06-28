<?php
namespace app\api\validate;

use think\Validate;

class V5AmountBasicdata extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'month'     => 'date',
        'platform_id'      => 'number',
        'partner_id'      => 'number',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'month.date'        => '月份格式不正确',
        'platform_id.number'        => '抱歉，平台类型只允许填写数字',
        'partner_id.number'        => '抱歉，代理商ID只允许填写数字',
    ];
}