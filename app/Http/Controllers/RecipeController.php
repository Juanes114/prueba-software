<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Product;
use App\Models\Supply;
use App\Models\Recipe_supply;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recipes = Recipe::all();
        $products = Product::all();
        $supplies = Supply::all();
        $recipe_supplies = Recipe_supply::all();
        return view('recipes.index', compact('recipes', 'products', 'supplies', 'recipe_supplies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        $supplies = Supply::all();
        return view('recipes.create', compact('supplies', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $recipe = new Recipe();
        $recipe -> product_id = $request->product_id;
        $recipe->save();

        $selectdSupplies = $request->supplies;

        foreach ($selectdSupplies as $supply) {
            /**$recipe->supplies()->attach($supply['id'], ['quantity' => $supply['quantity']]);/** */
            if(isset($supply['selected'])){
                $recipeSupply = new Recipe_supply();
                $recipeSupply->recipe_id = $recipe->id;
                $recipeSupply->supply_id = $supply['id'];
                $recipeSupply->quantity = $supply['quantity']??1;
                $recipeSupply->save();
            }
        }
        return redirect()->route('recipes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $recipe = Recipe::find($id);
        $recipe_supplies = Recipe_supply::where('recipe_id', $id)->get();
        $product = Product::find($recipe->product_id);
        return view('recipes.edit', compact('recipe' , 'recipe_supplies' , 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {
        $recipe = Recipe::find($request->id);
        $recipe->product_id = $request->product_id;
        
        $selectedRecipeSupplies = $request->recipe_supplies;
        foreach ($selectedRecipeSupplies as $recipeSupply) {
                $recipe_supply = Recipe_supply::find($recipeSupply['id']);
                $recipe_supply->quantity = $recipeSupply['quantity'];
                $recipe_supply->save();
        }
        return redirect()->route('recipes.index');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $recipe = Recipe::find($id);
        $recipe_supplies = Recipe_supply::where('recipe_id', $id)->get();
        foreach ($recipe_supplies as $recipe_supply) {
            $recipe_supply->delete();
        }
        $recipe->delete();
        return redirect()->route('recipes.index');
    }
}
