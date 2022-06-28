<?php
namespace app\api\validate;

use think\Validate;

class MaleLineRankingManage extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'keyword'           => 'chsDash',
        'merchants_id'      => 'number',
        'sort'              => 'number',
        'partner_id'        => 'number',
        'institution_id'    => 'number',
        'investment_id'     => 'number',
        'state_id'          => 'number',
        'page'              => 'number',
        "pagesize"          => 'number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'keyword.chsDash'           => "商户姓名格式不正确",
        'merchants_id.number'       => '商户ID格式不正确',
        'sort.number'               => '机构排位号格式不正确',
        'partner_id.number'         => '代理商ID格式不正确',
        'institution_id.number'     => '机构ID格式不正确',
        'investment_id.number'      => '招商中心ID格式不正确',
        'state_id.alphaNum'         => '状态值格式不正确',
    ];
}