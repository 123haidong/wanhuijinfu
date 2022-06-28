<?php
namespace app\api\validate;

use think\Validate;

class PaidAction extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'platform_id'                => 'require|number',
        'adminuser_id'         => 'require|number',
        'merchants'         => 'alphaNum',
        'key'         => 'length:5,50',
        'status'      => 'number',
        'platform_id_cloud' => 'alphaNum',
        'user_name_cloud' => 'length:5,50',
        'password_cloud' => 'alphaNum',
        'clientid_cloud' => 'alphaNum',
        'client_secret_cloud' => 'alphaNum',
        'public_key_cloud' => 'length:20,500',
        'private_key_cloud' => 'length:200,10000',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'platform_id.require'           => '平台必须',
        'platform_id.number'            => '抱歉，平台只允许填写数字',
        'adminuser_id.require'            => '抱歉，机构必须',
        'adminuser_id.number'            => '抱歉，机构ID只允许填写数字',
        'merchants.alphaNum'            => '抱歉，商户号格式不正确',
        'key.length:5,50'            => '抱歉，密钥格式不正确',
        'status.number'            => '抱歉，状态必须为数字',
        'platform_id_cloud.alphaNum'            => '抱歉，平台ID格式不正确',
        'user_name_cloud.length'            => '抱歉，用户名格式不正确',
        'password_cloud.alphaNum'            => '抱歉，密码格式不正确',
        'clientid_cloud.alphaNum'            => '抱歉，客户ID格式不正确',
        'client_secret_cloud.alphaNum'            => '抱歉，客户密钥格式不正确',
        'public_key_cloud.length'            => '抱歉，公钥格式不正确',
        'private_key_cloud.length'            => '抱歉，私钥格式不正确',
    ];
}