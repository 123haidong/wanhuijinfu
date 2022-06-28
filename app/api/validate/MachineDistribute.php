<?php
namespace app\api\validate;

use think\Validate;

class MachineDistribute extends Validate
{
    protected $rule =   [
	    'arylist'   	=> 'require|regex:\[{.*\}]',
        'partnerid' 	=> 'number',
		'id'        	=> 'require|number',
        'transfer_type'        	=> 'require|number',
        'goods_name'    => 'require',
        'source_type'=>'number',
    ];
    
    protected $message  =   [
		'partnerid.number' => '指定的代理商ID为数字',
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'transfer_type.require'     => '操作type必须',
        'transfer_type.number'      => '抱歉，只允许填写数字',
		'arylist.require'  => 'pos机json必须',
		'arylist.regex'    => 'pos机json格式不正确',
        'goods_name.require'         => '姓名必须',
        'source_type.number'   => '来源类型错误',
    ];  
}