{{-- Partial แท็บข้อมูลทางเทคนิค ภาพรวม และวิดีโอของ TOYO Robotics ซีรีส์ GTH --}}
<div class="toyo-tabs-container mt-4">
    <nav class="w-100">
        <div class="nav nav-tabs custom-toyo-nav" id="gth-tab" role="tablist">
            <a class="nav-item nav-link active" id="gth-overview-tab" data-toggle="tab" href="#gth-overview" role="tab" aria-controls="gth-overview" aria-selected="true">
                <i class="ion-ios-information-circle-outline mr-1"></i> GTH Series Overview
            </a>
            <a class="nav-item nav-link" id="gth-videos-tab" data-toggle="tab" href="#gth-videos" role="tab" aria-controls="gth-videos" aria-selected="false">
                <i class="ion-ios-videocam mr-1"></i> Videos
            </a>
            <a class="nav-item nav-link" id="gth-specs-tab" data-toggle="tab" href="#gth-specs" role="tab" aria-controls="gth-specs" aria-selected="false">
                <i class="ion-ios-settings mr-1"></i> Engineering Specifications
            </a>
            <a class="nav-item nav-link" id="gth-catalogs-tab" data-toggle="tab" href="#gth-catalogs" role="tab" aria-controls="gth-catalogs" aria-selected="false">
                <i class="ion-ios-document mr-1"></i> Catalogs &amp; Manuals
            </a>
            <a class="nav-item nav-link" id="gth-cad-tab" data-toggle="tab" href="#gth-cad" role="tab" aria-controls="gth-cad" aria-selected="false">
                <i class="ion-ios-cube mr-1"></i> CAD Files
            </a>
            <a class="nav-item nav-link" id="gth-ordering-tab" data-toggle="tab" href="#gth-ordering" role="tab" aria-controls="gth-ordering" aria-selected="false">
                <i class="ion-ios-barcode mr-1"></i> Ordering Code
            </a>
        </div>
    </nav>
    <div class="tab-content p-4 bg-white border border-top-0 rounded-bottom shadow-sm" id="gth-tabContent">
        <!-- Tab 1: Overview -->
        <div class="tab-pane fade show active" id="gth-overview" role="tabpanel" aria-labelledby="gth-overview-tab">
            <h4 class="font-weight-bold text-dark mb-3">GTH Series: Industrial-Grade Linear Actuators</h4>
            <p class="lead text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                {!! __('toyo.gth.intro') !!}
            </p>

            <div class="row align-items-center my-4">
                <div class="col-md-4 text-center mb-3">
                    <img src="/backend/img/products/product_49/product_image_49/GTH8@2x.webp" class="img-fluid rounded border shadow-sm p-2 bg-white" alt="GTH8 Series Actuator" style="max-height: 220px;">
                    <small class="d-block text-muted mt-2 font-weight-bold">GTH8 Standard Model</small>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <img src="/backend/img/products/product_49/product_image_49/GTH.webp" class="img-fluid rounded border shadow-sm p-2 bg-white" alt="GTH Overview" style="max-height: 220px;">
                    <small class="d-block text-muted mt-2 font-weight-bold">{{ __('toyo.gth.img_overview') }}</small>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <img src="/backend/img/products/product_49/product_image_49/GTHIntegratedBearings.webp" class="img-fluid rounded border shadow-sm p-2 bg-white" alt="GTH Integrated Bearings" style="max-height: 220px;">
                    <small class="d-block text-muted mt-2 font-weight-bold">{{ __('toyo.gth.img_bearing') }}</small>
                </div>
            </div>

            <h5 class="font-weight-bold text-primary mb-3"><i class="ion-ios-cube mr-2"></i>{{ __('toyo.gth.variants_title') }}</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h6 class="font-weight-bold text-dark"><span class="badge badge-primary mr-2">"S" Variant</span> {{ __('toyo.gth.s_title') }}</h6>
                        <p class="small text-muted mb-0" style="line-height: 1.7;">
                            {{ __('toyo.gth.s_desc') }}
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h6 class="font-weight-bold text-dark"><span class="badge badge-success mr-2">"D" Variant</span> {{ __('toyo.gth.d_title') }}</h6>
                        <p class="small text-muted mb-0" style="line-height: 1.7;">
                            {{ __('toyo.gth.d_desc') }}
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h6 class="font-weight-bold text-dark"><span class="badge badge-danger mr-2">"K" Variant</span> {{ __('toyo.gth.k_title') }}</h6>
                        <p class="small text-muted mb-0" style="line-height: 1.7;">
                            {{ __('toyo.gth.k_desc') }}
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h6 class="font-weight-bold text-dark"><span class="badge badge-warning text-dark mr-2">"M" Variant</span> {{ __('toyo.gth.m_title') }}</h6>
                        <p class="small text-muted mb-0" style="line-height: 1.7;">
                            {!! __('toyo.gth.m_desc') !!}
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-3 border-left border-primary bg-light rounded">
                <h6 class="font-weight-bold text-primary mb-1"><i class="ion-ios-checkmark-circle mr-1"></i> {{ __('toyo.gth.highlights_title') }}</h6>
                <div class="row mt-2">
                    <div class="col-md-3 col-6 mb-2">{!! __('toyo.gth.hl1') !!}</div>
                    <div class="col-md-3 col-6 mb-2">{!! __('toyo.gth.hl2') !!}</div>
                    <div class="col-md-3 col-6 mb-2">{!! __('toyo.gth.hl3') !!}</div>
                    <div class="col-md-3 col-6 mb-2">{!! __('toyo.gth.hl4') !!}</div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Videos -->
        <div class="tab-pane fade" id="gth-videos" role="tabpanel" aria-labelledby="gth-videos-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.gth.videos_title') }}</h4>
            <p class="text-muted mb-4">{{ __('toyo.gth.videos_desc') }}</p>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/LGNLXpnqZYU?si=o0twYxik9jNLLAW3" title="High-Performance Linear Motion Solutions" allowfullscreen></iframe>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="font-weight-bold text-dark mb-1">High-Performance Linear Motion Solutions</h6>
                            <small class="text-muted">{{ __('toyo.gth.vid1') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/WNyoq26j7U8?si=g-XjPn6jPyQRZBdC" title="GTH Series Ball Screw Actuator Overview" allowfullscreen></iframe>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="font-weight-bold text-dark mb-1">GTH Series Ball Screw Actuator Overview</h6>
                            <small class="text-muted">{{ __('toyo.gth.vid2') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/FGzlR3YKyls?si=t2DzqFGAsSZGqEyx" title="GTH Series Automates Nucleic Acid Testing" allowfullscreen></iframe>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="font-weight-bold text-dark mb-1">GTH Series Automates Nucleic Acid Testing</h6>
                            <small class="text-muted">{{ __('toyo.gth.vid3') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/hc_te_Zgya8?si=E-eSiEaJH3jJ5yOk" title="GTH Demo for Egg Packaging" allowfullscreen></iframe>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="font-weight-bold text-dark mb-1">GTH Demo for Egg Packaging</h6>
                            <small class="text-muted">{{ __('toyo.gth.vid4') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 3: Engineering Specifications -->
        <div class="tab-pane fade" id="gth-specs" role="tabpanel" aria-labelledby="gth-specs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.specs_title') }}</h4>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-left">Specification</th>
                            <th>GTH3 / 3K</th>
                            <th>GTH4 / 4D / 4K</th>
                            <th>GTH5 / 5S / 5D / 5K</th>
                            <th>GTH8 / 8S / 8D / 8K</th>
                            <th>GTH12 / 12D / 12M</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.gth.spec_section') }}</th>
                            <td>30 x 30</td>
                            <td>44 x 52</td>
                            <td>54 x 60</td>
                            <td>82 x 78</td>
                            <td>120 x 76</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.gth.spec_repeat') }}</th>
                            <td>&plusmn;5 (&plusmn;0.005 mm)</td>
                            <td>&plusmn;5 (&plusmn;0.005 mm)</td>
                            <td>&plusmn;5 (&plusmn;0.005 mm)</td>
                            <td>&plusmn;5 (&plusmn;0.005 mm)</td>
                            <td>&plusmn;5 (&plusmn;0.005 mm)</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_max_payload') }}</th>
                            <td>14 (H) / 9 (V)</td>
                            <td>22 (H) / 9 (V)<br><small class="text-muted">52 (D-Horiz) / 9 (D-Vert)</small></td>
                            <td>27 (H) / 9 (V)<br><small class="text-muted">64 (D-Horiz) / 6 (D-Vert)</small></td>
                            <td>88 (H) / 11 (V)<br><small class="text-muted">142 (D-Horiz) / 7 (D-Vert)</small></td>
                            <td>241 (H) / 94 (V)<br><small class="text-muted">239 (D-Horiz)</small></td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.gth.spec_thrust') }}</th>
                            <td>84 - 134</td>
                            <td>285 - 461</td>
                            <td>304 - 620</td>
                            <td>657 - 1090</td>
                            <td>578 - 1090</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.gth.spec_travel') }}</th>
                            <td>500<br><small class="text-muted">300 (K)</small></td>
                            <td>1,000<br><small class="text-muted">900 (D) / 800 (K)</small></td>
                            <td>1,050<br><small class="text-muted">910 (D) / 525 (S) / 800 (K)</small></td>
                            <td>1,250<br><small class="text-muted">1100 (D) / 525 (S) / 1100 (K)</small></td>
                            <td>1,250<br><small class="text-muted">1040 (D) / 2200 (M)</small></td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_max_speed') }}</th>
                            <td>480</td>
                            <td>720</td>
                            <td>1,200</td>
                            <td>1,200</td>
                            <td>1,920</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.gth.spec_accel') }}</th>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.gth.spec_temp') }}</th>
                            <td>0 - 40</td>
                            <td>0 - 40</td>
                            <td>0 - 40</td>
                            <td>0 - 40</td>
                            <td>0 - 40</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 4: Catalogs & Manuals -->
        <div class="tab-pane fade" id="gth-catalogs" role="tabpanel" aria-labelledby="gth-catalogs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.catalogs_title') }}</h4>
            <div class="card border p-4 bg-light">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <i class="fa fa-file-pdf-o text-danger" style="font-size: 4rem;"></i>
                    </div>
                    <div class="col-md-7">
                        <h5 class="font-weight-bold text-dark mb-1">{{ __('toyo.gth.catalog_name') }}</h5>
                        <p class="text-muted mb-2">{{ __('toyo.gth.catalog_desc') }}</p>
                        <span class="badge badge-primary px-2 py-1">{{ __('toyo.common.lang_badge') }}</span>
                        <span class="badge badge-success px-2 py-1">PDF Download</span>
                    </div>
                    <div class="col-md-3 text-md-right text-center mt-3 mt-md-0">
                        <a href="/assets/catalogs/GTH_Series_TOYO.pdf" target="_blank" class="btn btn-danger btn-block py-2">
                            <i class="fa fa-download mr-1"></i> {{ __('toyo.common.download_pdf') }}
                        </a>
                        <small class="d-block text-muted mt-1">{{ __('toyo.common.local_server_note') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 5: CAD Files -->
        <div class="tab-pane fade" id="gth-cad" role="tabpanel" aria-labelledby="gth-cad-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.cad_title') }}</h4>
            <p class="text-muted" style="line-height: 1.8;">
                {{ __('toyo.common.cad_desc') }}
            </p>
            <div class="row text-center my-4">
                <div class="col-6 col-md-3 mb-3">
                    <div class="p-3 border rounded bg-light">
                        <img src="/backend/img/products/toyo_common/AutodeskLogo.webp" class="img-fluid mb-2" style="max-height: 40px;" alt="Autodesk">
                        <div class="font-weight-bold">Autodesk Inventor</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-3">
                    <div class="p-3 border rounded bg-light">
                        <img src="/backend/img/products/toyo_common/PROELogo.webp" class="img-fluid mb-2" style="max-height: 40px;" alt="PTC Creo">
                        <div class="font-weight-bold">PTC Creo / Pro-E</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-3">
                    <div class="p-3 border rounded bg-light">
                        <img src="/backend/img/products/toyo_common/CATIALogo.webp" class="img-fluid mb-2" style="max-height: 40px;" alt="CATIA">
                        <div class="font-weight-bold">Dassault CATIA</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-3">
                    <div class="p-3 border rounded bg-light">
                        <img src="/backend/img/products/toyo_common/CADIcon.webp" class="img-fluid mb-2" style="max-height: 40px;" alt="CAD STEP">
                        <div class="font-weight-bold">SolidWorks &amp; STEP</div>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-light rounded border text-center">
                <h5 class="font-weight-bold mb-2">{{ __('toyo.common.cad_portal_heading') }}</h5>
                <a href="https://toyo.partcommunity.com/3d-cad-models/gth-series-standard-built-in-guideway-ball-screw-actuator-toyo?info=toyo%2Fbuilt-in_guideway_ball_screw_actuator&cwid=6508" target="_blank" rel="noopener noreferrer" class="btn btn-primary px-4 py-2 font-weight-bold">
                    <i class="ion-ios-open mr-1"></i> {{ __('toyo.common.cad_portal_btn') }}
                </a>
            </div>
        </div>

        <!-- Tab 6: Ordering Code -->
        <div class="tab-pane fade" id="gth-ordering" role="tabpanel" aria-labelledby="gth-ordering-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.ordering_title') }}</h4>
            <p class="text-muted">{{ __('toyo.gth.ordering_select_model') }}</p>
            <ul class="nav nav-pills mb-3" id="gth-order-pills" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#order-gth3">GTH3 (30W)</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-gth4">GTH4 (50W)</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-gth5">GTH5 (100W)</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-gth8">GTH8 (200W)</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-gth12">GTH12 (400W)</a></li>
            </ul>
            <div class="tab-content border rounded p-3 bg-light text-center">
                <div class="tab-pane fade show active" id="order-gth3">
                    <img src="/backend/img/products/product_49/product_spec_49/GTH3-30W.webp" class="img-fluid border bg-white rounded p-2" alt="GTH3 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-gth4">
                    <img src="/backend/img/products/product_49/product_spec_49/GTH4-50W.webp" class="img-fluid border bg-white rounded p-2" alt="GTH4 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-gth5">
                    <img src="/backend/img/products/product_49/product_spec_49/GTH5-100W.webp" class="img-fluid border bg-white rounded p-2" alt="GTH5 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-gth8">
                    <img src="/backend/img/products/product_49/product_spec_49/GTH8-200W.webp" class="img-fluid border bg-white rounded p-2" alt="GTH8 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-gth12">
                    <img src="/backend/img/products/product_49/product_spec_49/GTH12-400W.webp" class="img-fluid border bg-white rounded p-2" alt="GTH12 Ordering Code">
                </div>
            </div>
        </div>
    </div>
</div>
