<?php

use DagaSmart\BizAdmin\Middleware\Authenticate;
use DagaSmart\BizAdmin\Middleware\Permission;
use DagaSmart\Trade\Http\Controllers;
use DagaSmart\Trade\Http\Middleware;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

// 需登录与鉴权
Route::group([
    'prefix' => 'trade',
    'middleware' => [
        Middleware\Middleware::class,
    ],
], function (Router $router) {
    // 交易订单
    $router->resource('order', Controllers\OrderController::class);
    // 交易流水
    $router->resource('record', Controllers\RecordController::class);
    // 账单结算
    $router->resource('settle', Controllers\SettleController::class);
    // 交易分析
    $router->resource('stat', Controllers\StatController::class);
    // 支付设置
    $router->resource('settings', Controllers\SettingController::class);
    // 交易付款
    $router->get('payment/order/{order_no}', [Controllers\PaymentController::class, 'order']);
    // 交易退款
    $router->put('refund/order/{id}', [Controllers\RefundController::class, 'order']);
    // 交易流水
    $router->get('order/{id}/log', [Controllers\OrderController::class, 'log']);
    // 动态图表
    $router->get('record/chart/data', [Controllers\RecordController::class, 'chartData']);
    // 动态图表
    $router->get('record/chart/status/data', [Controllers\RecordController::class, 'statusData']);

});

// 免登录无限制
Route::group([
    'prefix' => 'trade',
], function (Router $router) {
    // 识别终端/生成订单
    $router->get('payment/detect/{ciphertext}', [Controllers\PaymentController::class, 'detect'])->withoutMiddleware([Authenticate::class, Permission::class]);
    $router->get('payment/order/{source}/{ciphertext}', [Controllers\PaymentController::class, 'order'])->withoutMiddleware([Authenticate::class, Permission::class]);
    $router->get('payment/return', [Controllers\PaymentController::class, 'return'])->withoutMiddleware([Authenticate::class, Permission::class]);

    // 支付同步回调
    $router->get('return/{channel}', [Controllers\ReturnController::class, 'handle'])->withoutMiddleware([Authenticate::class, Permission::class]);
    // 支付异步回调
    $router->get('notify/{channel}', [Controllers\NotifyController::class, 'handle'])->withoutMiddleware([Authenticate::class, Permission::class]);

});
