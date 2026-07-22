<?php
namespace App\Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\HeroSectionRequest;
use App\Modules\Website\Models\HeroSection;
use Illuminate\Http\RedirectResponse;
class HeroSectionController extends Controller
{
    public function update(HeroSectionRequest $request): RedirectResponse
    {
        HeroSection::query()->firstOrNew()->fill($request->validated())->save();
        return back()->with('success','Hero content updated.');
    }
}
