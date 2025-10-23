<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function categoriesAjax(Request $request)
    {
        $response = [
            "success" => false,
            "last" => $last = false
        ];
        if ($request->ajax()) {
            //GNn no necesita cambiar por ser los primeros 22 que se desplegaran (a menos que hayan mas de 100 indices)
            $categories = Category::where('global_identifier', 'LIKE', $request->value."__")->select('global_identifier', 'nombre')->get();
            $column = ($request->column)+1;
            if (count($categories) === 0) {
                $categories = Category::where('global_identifier', 'LIKE', $request->value)->select('cod', 'nombre')->get();
                $last = true;
            }
            $response = [
                "success" => true,
                "last" => $last,
                "data" => $categories,
                "column" => $column
            ];
        }
        return response()->json($response);
    }
}
