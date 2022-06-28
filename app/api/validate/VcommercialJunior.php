<?php
namespace app\api\validate;

use think\Validate;

class VcommercialJunior extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'month'     => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
        'month.require'       => '用户month必须',
        'month.number'        => '抱歉，month允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
    ];
}