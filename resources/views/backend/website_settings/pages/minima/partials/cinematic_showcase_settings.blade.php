@php
    $cs_active_setting = get_setting('cinematic_showcase_active');
    $cs_categories = \App\Models\Category::orderBy('parent_id')->orderBy('order_level', 'desc')->get();
    $cs_table_ready = \Illuminate\Support\Facades\Schema::hasTable('cinematic_showcases');
    $cs_rows = $cs_table_ready ? \App\Models\CinematicShowcase::all()->keyBy('category_id') : collect();
@endphp
<div class="tab-pane fade" id="cinematic_showcase" role="tabpanel" aria-labelledby="cinematic-showcase-tab">
    <form action="{{ route('cinematic_showcase.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="bg-white p-3 p-sm-2rem">
            @if (!$cs_table_ready)
                <div class="alert alert-warning fs-13">
                    {{ translate('The showcase database table does not exist yet. Run the pending database migrations from the SQL Update Manager, then reload this page to configure the categories.') }}
                </div>
            @endif
            <div class="p-4 border mb-3" style="background: #fcfcfc;">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="pr-3">
                        <p class="fs-14 fw-500 mb-1">{{ translate('Cinematic Product Showcase') }}</p>
                        <p class="fs-13 text-muted mb-0">{{ translate('Displays the selected categories as a cinematic editorial showcase on the homepage, immediately before the Featured Categories section.') }}</p>
                    </div>
                    <label class="aiz-switch aiz-switch-success mb-0" title="{{ translate('Enable or disable the showcase') }}">
                        <input type="hidden" name="cinematic_showcase_active" value="0">
                        <input type="checkbox" name="cinematic_showcase_active" value="1" @if ($cs_active_setting == 1) checked @endif>
                        <span></span>
                    </label>
                </div>
            </div>

            <div class="border rounded-2 p-4 mb-4">
                <p class="fs-14 fw-500 mb-1">{{ translate('Campaign header (top of the showcase)') }}</p>
                <p class="fs-12 text-muted mb-3">{{ translate('These texts appear above every category block, at the top of the homepage showcase. Leave a field empty to hide it.') }}</p>
                <div class="row gutters-16">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="col-from-label fs-13 fw-500">{{ translate('Small eyebrow text') }}</label>
                            <input type="text" class="form-control" name="cinematic_showcase_eyebrow"
                                value="{{ get_setting('cinematic_showcase_eyebrow') }}" placeholder="{{ translate('e.g. Winter 2026') }}">
                        </div>
                        <div class="form-group">
                            <label class="col-from-label fs-13 fw-500">{{ translate('Hero heading') }}</label>
                            <input type="text" class="form-control" name="cinematic_showcase_title"
                                value="{{ get_setting('cinematic_showcase_title') }}" placeholder="{{ translate('e.g. Winter Is Coming. Stay Warm in Style.') }}">
                        </div>
                        <div class="form-group mb-lg-0">
                            <label class="col-from-label fs-13 fw-500">{{ translate('Hero subtitle') }}</label>
                            <input type="text" class="form-control" name="cinematic_showcase_subtitle"
                                value="{{ get_setting('cinematic_showcase_subtitle') }}" placeholder="{{ translate('e.g. Your Winter Essentials Are Here.') }}">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="col-from-label fs-13 fw-500">{{ translate('Hero description') }}</label>
                            <textarea class="form-control" rows="3" name="cinematic_showcase_description"
                                placeholder="{{ translate('Short campaign description shown under the heading') }}">{{ get_setting('cinematic_showcase_description') }}</textarea>
                        </div>
                        <div class="row gutters-16">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="col-from-label fs-13 fw-500">{{ translate('Hero CTA button text') }}</label>
                                    <input type="text" class="form-control" name="cinematic_showcase_cta_text"
                                        value="{{ get_setting('cinematic_showcase_cta_text') }}" placeholder="{{ translate('e.g. Explore Winter Collection') }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="col-from-label fs-13 fw-500">{{ translate('Hero CTA button URL') }}</label>
                                    <input type="text" class="form-control" name="cinematic_showcase_cta_url"
                                        value="{{ get_setting('cinematic_showcase_cta_url') }}" placeholder="{{ url('/categories') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <p class="fs-12 text-muted mb-3">
                {{ translate('Tick a category to include it in the showcase, then use its switch to enable or disable that category block. Every category stores its own title, copy, badge, CTA and image. Categories without published products are skipped automatically.') }}
            </p>

            <div id="cs-admin-accordion">
                @foreach ($cs_categories as $cs_index => $cs_category)
                    @php
                        $cs_row = $cs_rows->get($cs_category->id);
                        $cs_selected = $cs_row ? (int) $cs_row->selected : 1;
                        $cs_status = $cs_row ? (int) $cs_row->status : 1;
                        $cs_category_name = $cs_category->getTranslation('name');
                    @endphp
                    <div class="card mb-2">
                        <div class="card-header d-flex align-items-center justify-content-between px-3 py-2">
                            <div class="d-flex align-items-center">
                                <input type="checkbox" id="cs-selected-{{ $cs_category->id }}" name="selected[{{ $cs_category->id }}]" value="1" class="mr-2" @if ($cs_selected) checked @endif>
                                <label for="cs-selected-{{ $cs_category->id }}" class="mb-0 fs-14 fw-500" style="cursor: pointer; padding-left: {{ $cs_category->level * 16 }}px;">
                                    {{ $cs_category_name }}
                                </label>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="fs-12 text-muted mr-2 d-none d-sm-inline">{{ translate('Enabled') }}</span>
                                <label class="aiz-switch aiz-switch-success mb-0 mr-3">
                                    <input type="checkbox" name="status[{{ $cs_category->id }}]" value="1" @if ($cs_status) checked @endif>
                                    <span></span>
                                </label>
                                <a class="text-reset" data-toggle="collapse" href="#cs-panel-{{ $cs_category->id }}" role="button" aria-expanded="{{ $cs_index === 0 ? 'true' : 'false' }}">
                                    <i class="las la-angle-down fs-18"></i>
                                </a>
                            </div>
                        </div>
                        <div id="cs-panel-{{ $cs_category->id }}" class="collapse @if ($cs_index === 0) show @endif" data-parent="#cs-admin-accordion">
                            <div class="card-body">
                                <div class="row gutters-16">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="col-from-label fs-13 fw-500">{{ translate('Showcase title') }}</label>
                                            <input type="text" class="form-control" name="title[{{ $cs_category->id }}]"
                                                value="{{ $cs_row->title ?? '' }}" placeholder="{{ $cs_category_name }}">
                                            <small class="text-muted">{{ translate('Large editorial heading for this category.') }}</small>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-from-label fs-13 fw-500">{{ translate('Category heading') }}</label>
                                            <input type="text" class="form-control" name="heading[{{ $cs_category->id }}]"
                                                value="{{ $cs_row->heading ?? '' }}" placeholder="{{ translate('e.g. Featured Collection') }}">
                                            <small class="text-muted">{{ translate('Small label shown above the title.') }}</small>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-from-label fs-13 fw-500">{{ translate('Subtitle') }}</label>
                                            <input type="text" class="form-control" name="subtitle[{{ $cs_category->id }}]"
                                                value="{{ $cs_row->subtitle ?? '' }}" placeholder="{{ translate('Short supporting line') }}">
                                        </div>
                                        <div class="form-group">
                                            <label class="col-from-label fs-13 fw-500">{{ translate('Promotional badge') }}</label>
                                            <input type="text" class="form-control" name="badge[{{ $cs_category->id }}]"
                                                value="{{ $cs_row->badge ?? '' }}" placeholder="{{ translate('e.g. New Season') }}">
                                            <small class="text-muted">{{ translate('Optional pill shown over the category image.') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="col-from-label fs-13 fw-500">{{ translate('Description') }}</label>
                                            <textarea class="form-control" rows="4" name="description[{{ $cs_category->id }}]"
                                                placeholder="{{ translate('Short editorial description for this category') }}">{{ $cs_row->description ?? '' }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-from-label fs-13 fw-500">{{ translate('Category cover / banner image') }}</label>
                                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                                                </div>
                                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                                <input type="hidden" name="image[{{ $cs_category->id }}]" class="selected-files" value="{{ $cs_row->image ?? '' }}">
                                            </div>
                                            <div class="file-preview box sm"></div>
                                            <small class="text-muted">{{ translate('Leave empty to use the category cover image.') }}</small>
                                        </div>
                                        <div class="row gutters-16">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="col-from-label fs-13 fw-500">{{ translate('CTA button text') }}</label>
                                                    <input type="text" class="form-control" name="cta_text[{{ $cs_category->id }}]"
                                                        value="{{ $cs_row->cta_text ?? '' }}" placeholder="{{ translate('Explore the Collection') }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="col-from-label fs-13 fw-500">{{ translate('Section display order') }}</label>
                                                    <input type="number" class="form-control" name="sort_order[{{ $cs_category->id }}]"
                                                        value="{{ $cs_row->sort_order ?? $cs_index + 1 }}" min="0">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="col-from-label fs-13 fw-500">{{ translate('CTA button URL') }}</label>
                                            <input type="text" class="form-control" name="cta_url[{{ $cs_category->id }}]"
                                                value="{{ $cs_row->cta_url ?? '' }}" placeholder="{{ route('products.category', $cs_category->slug) }}">
                                            <small class="text-muted">{{ translate('Leave empty to link to this category page.') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Save Button -->
            <div class="mt-4 text-right">
                <button type="submit" class="btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success">{{ translate('Save') }}</button>
            </div>
        </div>
    </form>
</div>
