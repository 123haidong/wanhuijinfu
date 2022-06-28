<?php
namespace app\api\validate;

use think\Validate;

class WithholdingWater extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_sn'    => 'require|alphaNum',
        'page'      => 'number',
        'pagesize'  => 'number',
        'type'      => 'number',
    ];

    protected $message  =   [
        'id.require'        => '用户id必须',
        'id.number'         => '抱歉，只允许填写数字',
        'pos_sn.require'    => 'SN必须',
        'pos_sn.alphaNum'   => 'SN格式错误',
        'page.number'       => '分页页数为数字',
        'pagesize.number'   => '分页条数为数字',                  
    ];
}