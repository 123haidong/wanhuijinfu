<?php
namespace app\api\validate;

use think\Validate;

class GoodsInstitutionsPlatform extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
    ];  
}