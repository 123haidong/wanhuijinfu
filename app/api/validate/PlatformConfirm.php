<?php
namespace app\api\validate;

use think\Validate;

class PlatformConfirm extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'platform_id'   => 'require|number',
        'operation_type'   => 'require|number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'platform_id.require'            => '平台ID必须',
        'platform_id.number'            => '抱歉，平台id只允许填写数字',
        'operation_type.require'  => '类型必须',
        'operation_type.number'            => '抱歉，类型必须只允许填写数字',
    ];
}