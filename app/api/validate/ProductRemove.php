<?php
namespace app\api\validate;

use think\Validate;

class ProductRemove extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "product_id"    => "require|number",
        
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户ID格式错误',
        "product_id.require"=> "产品ID必须",
        "product_id.number" => "产品ID格式不正确",
    ];  
}