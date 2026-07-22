<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Http\Requests\ContactSectionRequest;
use App\Modules\Website\Models\ContactSection;
use App\Support\HandlesImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactSectionController extends Controller
{
    public function edit(): View
    {
        return view('admin.contact.edit', ['item' => ContactSection::query()->firstOrNew()]);
    }

    public function update(ContactSectionRequest $request): RedirectResponse
    {
        $item = ContactSection::query()->firstOrNew();
        $data = $request->safe()->except(['address_icon', 'phone_icon', 'email_icon', 'hours_icon']);

        foreach (['address', 'phone', 'email', 'hours'] as $icon) {
            $column = $icon.'_icon_path';
            $data[$column] = HandlesImages::store($request->file($icon.'_icon'), 'contact-icons', $item->{$column});
        }

        $item->fill($data)->save();

        return back()->with('success', 'Contact section updated.');
    }
}
