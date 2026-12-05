<?php

namespace App\Http\Controllers;

use Artisan;
use App\Models\Category;
use App\Models\BusinessSetting;
use App\Models\CinematicShowcase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CinematicShowcaseController extends Controller
{
    /**
     * Save the master toggle and the per-category showcase content.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'selected'    => 'nullable|array',
            'status'      => 'nullable|array',
            'title'       => 'nullable|array',
            'heading'     => 'nullable|array',
            'subtitle'    => 'nullable|array',
            'description' => 'nullable|array',
            'badge'       => 'nullable|array',
            'cta_text'    => 'nullable|array',
            'cta_url'     => 'nullable|array',
            'image'       => 'nullable|array',
            'sort_order'  => 'nullable|array',
            'cinematic_showcase_eyebrow'     => 'nullable|string|max:200',
            'cinematic_showcase_title'       => 'nullable|string|max:200',
            'cinematic_showcase_subtitle'    => 'nullable|string|max:200',
            'cinematic_showcase_description' => 'nullable|string|max:1000',
            'cinematic_showcase_cta_text'    => 'nullable|string|max:120',
            'cinematic_showcase_cta_url'     => 'nullable|string|max:500',
        ]);

        $activeSetting = BusinessSetting::where('type', 'cinematic_showcase_active')->first();
        if ($activeSetting == null) {
            $activeSetting = new BusinessSetting;
            $activeSetting->type = 'cinematic_showcase_active';
        }
        $activeSetting->value = $request->input('cinematic_showcase_active') == 1 ? 1 : 0;
        $activeSetting->save();

        // Campaign header copy (independent text for the top of the showcase)
        $headerSettings = [
            'cinematic_showcase_eyebrow',
            'cinematic_showcase_title',
            'cinematic_showcase_subtitle',
            'cinematic_showcase_description',
            'cinematic_showcase_cta_text',
            'cinematic_showcase_cta_url',
        ];

        foreach ($headerSettings as $headerSettingType) {
            $headerSetting = BusinessSetting::where('type', $headerSettingType)->first();
            if ($headerSetting == null) {
                $headerSetting = new BusinessSetting;
                $headerSetting->type = $headerSettingType;
            }
            $headerSetting->value = $request->input($headerSettingType);
            $headerSetting->save();
        }

        // The showcase table may not exist yet on a fresh deployment (before
        // migrations run). Saving the settings must still succeed in that case.
        if (!Schema::hasTable('cinematic_showcases')) {
            flash(translate('Showcase settings saved. Run the pending database migrations to enable the category showcase.'))->warning();
            return redirect()->to(url()->previous() . '#cinematic_showcase');
        }

        $selected = (array) $request->input('selected', []);
        $statuses = (array) $request->input('status', []);

        foreach (Category::pluck('id') as $categoryId) {
            $showcase = CinematicShowcase::firstOrNew(['category_id' => $categoryId]);

            $showcase->selected    = array_key_exists($categoryId, $selected) ? 1 : 0;
            $showcase->status      = array_key_exists($categoryId, $statuses) ? 1 : 0;
            $showcase->title       = $request->input('title.' . $categoryId);
            $showcase->heading     = $request->input('heading.' . $categoryId);
            $showcase->subtitle    = $request->input('subtitle.' . $categoryId);
            $showcase->description = $request->input('description.' . $categoryId);
            $showcase->badge       = $request->input('badge.' . $categoryId);
            $showcase->cta_text    = $request->input('cta_text.' . $categoryId);
            $showcase->cta_url     = $request->input('cta_url.' . $categoryId);
            $showcase->image       = $request->input('image.' . $categoryId);
            $showcase->sort_order  = (int) $request->input('sort_order.' . $categoryId, 0);
            $showcase->save();
        }

        Artisan::call('cache:clear');

        flash(translate('Cinematic showcase updated successfully'))->success();

        return redirect()->to(url()->previous() . '#cinematic_showcase');
    }
}
