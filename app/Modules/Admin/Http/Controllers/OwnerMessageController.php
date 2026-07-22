<?php
namespace App\Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\OwnerMessageRequest;
use App\Modules\Website\Models\OwnerMessage;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class OwnerMessageController extends Controller
{
    public function edit(): View { return view('admin.owner-message.edit',['item'=>OwnerMessage::query()->firstOrNew()]); }
    public function update(OwnerMessageRequest $request): RedirectResponse { $item=OwnerMessage::query()->firstOrNew(); $data=$request->safe()->except('image'); $data['image_path']=HandlesImages::store($request->file('image'),'owner',$item->image_path); $item->fill($data)->save(); return back()->with('success','Owner message updated.'); }
}
