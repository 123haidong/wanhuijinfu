<?php
namespace app\api\validate;

use think\Validate;

class V1MachineInTransfer extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'token'     => 'require|alphaNum',
        'goods_id'  => 'require|alphaNum',
        'partnerid'  => 'require|alphaNum',
        'pos_start'  => 'alphaNum',
        'pos_end'    => 'alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'goods_id.require'     => 'pos机类型必须',
        'goods_id.number'      => '抱歉，只允许填写数字',
        'partnerid.require'     => 'pos机类型必须',
        'partnerid.number'      => '抱歉，只允许填写数字',
        'pos_start.alphaNum'     => '开始时间类型错误',
        'pos_end.alphaNum'       => '结束时间类型错误',
    ];  
}