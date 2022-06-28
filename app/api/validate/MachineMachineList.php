<?php
namespace app\api\validate;

use think\Validate;

class MachineMachineList extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'action'    => 'regex:[1-2]',
		'page'      => 'number',
		'pagesize'  => 'number',
        'pos_start'  => 'alphaNum',
        'pos_end'    => 'alphaNum',
        'source_type'=>'number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'action.regex' => '1 or 2',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
        'pos_start.alphaNum'     => '开始时间类型错误',
        'pos_end.alphaNum'       => '结束时间类型错误',
        'source_type.number'   => '来源类型错误',
    ];
}