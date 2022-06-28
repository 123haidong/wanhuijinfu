<?php
namespace app\api\validate;

use think\Validate;

class ArticleRemove extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        "article_id"   => "require|number",
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        "article_id.require"      => "信息ID必须",
        "article_id.number"       => "信息ID格式不正确",
    ];
}