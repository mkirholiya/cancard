<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\HomepageSliderRequest;
use App\Models\HomepageSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageSliderController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.homepage-sliders.index')->only(['sliderList']);
        $this->middleware('permission:admin.homepage-sliders.create')->only(['addSlider']);
        $this->middleware('permission:admin.homepage-sliders.edit|admin.homepage-sliders.show')->only(['editSlider']);
        $this->middleware('permission:admin.homepage-sliders.edit')->only(['updateSlider', 'reorder']);
        $this->middleware('permission:admin.homepage-sliders.delete')->only(['deleteSlider']);
    }

    public function sliderList()
    {
        $sliders = HomepageSlider::ordered()->get();

        return view('backend.homepage_slider.sliderlist', compact('sliders'));
    }

    public function addSlider(HomepageSliderRequest $request)
    {
        $desktopImage = $request->file('desktop_image')->store('uploads/homepage-slider', config('filesystems.default', 'public'));
        $mobileImage = $request->hasFile('mobile_image')
            ? $request->file('mobile_image')->store('uploads/homepage-slider', config('filesystems.default', 'public'))
            : null;

        HomepageSlider::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'secondary_button_text' => $request->secondary_button_text,
            'secondary_button_link' => $request->secondary_button_link,
            'desktop_image' => $desktopImage,
            'mobile_image' => $mobileImage,
            'image_alt_text' => $request->image_alt_text,
            'sort_order' => $request->sort_order ?? 0,
            'status' => (int) $request->input('status', 0),
        ]);

        $notification = [
            'message' => 'Homepage slider added successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('allhomepagesliders')->with($notification);
    }

    public function editSlider($id)
    {
        $slider = HomepageSlider::findOrFail($id);

        return view('backend.homepage_slider.editslider', compact('slider'));
    }

    public function updateSlider(HomepageSliderRequest $request, $id)
    {
        $slider = HomepageSlider::findOrFail($id);

        $desktopImage = $slider->desktop_image;
        if ($request->hasFile('desktop_image')) {
            Storage::disk()->delete($slider->desktop_image);
            $desktopImage = $request->file('desktop_image')->store('uploads/homepage-slider', config('filesystems.default', 'public'));
        }

        $mobileImage = $slider->mobile_image;
        if ($request->hasFile('mobile_image')) {
            if (!empty($slider->mobile_image)) {
                Storage::disk()->delete($slider->mobile_image);
            }
            $mobileImage = $request->file('mobile_image')->store('uploads/homepage-slider', config('filesystems.default', 'public'));
        }

        $slider->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'secondary_button_text' => $request->secondary_button_text,
            'secondary_button_link' => $request->secondary_button_link,
            'desktop_image' => $desktopImage,
            'mobile_image' => $mobileImage,
            'image_alt_text' => $request->image_alt_text,
            'sort_order' => $request->sort_order ?? 0,
            'status' => (int) $request->input('status', 0),
        ]);

        $notification = [
            'message' => 'Homepage slider updated successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('allhomepagesliders')->with($notification);
    }

    public function deleteSlider($id)
    {
        $slider = HomepageSlider::findOrFail($id);

        Storage::disk()->delete($slider->desktop_image);
        if (!empty($slider->mobile_image)) {
            Storage::disk()->delete($slider->mobile_image);
        }

        $slider->delete();

        $notification = [
            'message' => 'Homepage slider deleted successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:homepage_sliders,id',
        ]);

        foreach ($validated['order'] as $index => $id) {
            HomepageSlider::whereKey($id)->update(['sort_order' => $index + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Slider order updated successfully',
        ]);
    }
}
