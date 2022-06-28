<?php
namespace app\api\validate;

use think\Validate;

class MachineIndex extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
        'keyword'   => 'chsAlphaNum|length:1,40',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsAlphaNum'  => '关键词不符合规则',
    ];  
}