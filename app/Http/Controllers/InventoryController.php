<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;

class InventoryController extends Controller
{
    public function general()
    {
        $items = InventoryItem::ownedBy(auth()->id())->orderBy('type')->orderBy('sub_category')->orderBy('name')->get();
        return view('general-stock.index', compact('items'));
    }

    public function generalData()
    {
        $items = InventoryItem::ownedBy(auth()->id())->orderBy('type')->orderBy('name')->get();
        return response()->json($items);
    }
}
