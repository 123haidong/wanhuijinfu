<?php
namespace app\api\validate;

use think\Validate;

class UserAction extends Validate
{
    protected $rule =   [
	    'partner_id'        => 'number',
	    'truename'          => 'require|length:2,50',
        'investment_name'   => 'require|length:2,20',
        'state_id'          => 'require|number',
        'idcode'            => 'require|length:18,20',
        'operation_id'      => 'require|number',
        'oem'               => 'require|number',
        //'app_name'              => 'require|length:2,20|chs',
        'merchants_state_id'=> 'require|number',
        //'app_url'          => 'require',
        'operation_type'    => 'require|number',
        'telephone'         => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
        'id'                => 'require|number',
        'partner_type'      => 'require|number',
        'investment_id'     => 'number',
        'download_id'       => 'require|number',
        "service_telephone" => "length:1,20",
        "service_wechat"    => "length:1,50"
    ];
    
    protected $message  =   [
		'partner_id.number'            => '抱歉，只允许填写数字',
		'truename.require'         => '用户真名必须',
		'truename.length'          => '用户真名只能在2到4位',
		//'truename.chs'             => '抱歉，名字只允许填写中文',
		'investment_name.require'   => '招商中心名必须',
		'investment_name.length'    => '招商中心名位数不对',
		//'investment_name.chs'     => '抱歉，只允许填写中文',
        'state_id.require'           => '状态必须',
        'state_id.number'            => '抱歉，状态必须为数字',
        'idcode.require'           => '身份证号必须',
        'idcode.length'            => '抱歉，身份证号位数不对',
        'operation_id.require'           => '运营模式必须',
        'operation_id.number'            => '抱歉，运营模式必须为数字',
        'oem.require'           => 'OEM必须',
        'oem.number'            => '抱歉，OEM必须为数字',
        // 'app_name.require'         => 'APP名字必须',
        // 'app_name.length'          => 'APP名字只能在2到6位',
        // 'app_name.chs'             => '抱歉，APP名字只允许填写中文',
        'merchants_state_id.require'           => '商户权限必须',
        'merchants_state_id.number'            => '抱歉，商户权限必须为数字',
        // 'app_url.require'           => 'APP下载链接必须',
        'operation_type.require'           => 'TYPE必须',
        'operation_type.number'            => '抱歉，TYPE必须为数字',
        'telephone.require'    => '电话必须',
        'telephone.number'     => '电话必须是数字',
        'telephone.regex'      => '电话格式不正确',
        'telephone.length'     => '电话只能在11位',
        'id.require'            => '抱歉，用户ID必须',
        'id.number'            => '抱歉，用户ID必须只允许填写数字',
        'partner_type.require'            => '抱歉，添加类型必须',
        'partner_type.number'            => '抱歉，添加类型必须只允许填写数字',
        'investment_id.number'            => '抱歉，招商中心ID只允许填写数字',
        'download_id.require'           => '抱歉，下载ID必须',
        'download_id.number'           => '抱歉，下载ID格式不正确'
    ];
}