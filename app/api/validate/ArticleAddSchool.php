<?php
namespace app\api\validate;

use think\Validate;

class ArticleAddSchool extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'cid'       => 'number',
        "category_id"   => "require|number",
        "show_object"   => "require|number",
        "article_title" => "chsDash",
        "article_content"=> ["regex"=>"/^((?!(script|php)).)*$/"],
        "article_cover"=> "length:7,30",
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'cid.number'        => '抱歉，ID允许填写数字',
        "category_id.require"       => "分类ID必须",
        "category_id.number"       => "分类ID格式不正确",
        "show_object.require"       => "显示对象必须",
        "show_object.number"       => "显示对象格式不正确",
        "article_title.chsDash"       => "信息标题格式不正确",
        "article_content.regex"       => "信息内容格式不正确",
        "article_cover.length" => "图片格式不正确",
    ];
}