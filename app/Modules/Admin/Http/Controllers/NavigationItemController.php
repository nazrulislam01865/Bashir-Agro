<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\NavigationItemRequest;
use App\Modules\Website\Models\NavigationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NavigationItemController extends Controller
{
    public function index(): View
    {
        return view('admin.navigation.index', [
            'items' => NavigationItem::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.navigation.form', [
            'item' => new NavigationItem(),
            'sections' => NavigationItem::sectionOptions(),
        ]);
    }

    public function store(NavigationItemRequest $request): RedirectResponse
    {
        NavigationItem::create([
            ...$request->safe()->except('is_active'),
            'sort_order' => (int) NavigationItem::query()->max('sort_order') + 1,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.navigation-items.index')->with('success', 'Navigation item created.');
    }

    public function edit(NavigationItem $navigationItem): View
    {
        return view('admin.navigation.form', [
            'item' => $navigationItem,
            'sections' => NavigationItem::sectionOptions(),
        ]);
    }

    public function update(NavigationItemRequest $request, NavigationItem $navigationItem): RedirectResponse
    {
        $navigationItem->update([
            ...$request->safe()->except('is_active'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.navigation-items.index')->with('success', 'Navigation item updated.');
    }

    public function move(Request $request, NavigationItem $navigationItem): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        $operator = $validated['direction'] === 'up' ? '<' : '>';
        $order = $validated['direction'] === 'up' ? 'desc' : 'asc';

        $adjacent = NavigationItem::query()
            ->where('sort_order', $operator, $navigationItem->sort_order)
            ->orderBy('sort_order', $order)
            ->orderBy('id', $order)
            ->first();

        if (! $adjacent) {
            return back();
        }

        DB::transaction(function () use ($navigationItem, $adjacent): void {
            $currentOrder = $navigationItem->sort_order;
            $navigationItem->update(['sort_order' => $adjacent->sort_order]);
            $adjacent->update(['sort_order' => $currentOrder]);
        });

        return back()->with('success', 'Navigation position updated.');
    }

    public function destroy(NavigationItem $navigationItem): RedirectResponse
    {
        $navigationItem->delete();

        return back()->with('success', 'Navigation item deleted.');
    }
}
