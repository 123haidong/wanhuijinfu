<?php
namespace app\api\validate;

use think\Validate;

class ProductList extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "cate_id"    => "number",
        "institution_id"    => "number",
        "product_name" => "chsDash",
        'page'      => 'number',
        'pagesize'  => 'number',
        "cate_type" => "number",
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户ID格式错误',
        "cate_id.number"    => "分类ID格式不正确",
        "institution_id.number" => "机构ID格式不正确",
        "product_name.chsDash"  => "商品名称格式不正确",
        'page.number'      => '页数必须是数字',
        'pagesize.number'  => '分页数必须是数字',
    ];  
}