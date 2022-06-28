<?php
namespace app\api\validate;

use think\Validate;

class PlatformIndex extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'keyword_institutions'=>'length:1,40',
        'institutions_id'=>'number'
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'keyword_institutions.alphaNum' => '机构负责人格式不正确',
        'institutions_id.number' => '机构ID格式不正确',
    ];
}