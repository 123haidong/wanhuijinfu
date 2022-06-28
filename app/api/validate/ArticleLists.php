<?php
namespace app\api\validate;

use think\Validate;

class ArticleLists extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "page"      => "number",
        "pagesize"  => "number",
        "cate_id"   => "number",
        "show_platform" => "number",
        "show_object"   => "number",
        "platform_id"   => "number",
        "is_home_announcement"       => "number",
        "is_home_pop"       => "number",
        "category_type"  => "number",
        "agent_id"       => "number",
        "cate_type"     => "integer"
     ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        "page.number"       => "页数格式不正确",
        "pagesize.number"       => "每页条数格式不正确",
        "cate_id.number"       => "分类ID格式不正确",
        "show_platform.number"       => "显示平台格式不正确",
        "show_object.number"       => "显示对象格式不正确",
        "platform_id.number"       => "产品平台格式不正确",
        "is_home_announcement.number" => "是否首页公告格式不正确", 
        "is_home_pop.number" => "是否首页弹窗格式不正确",
        "category_type.number" => "类别格式不正确",
        "agent_id.number" => "机构ID格式不正确",
        "cate_type.integer" => "分类类别格式不正确",     
    ];  
}