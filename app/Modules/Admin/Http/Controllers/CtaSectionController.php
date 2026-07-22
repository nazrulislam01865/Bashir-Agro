<?php
namespace App\Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\CtaSectionRequest;
use App\Modules\Website\Models\CtaSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class CtaSectionController extends Controller
{
    public function edit(): View { return view('admin.cta.edit',['item'=>CtaSection::query()->firstOrNew()]); }
    public function update(CtaSectionRequest $request): RedirectResponse { CtaSection::query()->firstOrNew()->fill($request->validated())->save(); return back()->with('success','Call-to-action section updated.'); }
}
