<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class AdminSliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateSlider($request);

        $imagePath = null;

        try {
            $imagePath = $request->file('image')->store('sliders', 'images');

            if (!$imagePath) {
                throw new RuntimeException('ذخیره تصویر اسلاید ناموفق بود.');
            }

            $validated['image'] = $imagePath;
            $validated['is_active'] = $request->boolean('is_active');

            DB::transaction(function () use ($validated) {
                Slider::create($validated);
            });

            return redirect()
                ->route('admin.sliders.index')
                ->with('success', 'اسلاید جدید با موفقیت ایجاد شد.');

        } catch (Throwable $e) {
            if ($imagePath) {
                Storage::disk('images')->delete($imagePath);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'ایجاد اسلاید با مشکل مواجه شد.');
        }
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $validated = $this->validateSlider($request);

        $newImagePath = null;
        $oldImagePath = $slider->image;

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')
                    ->store('sliders', 'images');

                if (!$newImagePath) {
                    throw new RuntimeException('ذخیره تصویر جدید ناموفق بود.');
                }

                $validated['image'] = $newImagePath;
            }

            $validated['is_active'] = $request->boolean('is_active');

            DB::transaction(function () use ($slider, $validated) {
                $lockedSlider = Slider::whereKey($slider->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedSlider->update($validated);
            });

            // تصویر قبلی فقط پس از موفقیت به‌روزرسانی حذف می‌شود.
            if (
                $newImagePath &&
                $oldImagePath &&
                Storage::disk('images')->exists($oldImagePath)
            ) {
                Storage::disk('images')->delete($oldImagePath);
            }

            return redirect()
                ->route('admin.sliders.index')
                ->with('success', 'اسلاید با موفقیت به‌روزرسانی شد.');

        } catch (Throwable $e) {
            if ($newImagePath) {
                Storage::disk('images')->delete($newImagePath);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'به‌روزرسانی اسلاید با مشکل مواجه شد.');
        }
    }

    public function destroy(Slider $slider)
    {
        $imagePath = $slider->image;

        try {
            DB::transaction(function () use ($slider) {
                $lockedSlider = Slider::whereKey($slider->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedSlider->delete();
            });

            // ابتدا رکورد حذف می‌شود و سپس فایل تصویر.
            if (
                $imagePath &&
                Storage::disk('images')->exists($imagePath)
            ) {
                Storage::disk('images')->delete($imagePath);
            }

            return redirect()
                ->route('admin.sliders.index')
                ->with('success', 'اسلاید با موفقیت حذف شد.');

        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('admin.sliders.index')
                ->with('error', 'حذف اسلاید با مشکل مواجه شد.');
        }
    }

    private function validateSlider(Request $request): array
    {
        return $request->validate([
            'title'         => 'nullable|array',
            'title.fa'      => 'nullable|string|max:255',
            'title.en'      => 'nullable|string|max:255',

            'subtitle'      => 'nullable|array',
            'subtitle.fa'   => 'nullable|string|max:255',
            'subtitle.en'   => 'nullable|string|max:255',

            'button_text'   => 'nullable|array',
            'button_text.fa'=> 'nullable|string|max:50',
            'button_text.en'=> 'nullable|string|max:50',

            'link'          => 'nullable|string|max:255',
            'sort_order'    => 'nullable|integer|min:0',
            'image'         => 'sometimes|required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'image.required'     => 'تصویر اسلاید الزامی است.',
            'image.image'        => 'فایل انتخاب‌شده باید تصویر باشد.',
            'image.mimes'        => 'فرمت تصویر باید JPG، PNG یا WEBP باشد.',
            'image.max'          => 'حجم تصویر نباید بیشتر از ۳ مگابایت باشد.',
            'sort_order.integer' => 'ترتیب نمایش باید عدد صحیح باشد.',
            'sort_order.min'     => 'ترتیب نمایش نمی‌تواند منفی باشد.',
        ]);
    }
}
