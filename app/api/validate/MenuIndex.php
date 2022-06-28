<?php
namespace app\api\validate;

use think\Validate;

class MenuIndex extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
    ];
    
    protected $message  =   [
        'id.number'            => '抱歉，只允许填写数字',
        'id.require'            => '抱歉，用户id必须',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
    ];
}