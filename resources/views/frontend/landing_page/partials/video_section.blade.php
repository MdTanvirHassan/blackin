@if (!empty($slotVideos))
    <section class="blk-lp-sec blk-lp-video-sec {{ !empty($darkTheme) ? 'blk-lp-sec--dark' : '' }}" id="{{ $sectionId }}">
        <div class="container">
            <div class="blk-lp-sec-head lp-reveal">
                <span class="blk-lp-sec-kicker">{{ $kicker }}</span>
                <h2 class="blk-lp-sec-title">{{ $headingMain }} <em>{{ $headingEm }}</em></h2>
            </div>

            @if (count($slotVideos) === 1)
                @php $vid = $slotVideos[0]; $p = $vid['parsed']; @endphp
                <div class="row justify-content-center lp-reveal">
                    <div class="{{ $p['is_vertical'] ? 'col-md-5 col-lg-4' : 'col-lg-10' }}">
                        <div class="blk-lp-vid-card">
                            <div class="blk-lp-vid-stage {{ $p['is_vertical'] ? 'is-vertical' : '' }}">
                                @if ($p['type'] === 'mp4')
                                    <video autoplay muted loop playsinline preload="metadata" poster="{{ $posterImg }}"
                                           onmouseenter="this.controls=true" onmouseleave="this.controls=false">
                                        <source src="{{ $p['embed_url'] }}" type="video/mp4">
                                    </video>
                                @else
                                    <iframe src="{{ $p['embed_url'] }}"
                                            title="{{ $vid['title'] ?: $landingTitle }}"
                                            loading="lazy"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen></iframe>
                                    @if ($p['type'] === 'youtube')
                                        <div class="blk-lp-vid-hover-bar">
                                            <button type="button" class="blk-lp-vid-hover-btn" data-muted="1" onclick="blkLpToggleYtMute(this)">
                                                <i class="las la-volume-mute"></i> Sound
                                            </button>
                                            <button type="button" class="blk-lp-vid-hover-btn" data-paused="0" onclick="blkLpToggleYtPlay(this)">
                                                <i class="las la-pause"></i> Pause
                                            </button>
                                        </div>
                                    @endif
                                @endif
                            </div>
                            @if (!empty($vid['title']))
                                <div class="blk-lp-vid-cap">{{ $vid['title'] }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                @php $colClass = count($slotVideos) === 2 ? 'col-md-6' : 'col-md-6 col-lg-4'; @endphp
                <div class="row justify-content-center">
                    @foreach ($slotVideos as $vid)
                        @php $p = $vid['parsed']; @endphp
                        <div class="{{ $colClass }} mb-4 lp-reveal">
                            <div class="blk-lp-vid-card h-100">
                                <div class="blk-lp-vid-stage {{ $p['is_vertical'] ? 'is-vertical' : '' }}">
                                    @if ($p['type'] === 'mp4')
                                        <video autoplay muted loop playsinline preload="metadata" poster="{{ $posterImg }}"
                                               onmouseenter="this.controls=true" onmouseleave="this.controls=false">
                                            <source src="{{ $p['embed_url'] }}" type="video/mp4">
                                        </video>
                                    @else
                                        <iframe src="{{ $p['embed_url'] }}"
                                                title="{{ $vid['title'] ?: $landingTitle }}"
                                                loading="lazy"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    @endif
                                </div>
                                @if (!empty($vid['title']))
                                    <div class="blk-lp-vid-cap">{{ $vid['title'] }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
