<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\Shop;

class ShopController extends Controller
{
    public function index()
    {
        // 1対多の関係を使って、あるエリアに属する店舗を取得する
        $shops = Area::find(1)->shops;

        // 親モデルを使って、ある店舗に属するエリアを取得する
        $area = Shop::find(3);
        
        //多対多の関係を使って、あるルートに属する店舗を取得する
        $routes = Shop::find(1)->routes()->get();

        dd($shops, $area, $routes);
    }
}
