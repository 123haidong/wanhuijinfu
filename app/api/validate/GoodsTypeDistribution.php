<?php
namespace app\api\validate;

use think\Validate;

class GoodsTypeDistribution extends Validate
{
    protected $rule =   [
	    'arylist'   	=> 'require|regex:\[{.*\}]',
		'id'        	=> 'require|number',
        'goods_id'      => 'require|number',
        'goods_name_frist'     => 'require|length:2,50',
        'goods_name_end'     => 'require|length:2,50',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
		'arylist.require'  => 'pos机json必须',
		'arylist.regex'    => 'pos机json格式不正确',
        'goods_id.require' => '产品id必须',
        'goods_id.number'  => '抱歉，只允许填写数字',
        'goods_name_frist.length'          => '机器名称位数错误',
        'goods_name_frist.chs'             => '抱歉，格式错误',
        'goods_name_end.length'          => '机器名称位数错误',
        'goods_name_end.chs'             => '抱歉，格式错误'
    ];  
}