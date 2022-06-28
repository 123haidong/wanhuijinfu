<?php
namespace app\api\validate;

use think\Validate;

class V1MachineTransfer extends Validate
{
    protected $rule =   [
        'id'         => 'require|number',
		'page'       => 'number',
		'pagesize'   => 'number',
        'goods_id'   => 'require|alphaNum',
        'pos_start'  => 'alphaNum',
        'pos_end'    => 'alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
        'goods_id.require'     => '类型必须',
        'goods_id.number'      => '抱歉，只允许填写数字',
        'pos_start.alphaNum'     => '流量卡ID格式不对',
        'pos_end.alphaNum'       => '流量卡ID格式不对',
    ];  
}