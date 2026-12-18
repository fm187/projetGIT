<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CatalogExportController extends Controller
{
    public function categories(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['ID', 'Nom', 'Description', 'Créé le'], ';');

            Category::orderBy('name')->each(function (Category $category) use ($output): void {
                fputcsv($output, [
                    $category->id,
                    $category->name,
                    $category->description,
                    $category->created_at?->format('Y-m-d H:i:s'),
                ], ';');
            });

            fclose($output);
        }, 'categories.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function products(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['ID', 'Nom', 'Description', 'Catégorie', 'Photo', 'Créé le'], ';');

            Product::with('category')->orderBy('name')->each(function (Product $product) use ($output): void {
                fputcsv($output, [
                    $product->id,
                    $product->name,
                    $product->description,
                    $product->category->name,
                    $product->photo,
                    $product->created_at?->format('Y-m-d H:i:s'),
                ], ';');
            });

            fclose($output);
        }, 'produits.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
