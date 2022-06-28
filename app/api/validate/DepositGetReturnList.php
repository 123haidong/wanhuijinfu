<?php
namespace app\api\validate;

use think\Validate;

class DepositGetReturnList extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户id必须为数字',
		'page.number'       => '页数格式错误',
		'pagesize.number'   => '每页条数格式错误',
    ];  
}