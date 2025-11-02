<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    //
    public function createProduct(Request $request)
    {
        $request->validate([
            'nom' => "required",
            'description' => "required",
            'prix' => "required",
        ]);

        $productCreated = Produit::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix,
        ]);

        return response()->json([
            "message" => "Produit crée avec succès",
            "Description" => $productCreated
        ],201);
    }

    public function listProduct()
    {
        $productList = Produit::all();
        return response([
            'AllProducts' => $productList
        ]);
    }

    public function deleteProduct($id)
    {
        $productDelete = Produit::find($id);

        if ($productDelete) {
            $productDelete->delete();

            return response()->json([
                "message" => "Produit supprimé avec succès"
            ], 204);
        }
        return response([
            "message" => "Le produit n'existe pas !"
        ]);
    }

    public function updateProduct(Request $request, $id)
    {
        $productUpdate = Produit::find($id);

        if ($productUpdate) {

            $request->validate([
                "nom" => "required",
                "description" => "required",
                "prix" => "required",
            ]);

            $productUpdate->update([
                "nom" => $request->nom,
                "description" => $request->description,
                "prix" => $request->prix,
            ]);

            return response()->json([
                "message" => "Produit modifié avec succès !"
            ], 201);
        }

        return response([
            "message" => "Le produit n'existe pas !"
        ]);
    }
}
