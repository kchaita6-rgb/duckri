{{-- Partial แท็บข้อมูลทางเทคนิคและภาพรวมของ TOYO Robotics ซีรีส์ ETB (Overview / Engineering Specifications / ฯลฯ) --}}
<div class="toyo-tabs-container mt-4">
    <nav class="w-100">
        <div class="nav nav-tabs custom-toyo-nav" id="etb-tab" role="tablist">
            <a class="nav-item nav-link active" id="etb-overview-tab" data-toggle="tab" href="#etb-overview" role="tab" aria-controls="etb-overview" aria-selected="true">
                <i class="ion-ios-information-circle-outline mr-1"></i> ETB Series Overview
            </a>
            <a class="nav-item nav-link" id="etb-specs-tab" data-toggle="tab" href="#etb-specs" role="tab" aria-controls="etb-specs" aria-selected="false">
                <i class="ion-ios-settings mr-1"></i> Engineering Specifications
            </a>
            <a class="nav-item nav-link" id="etb-catalogs-tab" data-toggle="tab" href="#etb-catalogs" role="tab" aria-controls="etb-catalogs" aria-selected="false">
                <i class="ion-ios-document mr-1"></i> Catalogs &amp; Manuals
            </a>
            <a class="nav-item nav-link" id="etb-cad-tab" data-toggle="tab" href="#etb-cad" role="tab" aria-controls="etb-cad" aria-selected="false">
                <i class="ion-ios-cube mr-1"></i> CAD Files
            </a>
            <a class="nav-item nav-link" id="etb-ordering-tab" data-toggle="tab" href="#etb-ordering" role="tab" aria-controls="etb-ordering" aria-selected="false">
                <i class="ion-ios-barcode mr-1"></i> Ordering Code
            </a>
        </div>
    </nav>
    <div class="tab-content p-4 bg-white border border-top-0 rounded-bottom shadow-sm" id="etb-tabContent">
        <!-- Tab 1: Overview -->
        <div class="tab-pane fade show active" id="etb-overview" role="tabpanel" aria-labelledby="etb-overview-tab">
            <h4 class="font-weight-bold text-dark mb-3">ETB Series: High-Speed, Long-Stroke Belt Drive Actuators</h4>
            <p class="lead text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                {!! __('toyo.etb.intro') !!}
            </p>

            <div class="row align-items-center my-4">
                <div class="col-md-6 text-center mb-3">
                    <img src="/backend/img/products/product_52/product_image_52/ETB14M@2x.webp" class="img-fluid rounded border shadow-sm" alt="ETB Series Main" style="max-height: 250px;">
                    <small class="d-block text-muted mt-2">{{ __('toyo.etb.img_overview') }}</small>
                </div>
                <div class="col-md-6 text-center mb-3">
                    <img src="/backend/img/products/product_52/product_image_52/ETB10@2x.webp" class="img-fluid rounded border shadow-sm" alt="ETB10 Actuator" style="max-height: 250px;">
                    <small class="d-block text-muted mt-2">{{ __('toyo.etb.img_compact') }}</small>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h5 class="font-weight-bold text-primary"><i class="ion-ios-speedometer mr-2"></i>{{ __('toyo.etb.feat1_title') }}</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            @foreach(__('toyo.etb.feat1_items') as $li)
                                <li>{!! $li !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h5 class="font-weight-bold text-success"><i class="ion-ios-construct mr-2"></i>{{ __('toyo.etb.feat2_title') }}</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            @foreach(__('toyo.etb.feat2_items') as $li)
                                <li>{!! $li !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3 border-left border-primary bg-light rounded">
                <h6 class="font-weight-bold text-primary mb-1"><i class="ion-ios-briefcase mr-1"></i> {{ __('toyo.common.applications') }}</h6>
                <p class="mb-0 text-muted" style="line-height: 1.7;">
                    {{ __('toyo.etb.apps') }}
                </p>
            </div>
        </div>

        <!-- Tab 2: Engineering Specifications -->
        <div class="tab-pane fade" id="etb-specs" role="tabpanel" aria-labelledby="etb-specs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.specs_title') }}</h4>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-left">Specification</th>
                            <th>ETB10</th>
                            <th>ETB14M</th>
                            <th>ETB17M</th>
                            <th>ETB22M</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_size') }}</th>
                            <td>100 x 78</td>
                            <td>135 x 93</td>
                            <td>170 x 108</td>
                            <td>220 x 134</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_repeatability') }}</th>
                            <td>&plusmn;0.05 mm</td>
                            <td>&plusmn;0.04 mm (&plusmn;40 &micro;m)</td>
                            <td>&plusmn;0.04 mm (&plusmn;40 &micro;m)</td>
                            <td>&plusmn;0.04 mm (&plusmn;40 &micro;m)</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.etb.spec_lead') }}</th>
                            <td>80 mm</td>
                            <td>100 mm</td>
                            <td>100 mm</td>
                            <td>100 mm</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_max_speed') }}</th>
                            <td>3,000</td>
                            <td>5,000</td>
                            <td>5,000</td>
                            <td>5,000</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_horiz_payload') }}</th>
                            <td>25</td>
                            <td>122.2</td>
                            <td>191.2</td>
                            <td>263.8</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_stroke_range') }}</th>
                            <td>100 - 3,000</td>
                            <td>100 - 5,000</td>
                            <td>100 - 5,000</td>
                            <td>100 - 5,000</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_motor_output') }}</th>
                            <td>100W</td>
                            <td>200W / 400W</td>
                            <td>400W / 750W</td>
                            <td>750W / 1000W</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 3: Catalogs & Manuals -->
        <div class="tab-pane fade" id="etb-catalogs" role="tabpanel" aria-labelledby="etb-catalogs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.catalogs_title') }}</h4>
            <div class="card border p-4 bg-light">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <i class="fa fa-file-pdf-o text-danger" style="font-size: 4rem;"></i>
                    </div>
                    <div class="col-md-7">
                        <h5 class="font-weight-bold text-dark mb-1">{{ __('toyo.etb.catalog_name') }}</h5>
                        <p class="text-muted mb-2">{{ __('toyo.etb.catalog_desc') }}</p>
                        <span class="badge badge-primary px-2 py-1">{{ __('toyo.common.lang_badge') }}</span>
                        <span class="badge badge-success px-2 py-1">PDF Download</span>
                    </div>
                    <div class="col-md-3 text-md-right text-center mt-3 mt-md-0">
                        <a href="/assets/catalogs/ETB_Series_TOYO.pdf" target="_blank" class="btn btn-danger btn-block py-2">
                            <i class="fa fa-download mr-1"></i> {{ __('toyo.common.download_pdf') }}
                        </a>
                        <small class="d-block text-muted mt-1">{{ __('toyo.common.local_server_note') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 4: CAD Files -->
        <div class="tab-pane fade" id="etb-cad" role="tabpanel" aria-labelledby="etb-cad-tab">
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
                <a href="https://toyo.partcommunity.com/3d-cad-models/etb-series-belt-drive-cylinder-toyo?info=toyo%2Fbelt_drive_cylinder&cwid=3023" target="_blank" rel="noopener noreferrer" class="btn btn-primary px-4 py-2 font-weight-bold">
                    <i class="ion-ios-open mr-1"></i> {{ __('toyo.common.cad_portal_btn') }}
                </a>
            </div>
        </div>

        <!-- Tab 5: Ordering Code -->
        <div class="tab-pane fade" id="etb-ordering" role="tabpanel" aria-labelledby="etb-ordering-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.ordering_title') }}</h4>
            <p class="text-muted">{{ __('toyo.common.ordering_select_model') }}</p>
            <ul class="nav nav-pills mb-3" id="etb-order-pills" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#order-etb14m">ETB14M</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-etb17m">ETB17M</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-etb22m">ETB22M</a></li>
            </ul>
            <div class="tab-content border rounded p-3 bg-light text-center">
                <div class="tab-pane fade show active" id="order-etb14m">
                    <img src="/backend/img/products/product_52/product_spec_52/ETB14M.webp" class="img-fluid border bg-white rounded p-2" alt="ETB14M Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-etb17m">
                    <img src="/backend/img/products/product_52/product_spec_52/ETB17M.webp" class="img-fluid border bg-white rounded p-2" alt="ETB17M Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-etb22m">
                    <img src="/backend/img/products/product_52/product_spec_52/ETB22M.webp" class="img-fluid border bg-white rounded p-2" alt="ETB22M Ordering Code">
                </div>
            </div>
        </div>
    </div>
</div>