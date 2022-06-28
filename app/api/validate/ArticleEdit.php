<?php
namespace app\api\validate;

use think\Validate;

class ArticleEdit extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "article_id"=> "require|number",
        "cate_id"   => "require|number",
        "show_platform" => "require|number",
        "show_object"   => "require|number",
        "platform_id"   => "number",
        "article_title" => "chsDash",
        "article_content"=> "require",
        "is_home_announcement"       => "require|number",
        "is_home_pop"       => "require|number",
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        "article_id.require"       =>"信息ID必须",
        "article_id.number" => "信息ID格式不正确",
        "cate_id.require"       => "分类ID必须",
        "cate_id.number"       => "分类ID格式不正确",
        "show_platform.require"       => "显示平台必须",
        "show_platform.number"       => "显示平台格式不正确",
        "show_object.require"       => "显示对象必须",
        "show_object.number"       => "显示对象格式不正确",
        "platform_id.number"       => "产品平台格式不正确",
        "article_title.chsDash"       => "信息标题格式不正确",
        "article_content.require"       => "信息内容必须", 
        "is_home_announcement.require" => "是否首页公告必须",
        "is_home_announcement.number" => "是否首页公告格式不正确", 
        "is_home_pop.require" => "是否首页弹窗显示必须",
        "is_home_pop.number" => "是否首页弹窗格式不正确", 
    ];
}