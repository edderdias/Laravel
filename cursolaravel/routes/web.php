<?php

use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\Produto2Controller;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
//rota normal
Route::get('/empresa', function(){
return view('site/empresa');
});

//rota que permite todo tipo de acesso, não é comum
Route::any('/any', function(){
    return "Permite todo tipo de acesso http (put, delete, get, post)";
});

//rota com acessos definidos
Route::matCH(['get', 'post'],'/match', function(){
    return "Permissão apenas acessos definidos";
});

//rota passando parametro
Route::get('/produto/{id}/{cat?}', function($id, $cat = ''){
    return "O id do produto é: " .$id."<br>"."A categoria é:" .$cat;
});

//redirecionamento de rota
Route::get('/sobre', function(){
   return redirect('/empresa');
});

//segunda maneira de redirecionamento
//Route::redirect('/sobre', '/empresa');

//metodo mais simples de
//Route::view('/empresa', 'site/empresa');

//Rotas nomeadas
Route::get('/timesnownews', function(){
    return view('news');
})->name('noticias');

Route::get('/novidades', function(){
    return redirect()->route('noticias');
});

//agrupar rota
Route::prefix('admin')->group(function(){
    Route::get('dashboard', function (){
        return "dashboard";
    });
    Route::get('users', function(){
        return "users";
    });
    Route::get('clientes', function(){
        return "clientes";
    });
});

//Agrupar por name
Route::name('admin.')->group(function(){
    Route::get('admin/dashboard', function(){
        return "dashboard";
    })->name('dashboard');

    Route::get('admin/users', function(){
            return "users";
        })->name('users');
    Route::get('admin/clientes', function(){});
});

//Agrupar por grupo
Route::group([
    'prefix' => 'admin',
    'as' => 'admin.'
], function (){
    Route::get('dashboard', function(){
        return "dashboard";
    })->name('dashboard');

    Route::get('users', function(){
        return "users";
    })->name('users');

    Route::get('clientes', function(){
        return "clientes";
    })->name('clientes');
});

//controller
Route::get('/', [ProdutoController::class, 'index'])->name('produto.index');

//controller com parametro
Route::get('/produto/{id?}', [ProdutoController::class, 'show'])->name('produto.show');

//controller resource
Route::resource('produtos', Produto2Controller::class);
