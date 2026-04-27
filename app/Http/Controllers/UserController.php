<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;

class UserController extends Controller
{
    public function index()
    {
        // $users = User::all();

        // $users = User::where('age', 30)->get();

        // $users = User::whereBetween('salary', [10000, 50000])->get();

        // $users = User::orderBy('id')->skip(3)->take(100)->get();

        // $users = User::orderBy('id')->skip(3)->take(5)->get();

        // $users = User::whereIn('id', [1, 3, 4, 5])->get();
        // return view('user.index', ['users' => $users]);

        // $user = User::where('age', 30)->first();
        // return view('user.show-age', ['user' => $user]);

        // $user = User::find(3);
        // return view('user.show-id3', ['user' => $user]);

        // $users = User::whereIn('id', [3, 4, 5])->get();
        // return view('user.index', ['users' => $users]);

    }

    public function createUser()
    {
        $user = User::create([
        'name'   => 'Новый Пользователь',
        'age'    => 27,
        'salary' => 55000
        ]);
    
        dd($user); 
    }

    public function updateUser()
    {
        $user = User::find(1);
        $user->name = 'Изменённое Имя';
        $user->salary = 75000;
        $user->save(); 
    
        return view('user.index', ['users' => User::all()]);
    }

    public function deleteOldUsers()
    {
        $deletedCount = User::where('age', '>', 30)->delete();
    
        echo "Удалено пользователей: " . $deletedCount;
    }

    public function deleteUserById()
    {
        User::destroy(3);

        return view('user.index', ['users' => User::all()]);
    }

    public function deleteMultipleUsers()
    {
        User::destroy([4, 5, 6]);

        return view('user.index', ['users' => User::all()]);
    }

    public function testProduct()
    {
        $product = Product::create([
        'name'   => 'Смартфон',
        'price'  => 50000.00,
        'quantity' => 10,
        'is_active' => true 
        ]);
    
        dd($product); 
    }

    public function token()
    {
        $users = User::all();
        $array = $users->toArray();

        dd($array);
    }
}
