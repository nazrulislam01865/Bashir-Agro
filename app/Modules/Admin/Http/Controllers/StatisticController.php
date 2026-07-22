<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\StatisticRequest;
use App\Modules\Website\Models\Statistic;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StatisticController extends Controller
{
    public function index(): View
    {
        return view('admin.statistics.index', ['items' => Statistic::query()->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.statistics.form', ['item' => new Statistic()]);
    }

    public function store(StatisticRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'statistics');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) Statistic::query()->max('sort_order') + 1;
        Statistic::create($data);

        return redirect()->route('admin.statistics.index')->with('success', 'Statistic created.');
    }

    public function edit(Statistic $statistic): View
    {
        return view('admin.statistics.form', ['item' => $statistic]);
    }

    public function update(StatisticRequest $request, Statistic $statistic): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = HandlesImages::store($request->file('image'), 'statistics', $statistic->image_path);
        $data['is_active'] = $request->boolean('is_active');
        $statistic->update($data);

        return redirect()->route('admin.statistics.index')->with('success', 'Statistic updated.');
    }

    public function destroy(Statistic $statistic): RedirectResponse
    {
        HandlesImages::delete($statistic->image_path);
        $statistic->delete();

        return back()->with('success', 'Statistic deleted.');
    }
}
