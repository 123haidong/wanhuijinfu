<?php
namespace app\api\validate;

use think\Validate;

class AccountAction extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'platform_id'                => 'require|number',
        'adminuser_id'         => 'require|number',
        'agency'         => 'require|alphaNum',
        'rate_code'      => 'alphaNum'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'platform_id.require'           => '平台必须',
        'platform_id.number'            => '抱歉，平台只允许填写数字',
        'adminuser_id.require'            => '抱歉，机构必须',
        'adminuser_id.number'            => '抱歉，机构ID只允许填写数字',
        'agency.require'            => '抱歉，机构编号必须',
        'agency.alphaNum'            => '抱歉，机构编号格式不正确',
        'rate_code.alphaNum'            => '抱歉，费率格式不正确',

    ];
}