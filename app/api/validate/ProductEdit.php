<?php
namespace app\api\validate;

use think\Validate;

class ProductEdit extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "product_id"    => "require|number",
        "product_name"  => "require|chsDash",
        "image_list"    => "regex:[\w\/\\\.:]+",
        "image_detail"  => "regex:[\w\/\\\.:]+",
        "cate_id"       => "require|number",
        "type_show"     => "require|number",
        "type_buy"      => "require|number",
        "type_delivery" => "require|number",
        "price"         => "require|number|float",
        "integral"      => "number",
        "inventory"     => "require|number",
        "self_address"  => "chsDash",
        "detail"        => "require",
        
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户ID格式错误',
        "product_id.require"=> "产品ID必须",
        "product_id.number" => "产品ID格式不正确",
        "product_name.require"  => "商品名称必须",
        "product_name.chsDash"  => "商品名称格式不正确",
        "image_list.regex"      => "列表图片格式不正确",
        "image_detail.regex"    => "详情图片格式不正确",
        "cate_id.require"       => "分类ID必须",
        "cate_id.number"        => "分类ID格式不正确",
        "type_show.require"     => "显示端必须",
        "type_show.number"      => "显示端格式不正确",
        "price.require"         => "销售价格必须",
        "price.number"          => "销售价格式不正确",
        "price.flota"           => "销售价格式不正确",
        "integral.number"       => "购买方式格式不正确",
        "type_buy.require"      => "购买方式必须",
        "type_buy.number"       => "购买方式格式不正确",
        "type_delivery.require" => "发货方式必须",
        "type_delivery.number"  => "发货方式格式不正确",
        "inventory.require"     => "库存必须",
        "inventory.number"      => "库存格式不正确",
        "detail.require"        => "详情必须",
        "self_address.chsDash"  => "自提地址格式错误"
    ];  
}