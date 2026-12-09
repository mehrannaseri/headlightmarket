<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Libraries\FileManager;
use App\Models\TrustBadge;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Trust seals and licences shown in the footer (Enamad, Samandehi, payment gateways, ...).
 */
class TrustBadgeController extends Controller
{
    public function index()
    {
        $badges = TrustBadge::orderBy('position')->orderBy('id')->get();
        return view('panel.trust-badge.index', compact('badges'));
    }

    public function store(Request $request)
    {
        TrustBadge::create($this->badgeData($request));
        TrustBadge::forgetCache();
        return back()->with('success', 'نماد اضافه شد');
    }

    public function update($id, Request $request)
    {
        $badge = TrustBadge::findOrFail($id);
        $badge->update($this->badgeData($request, $badge));
        TrustBadge::forgetCache();
        return back()->with('success', 'نماد ویرایش شد');
    }

    public function destroy($id)
    {
        $badge = TrustBadge::findOrFail($id);
        FileManager::removeUpload($badge->image, 'trust');
        $badge->delete();
        TrustBadge::forgetCache();
        return back()->with('success', 'نماد حذف شد');
    }

    private function badgeData(Request $request, TrustBadge $badge = null)
    {
        $data = $this->validate($request, [
            'title' => 'required|max:80',
            'type' => ['required', Rule::in(array_keys(TrustBadge::TYPES))],
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:1024',
            'image_url' => 'nullable|url|max:500',
            'link' => 'nullable|url|max:500',
            'code' => 'required_if:type,code|nullable|max:5000',
            'position' => 'nullable|integer|min:0|max:65535',
        ], [
            'title.required' => 'عنوان نماد را وارد کنید',
            'image.mimes' => 'تصویر باید png، jpg، gif، svg یا webp باشد',
            'image.max' => 'حجم تصویر حداکثر ۱ مگابایت است',
            'image_url.url' => 'آدرس تصویر باید یک لینک کامل (https://...) باشد',
            'link.url' => 'لینک باید یک آدرس کامل (https://...) باشد',
            'code.required_if' => 'کد HTML نماد را وارد کنید',
        ]);

        // a new upload or a picture link replaces the current picture
        $image = $badge ? $badge->image : null;
        if($request->hasFile('image') || $request->filled('image_url')){
            FileManager::removeUpload($image, 'trust');
            $image = $request->hasFile('image') ? FileManager::uploadAs($request->file('image'), 'trust') : trim($data['image_url']);
        }
        if($data['type'] == 'image' && ! $image)
            throw ValidationException::withMessages(['image' => 'برای این نماد تصویر آپلود کنید یا آدرس تصویر را وارد کنید']);

        return [
            'title' => trim($data['title']),
            'type' => $data['type'],
            'image' => $image,
            'link' => $data['link'] ?? null,
            'popup' => $request->boolean('popup'),
            'code' => isset($data['code']) ? trim($data['code']) : null,
            'position' => (int) ($data['position'] ?? 0),
            'status' => $request->boolean('status'),
        ];
    }
}
