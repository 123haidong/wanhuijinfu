<?php
namespace app\api\validate;

use think\Validate;

class V2shareDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'type'     => 'require|number',
        'page'     => 'number',
        'pagesize'     => 'number',
        'pos_sn'   =>'length:1,40',
        'start'      => 'length:1,40',
        'end'      => 'length:1,40',
        'name'     =>'chsDash'
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
        'type.require'   => '用户type必须',
        'type.number'   => 'type码格式错误',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'pos_sn.length'   => 'SN格式错误',
        'start.length'   => '开始时间格式错误',
        'end.length'   => '结束格式错误',
        'name.chsDash'   => '姓名格式错误',
    ];
}