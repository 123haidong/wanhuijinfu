<?php
namespace app\api\validate;

use think\Validate;

class PaidKqDeduction extends Validate
{
    protected $rule =   [
        'id'             => 'require|number',
        'institutions_id'=> 'require|number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'institutions_id.require'           => '机构ID必须',
        'institutions_id.number'            => '抱歉，机构ID只允许填写数字',
    ];
}