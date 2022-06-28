<?php
namespace app\api\validate;

use think\Validate;

class MachineDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'token'     => 'require|alphaNum',
        'running_id'=> 'require|number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
        'running_id.require'   => '流水id必须',
        'running_id.number'    => '抱歉，running_id只允许填写数字',

    ];
}