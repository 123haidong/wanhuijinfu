<?php
namespace app\api\validate;

use think\Validate;

class OrderLists extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "order_cate"    => "number",
        "institution_id"    => "number",
        "partner_name"      => "chsDash",
        "product_cate_id"   => "number",
        "order_status"      => "number",
        "type_buy"  => "number",
        "user_type" => "number",
        "type_action"   => "number",
        'page'      => 'number',
        'pagesize'  => 'number',
        "cate_type" => "number",
        
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户ID格式错误',
        "order_cate.number"     => "订单类型格式不正确",
        "institution_id.number" => "机构ID格式不正确",
        "partner_name.chsDash"  => "商品名称格式不正确",
        "product_cate_id.number"=> "商品分类ID格式不正确",
        "order_status.number"   => "订单状态格式不正确",
        "type_buy.number"   => "购买类型格式不正确",
        "user_type.number"   => "用户角色格式不正确",
        "type_action.number"   => "订单处理格式不正确",
        'page.number'      => '页数必须是数字',
        'pagesize.number'  => '分页数必须是数字'
    ];  
}