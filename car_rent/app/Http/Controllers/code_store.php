<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class code_store extends Controller
{
                //     Route::get('/about', function(){
                //     return view('about');
                // }); // or you can use this code for abouce route "Route::view('/about','about');"

                // // get route from another page
                // // Route::get('/product1/{id}', function(string $id){
                // //     // Logic to handle the product with the given ID
                // //     return "product ID= $id";
                // // });// Add your route logic here

                // Route::get('/product2/{catagory?}', function(string $catagory=null){
                //     // Logic to handle the product with the given category
                //     return "product category= $catagory";

                // });


                // //Route parameter validation
                //         Route::get('/product3/{id}', function(string $id){
                //             // Logic to handle the product with the given ID
                //             return "product ID= $id";
                //         })->whereNumber("id"); // This will only accept numeric values for the id parameter


                // // Route parameter regex
                //         Route::get('/product4/{id}', function(string $id){
                //             return "well done";
                //         })->where('id','[a-z]+'); // This will only accept the specified values small spalling (a-z) for the id parameter

                //         Route::get('/{lang}/product5/{id}', function(string $lang, string $id){
                //             return "yes well done it.";
                //         })->where(['lang'=>'[a-z]{2}', 'id'=>'\d{4,}']); // This will only accept the specified values small spalling (a-z) for the lang parameter and numeric values with at least 4 digits for the id parameter

                //         Route::get('/search/{search}', function(string $search){
                //             return $search;
                //         })->where('search','.+'); // This will accept any non-empty string for the search parameter


                //         ## Route groups
                //         Route::prefix('admin')->group(function(){
                //             Route::get('/users', function(){
                //                 return 'admin/users';
                //             });
                //         });


                //         ## Fallback Routes
                //         Route::fallback(function(){
                //             return 'Error try it again please, fallback route';
                //         });

                //         ## functional routes that add two numbers
                //         Route::get('sum/{a}/{b}', function(float $a, float $b){
                //             return $a + $b;
                //         })->whereNumber(['a', 'b']); // This will only accept numeric values for the a and b parameters

                // # Route controller
                //     // Route::get('/car', [CarController::class, 'index']); // This will call the index method of the CarController

                // # grouping routes of controller
                //     // Route::controller(CarController::class)->group(function(){
                //     //     Route::get('/car', 'index'); // This will call the index method of the CarController
                //     //     // You can add more routes here for other methods in the CarController
                //     //     Route::get('/mycar', 'myCar'); // Example for another method

                //     // });

}
