<?php
namespace app\api\validate;

use think\Validate;

class CamountJunior extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'month'     => 'require|number',
        'page'     => 'require|number',
        'pagesize'     => 'require|number',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
        'month.require'   => '用户月份必须',
        'month.number'   => '月份格式错误',
        'page.require'          => '页码必须存在',
        'page.number'          => '当前页必须是数字',
        'pagesize.require'      => '分页数必须存在',
        'pagesize.number'      => '分页数必须是数字',
    ];
}