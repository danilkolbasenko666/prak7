<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class TestController extends Controller
{
    public function testArticleGuarded()
    {
        $article = Article::create([
            'title'       => 'Моя первая статья',
            'body'        => 'Текст статьи...',
            'views_count' => 9999 
        ]);
        
        dd($article); 
    }

    public function testProductCrud()
    {
        $all = \App\Models\Product::all();
        $byId = \App\Models\Product::find(5);
        $first = \App\Models\Product::first();
        $findOrFail = \App\Models\Product::findOrFail(5);
    
        dd(compact('all', 'byId', 'first', 'findOrFail'));
    }

    public function testProductCreate()
    {
        $product1 = new \App\Models\Product();
    $product1->name = 'Товар 1';
    $product1->price = 199.99;
    $product1->quantity = 10;
    $product1->save();

    $product2 = \App\Models\Product::create([
        'name' => 'Товар 2',
        'price' => 299.99,
        'quantity' => 5
    ]);
    
    dd($product1, $product2);
    }

    public function testProductUpdate()
    { 
    $product = \App\Models\Product::find(3);
    $product->price = 999.99;
    $product->save();
 
    \App\Models\Product::where('quantity', 0)->update(['is_active' => false]);
    
    dd('Обновлено!', $product);
    }

    public function testProductDelete()
    {
    $product = \App\Models\Product::find(1);
    $product->delete();

    \App\Models\Product::where('price', '<', 10)->delete();

    \App\Models\Product::destroy(2);
    
    dd('Удалено!');
    }
}
