<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('sort_order')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateSlider($request);

        if ($request->hasFile('image')) {
            // ذخیره عکس در پوشه public/images/sliders
            $validated['image'] = $request->file('image')->store('sliders', 'images');
        }

        $validated['is_active'] = $request->boolean('is_active');
        Slider::create($validated);

        return redirect()->route('admin.sliders.index')->with('success', 'اسلاید جدید با موفقیت ایجاد شد.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $validated = $this->validateSlider($request, $slider->id);

        if ($request->hasFile('image')) {
            if ($slider->image && Storage::disk('images')->exists($slider->image)) {
                Storage::disk('images')->delete($slider->image);
            }
            $validated['image'] = $request->file('image')->store('sliders', 'images');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $slider->update($validated);

        return redirect()->route('admin.sliders.index')->with('success', 'اسلاید با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Slider $slider)
    {
        if ($slider->image && Storage::disk('images')->exists($slider->image)) {
            Storage::disk('images')->delete($slider->image);
        }
        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'اسلاید حذف شد.');
    }

    private function validateSlider(Request $request, $id = null): array
    {
        return $request->validate([
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:50',
            'link'        => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer',
            'image'       => $id ? 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072' : 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'image.required' => 'تصویر اسلاید الزامی است.',
            'image.image'    => 'فایل انتخاب شده باید عکس باشد.',
            'image.max'      => 'حجم عکس نباید بیشتر از ۳ مگابایت باشد.',
        ]);
    }
}