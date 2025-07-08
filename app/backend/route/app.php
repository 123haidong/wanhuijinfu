<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
use think\facade\Route;

Route::get('think', function () {
    return 'hello,ThinkPHP6!';
});

Route::get('hello/:name', 'index/hello');


/**
 * 七牛
 */
Route::post('qiniu/:func','api/Qiniu/:func');

///**
// * finance
// */
//Route::post('finance/:func','backend/Finance/:func');
//
///**
// * getData
// */
//Route::post('getData/:func','backend/GetData/:func');

/**
 * 数据接收
 */
//畅捷
Route::post('getdata', 'backend/GetData/getChangjie');

//快钱
Route::post('getdatas', 'backend/GetData/getQuick');
//乐刷
Route::post('getDataBrush', 'backend/GetData/getDataBrush');
//电银
Route::post('getElectricSilverData', 'backend/GetData/getElectricSilverData');
////青岛互通
//Route::post('getEachOtherData', 'backend/GetData/eachOtherDataConversion');
//汇付
//Route::post('getRemittanceData', 'backend/GetData/getGenTongData');
//易收贝
Route::post('getEasyAcceptData', 'backend/GetData/getEasyData');
//嘉联
Route::post('getJiaLianData', 'backend/GetData/getJiaLianData');
Route::post('getJiaLianSimData', 'backend/GetData/getJiaLianSimData');


//合利宝
Route::post('zyb-dist/dist/getTreasureData', 'backend/GetData/getTreasureData');

/**
 * 云获筹
 */
//接收数据
Route::post('getCloudData', 'backend/GetData/getCloudData');
////申请扣费
//Route::post('cloudgain/applyWithholding', 'backend/GetData/getChangjie');
////申请扣费
//Route::post('cloudgain/depositApply', 'backend/GetData/getChangjie');
//
////首页
//Route::post('cloudgain/index', 'backend/GetData/getChangjie');


//时时绑机
//Route::post('allTime', 'backend/GetData/getChangjie');
//时时数据推送
// Route::post('uploadAllTime', 'backend/GetData/getAllTimeData');
//联动通知
Route::post('linkage/getData', 'backend/GetData/getLinkageData');

/**
 * 收付呗通知
 */
Route::post('receipts/getData', 'backend/GetData/getReceiptsData');
Route::post('receipts/getTraffic', 'backend/GetData/getTraffic');

//Epay
Route::post('getDataEpay', 'backend/GetData/getDataEpay');

//Route::post('getTrafficEpay', 'backend/GetData/getChangjie');
//Route::post('bindingEpay', 'backend/GetData/getChangjie');
//Route::post('uploadbrushdata', 'backend/GetData/getChangjie');
/**
 * 乐榕付
 */
Route::post('getHappyPayData', 'backend/GetData/getHappyPayData');
Route::get('getDataTemplate', 'backend/GetData/getDataTemplate');
Route::post('bindingHappyPay', 'backend/GetData/bindingHappyPay');

/**
 * 直连
 */
Route::post('eachOtherDataConversion', 'backend/GetData/eachOtherDataConversion');
/**
 * 杉德
 */
Route::post('getData/getChineseFirData', 'backend/GetData/getChineseFirData');

Route::post('getPayTreasureData', 'backend/GetData/getPayTreasureData');
/**
 * 汇付
 */
Route::post('getGenTongData', 'backend/GetData/getGenTongData');
/**
 * Epay
 */
Route::post('getData/getDataEpay', 'backend/GetData/getDataEpay');

///**
// * 海科
// */
//Route::post('getDataHeiko', 'backend/GetData/getDataHeiko');


/**
 * 联动优付
 */
Route::post('getBestPayData', 'backend/GetData/getBestPayData');

/**
 * 电银绑机通知
 */
Route::post('terminalBinding', 'backend/GetData/terminalBinding');

/**
 * 电银绑机通知
 */
Route::post('dataConstant', 'backend/GetData/getConstant');

/**
 * 钱宝通知
 */
Route::post('getChamboData', 'backend/GetData/getChamboData');

/**
 * 海POS
 */
Route::post('getSeaPos', 'backend/GetData/getSeaPos');

Route::post('getSeaPosSecond', 'backend/GetData/getSeaPosSecond');


/**
 * 异步导入
 */
Route::post('uploadTradings', 'backend/ContentCard/uploadTradings');

/**
 * 商户异步导入
 */
Route::post('uploadMerchant', 'backend/ContentCard/uploadMerchant');

/**
 * 开店宝接受数据
 */
Route::post('getOpenShopTreasure', 'backend/GetData/getOpenShopTreasure');


/**
 * 合收银
 */
Route::post('getCashRegister', 'backend/GetData/getCashRegister');

Route::post('getOpenShop', 'backend/GetData/getOpenShop');

Route::post('getOpenShopScan', 'backend/GetData/getOpenShopScan');

Route::post('getCombinedCash', 'backend/GetData/getCombinedCash');

Route::post('applyOpenShopPay', 'backend/Finance/applyOpenShopPay');

Route::post('applyOpenModifiedRate', 'backend/Finance/applyOpenModifiedRate');

Route::post('applyOpenBinding', 'backend/Finance/applyOpenBinding');

Route::post('applyOpenChangeDeposit', 'backend/Finance/applyOpenChangeDeposit');

Route::post('getLeYouFuData', 'backend/GetData/getLeYouFuData');





/**
 * 合利宝AES
 */
Route::post('getHelibaultData', 'backend/GetData/getHelibaultData');
Route::post('getOpenShopBind', 'backend/GetData/getOpenShopBind');
/**
 * 拉卡拉（交易）
 */
Route::post('getLacaraData/transaction', 'backend/GetData/getLacaraData');


/**
 * 拉卡拉（手续费）
 */
Route::post('getLacaraCommissionData', 'backend/GetData/getLacaraCommissionData');

/**
 * 拉卡拉（D0）
 */
Route::post('getLacaraCommissionZeroData', 'backend/GetData/getLacaraCommissionZeroData');


/**
 * 拉卡拉（绑定）
 */
Route::post('lacaraBinding/binding', 'backend/GetData/lacaraBinding');

/**
 * 拉卡拉（流量卡）
 */
Route::post('lacaraFlowCard/traffic', 'backend/GetData/lacaraFlowCard');

/**
 * 拉卡拉（查询商户信息）
 */
Route::post('getMerchantInformation', 'backend/Finance/getMerchantInformation');

/**
 * 拉卡拉（梦想+）
 */
Route::post('getLacaraDreamData', 'backend/GetData/getLacaraDreamData');

/**
 * 亿远商服
 */
Route::post('getYiyuanData', 'backend/GetData/getYiyuanData');


/**
 * 元宇客
 */
Route::post('getWonWooData', 'backend/GetData/getWonData');


/**
 * 金小宝
 */
Route::post('getKimboData', 'backend/GetData/getKimboData');



/**
 * 金小宝
 */
Route::post('getShopCheData', 'backend/GetData/getShopCheData');


/**
 * 通过openid 获取 UnionID
 */
Route::post('getUnionIDByOpenid', 'backend/Xiaohui/getUnionIDByOpenid');

/**
 * 推送消息给用户绑定的额微信
 */
Route::post('sendWxMessage', 'backend/Xiaohui/sendWxMessage');


/**
 * 获取微信公众号服务器推送的信息
 */
Route::rule('getPublicOpenid', 'backend/Xiaohui/getPublicOpenid');

/**
 * 国通
 */
Route::post('guoTong', 'backend/GetData/guoTong');
Route::post('guoTongSim', 'backend/GetData/guoTongSim');
/**
 * 国通微智能
 */
Route::post('guoTongWei', 'backend/GetData/guoTongWei');
/**
 * 卡友
 */
Route::post('getCardFriendData', 'backend/GetData/getCardFriendData');


/**
 * 胜钱乐
 */
Route::post('getChanlac', 'backend/GetData/getChanlac');

Route::post('getShengFuTong', 'backend/GetData/getShengFuTong');

///**
// * 快汇宝
// */
//Route::post('getHuibao', 'backend/GetData/getHuibao');

/**
 * 电银付
 */
Route::post('getElectronicBankPayment', 'backend/GetData/getElectronicBankPayment');

/**
 * 展页云
 */
Route::post('getSpreadCloud', 'backend/GetData/getSpreadCloud');

/**
 * 银闪闪
 */
Route::post('getGlitteringSilver', 'backend/GetData/getGlitteringSilver');

/**
 * 钱宝
 */
Route::post('getQianBaoData', 'backend/GetData/getQianBaoData');

/**
 * 合利宝收盈通
 */
Route::post('getCollectData', 'backend/GetData/getCollectData');

/**
 * 拉卡拉逸拓客
 */
Route::post('getExotorData', 'backend/GetData/getExotorData');

/**
 * 拉卡拉逸拓客
 */
Route::post('getLacaraSilverData', 'backend/GetData/getLacaraSilverData');

/**
 * 拉卡拉逸拓客
 */
Route::post('getXinCheckstand', 'backend/GetData/getXinCheckstand');

/**
 * 付临门
 */
Route::post('fuLinmen', 'backend/GetData/fuLinmen');

/**
 * 付临门
 */
Route::post('uploadDischargeCharge', 'backend/ContentCard/uploadDischargeCharge');

/**
 * 安易付
 */
Route::post('getAnYiFuData', 'backend/GetData/getAnYiFuData');

/**
 * 卡友
 */
Route::post('dataCardMate', 'backend/GetData/cardMate');


/**
 * 卡友
 */
Route::post('getQianyibao', 'backend/GetData/getQianyibao');


/**
 * 万联收银（李福松）
 */
Route::post('getWanlianSilver', 'backend/GetData/getWanlianSilver');


/**
 *海科刘建聪
 */
Route::post('getDataOpenPay', 'backend/GetData/getDataOpenPay');

Route::post('getDataWithhold', 'backend/GetData/getDataWithhold');


/**
 *盛意宝
 */
Route::post('getShengYibaoData', 'backend/GetData/getShengYibaoData');

Route::post('getShengShuaData', 'backend/GetData/getShengShuaData');

Route::post('getHarmony', 'backend/GetData/getHarmony');


Route::post('getChuangzhitong', 'backend/GetData/getChuangzhitong');


Route::post('PayInfo', 'backend/GetData/PayInfo');

Route::post('SimFeeNotice', 'backend/GetData/SimFeeNotice');

Route::post('getSupremeTreasureData', 'backend/GetData/getSupremeTreasureData');
/**
 * 融和通
 */
Route::post('getRongHeTongData', 'backend/GetData/getRongHeTongData');

/**
 * 摘星
 */
Route::post('getPickingStarsData', 'backend/GetData/getPickingStarsData');


/**
 * 随行付
 */
Route::post('getAccompanyingData', 'backend/GetData/getAccompanyingData');

Route::post('getHuiyijiaData', 'backend/GetData/getHuiyijiaData');
Route::post('huiyijiaBinding', 'backend/GetData/huiyijiaBinding');
Route::post('huiyijiaSim', 'backend/GetData/huiyijiaSim');

Route::post('getQuickMoneyData', 'backend/GetData/getQuickMoneyData');
Route::post('getQuickMoneySimData', 'backend/GetData/getQuickMoneySimData');

Route::post('getKunyuanData', 'backend/GetData/getKunyuanData');


Route::post('getXiaofuData', 'backend/GetData/getXiaofuData');



/**
 * 衫德刘建聪
 */
Route::post('getSdPay', 'backend/GetData/getSdPay');
Route::post('getSdSim', 'backend/GetData/getSdSim');

Route::post('getGeneral', 'backend/GetData/getGeneral');

Route::post('getAgentData', 'backend/GetData/getAgentData');























































