<?php

use Webman\Route;

Route::group('/admin/app/codegen', function () {
    // GET 请求路由
    Route::get("/table/index", [\plugin\codegen\app\controller\TableController::class, 'index']);
    Route::get("/table/source", [\plugin\codegen\app\controller\TableController::class, 'source']);
    Route::get("/table/sourceTable", [\plugin\codegen\app\controller\TableController::class, 'sourceTable']);
    Route::get("/table/read", [\plugin\codegen\app\controller\TableController::class, 'read']);
    Route::get("/table/preview", [\plugin\codegen\app\controller\TableController::class, 'preview']);
    Route::get("/table/generate", [\plugin\codegen\app\controller\TableController::class, 'generate']);
    Route::get("/table/getTableColumns", [\plugin\codegen\app\controller\TableController::class, 'getTableColumns']);

    // POST 请求路由
    Route::put("/table/update", [\plugin\codegen\app\controller\TableController::class, 'update']);
    Route::delete("/table/realDestroy", [\plugin\codegen\app\controller\TableController::class, 'realDestroy']);
    Route::post("/table/loadTable", [\plugin\codegen\app\controller\TableController::class, 'loadTable']);
    Route::post("/table/sync", [\plugin\codegen\app\controller\TableController::class, 'sync']);
    Route::post("/table/generateFile", [\plugin\codegen\app\controller\TableController::class, 'generateFile']);
    Route::post("/table/saveDesign", [\plugin\codegen\app\controller\TableController::class, 'saveDesign']);
    Route::post("/table/saveSearchDesign", [\plugin\codegen\app\controller\TableController::class, 'saveSearchDesign']);
});
