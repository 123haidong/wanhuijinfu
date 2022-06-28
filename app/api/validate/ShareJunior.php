<?php
namespace app\api\validate;

use think\Validate;

class ShareJunior extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'token'     => 'require|alphaNum',
        'type'  => 'require|alphaNum',
        'month'  => 'require|alphaNum',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
        'type.require'         => '查询类型必须',
        'type.number'          => '抱歉，只允许填写数字',
        'month.require'        => '月份数据必须',
        'month.number'         => '抱歉，月份只允许填写数字',
    ];
}