{{-- Partial แท็บข้อมูลทางเทคนิคและภาพรวมของ TOYO Robotics ซีรีส์ CGTH (Overview / Engineering Specifications / ฯลฯ) --}}
<div class="toyo-tabs-container mt-4">
    <nav class="w-100">
        <div class="nav nav-tabs custom-toyo-nav" id="cgth-tab" role="tablist">
            <a class="nav-item nav-link active" id="cgth-overview-tab" data-toggle="tab" href="#cgth-overview" role="tab" aria-controls="cgth-overview" aria-selected="true">
                <i class="ion-ios-information-circle-outline mr-1"></i> CGTH Series Overview
            </a>
            <a class="nav-item nav-link" id="cgth-specs-tab" data-toggle="tab" href="#cgth-specs" role="tab" aria-controls="cgth-specs" aria-selected="false">
                <i class="ion-ios-settings mr-1"></i> Engineering Specifications
            </a>
            <a class="nav-item nav-link" id="cgth-catalogs-tab" data-toggle="tab" href="#cgth-catalogs" role="tab" aria-controls="cgth-catalogs" aria-selected="false">
                <i class="ion-ios-document mr-1"></i> Catalogs &amp; Manuals
            </a>
            <a class="nav-item nav-link" id="cgth-cad-tab" data-toggle="tab" href="#cgth-cad" role="tab" aria-controls="cgth-cad" aria-selected="false">
                <i class="ion-ios-cube mr-1"></i> CAD Files
            </a>
            <a class="nav-item nav-link" id="cgth-ordering-tab" data-toggle="tab" href="#cgth-ordering" role="tab" aria-controls="cgth-ordering" aria-selected="false">
                <i class="ion-ios-barcode mr-1"></i> Ordering Code
            </a>
        </div>
    </nav>
    <div class="tab-content p-4 bg-white border border-top-0 rounded-bottom shadow-sm" id="cgth-tabContent">
        <!-- Tab 1: Overview -->
        <div class="tab-pane fade show active" id="cgth-overview" role="tabpanel" aria-labelledby="cgth-overview-tab">
            <h4 class="font-weight-bold text-dark mb-3">CGTH Series: Motor Integrated Actuators</h4>
            <p class="lead text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                {!! __('toyo.cgth.intro') !!}
            </p>

            <div class="row align-items-center my-4">
                <div class="col-md-6 text-center mb-3">
                    <img src="/backend/img/products/product_53/product_image_53/CGTH5@2x.webp" class="img-fluid rounded border shadow-sm" alt="CGTH Series Main" style="max-height: 250px;">
                    <small class="d-block text-muted mt-2">{{ __('toyo.cgth.img_overview') }}</small>
                </div>
                <div class="col-md-6 text-center mb-3">
                    <img src="/backend/img/products/product_53/product_image_53/CGTH3@2x.webp" class="img-fluid rounded border shadow-sm" alt="CGTH3 Actuator" style="max-height: 250px;">
                    <small class="d-block text-muted mt-2">{{ __('toyo.cgth.img_compact') }}</small>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h5 class="font-weight-bold text-primary"><i class="ion-ios-flash mr-2"></i>{{ __('toyo.cgth.feat1_title') }}</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            @foreach(__('toyo.cgth.feat1_items') as $li)
                                <li>{!! $li !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h5 class="font-weight-bold text-success"><i class="ion-ios-cube mr-2"></i>{{ __('toyo.cgth.feat2_title') }}</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            @foreach(__('toyo.cgth.feat2_items') as $li)
                                <li>{!! $li !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3 border-left border-primary bg-light rounded">
                <h6 class="font-weight-bold text-primary mb-1"><i class="ion-ios-briefcase mr-1"></i> {{ __('toyo.common.applications') }}</h6>
                <p class="mb-0 text-muted" style="line-height: 1.7;">
                    {{ __('toyo.cgth.apps') }}
                </p>
            </div>
        </div>

        <!-- Tab 2: Engineering Specifications -->
        <div class="tab-pane fade" id="cgth-specs" role="tabpanel" aria-labelledby="cgth-specs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.specs_title') }}</h4>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-left">Specification</th>
                            <th>CGTH3</th>
                            <th>CGTH4</th>
                            <th>CGTH5</th>
                            <th>CGTH8</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_size') }}</th>
                            <td>30 x 30</td>
                            <td>44 x 52</td>
                            <td>54 x 60</td>
                            <td>82 x 78</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_repeatability') }}</th>
                            <td>&plusmn;0.005 mm (&plusmn;5 &micro;m)</td>
                            <td>&plusmn;0.005 mm (&plusmn;5 &micro;m)</td>
                            <td>&plusmn;0.005 mm (&plusmn;5 &micro;m)</td>
                            <td>&plusmn;0.005 mm (&plusmn;5 &micro;m)</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_max_payload') }}</th>
                            <td>13 kg</td>
                            <td>25 kg</td>
                            <td>30 kg</td>
                            <td>30 kg</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_max_thrust') }}</th>
                            <td>373 N</td>
                            <td>1,094 N</td>
                            <td>1,147 N</td>
                            <td>High Thrust</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.cgth.spec_drive') }}</th>
                            <td>Closed-loop Stepper + Ball Screw</td>
                            <td>Closed-loop Stepper + Ball Screw</td>
                            <td>Closed-loop Stepper + Ball Screw</td>
                            <td>Closed-loop Stepper + Ball Screw</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-analytics mr-2"></i>{{ __('toyo.common.perf_curves') }}</h5>
            <div class="row">
                <div class="col-md-6 mb-3 text-center">
                    <div class="card p-2 border shadow-sm">
                        <img src="/backend/img/products/product_53/product_spec_53/CGTH3Curves.webp" class="img-fluid" alt="CGTH3 Curves">
                        <small class="font-weight-bold text-muted mt-1">CGTH3 Performance Curves</small>
                    </div>
                </div>
                <div class="col-md-6 mb-3 text-center">
                    <div class="card p-2 border shadow-sm">
                        <img src="/backend/img/products/product_53/product_spec_53/CGTH4Curves.webp" class="img-fluid" alt="CGTH4 Curves">
                        <small class="font-weight-bold text-muted mt-1">CGTH4 Performance Curves</small>
                    </div>
                </div>
                <div class="col-md-6 mb-3 text-center">
                    <div class="card p-2 border shadow-sm">
                        <img src="/backend/img/products/product_53/product_spec_53/CGTH5Curves.webp" class="img-fluid" alt="CGTH5 Curves">
                        <small class="font-weight-bold text-muted mt-1">CGTH5 Performance Curves</small>
                    </div>
                </div>
                <div class="col-md-6 mb-3 text-center">
                    <div class="card p-2 border shadow-sm">
                        <img src="/backend/img/products/product_53/product_spec_53/CGTH8Curves.webp" class="img-fluid" alt="CGTH8 Curves">
                        <small class="font-weight-bold text-muted mt-1">CGTH8 Performance Curves</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 3: Catalogs & Manuals -->
        <div class="tab-pane fade" id="cgth-catalogs" role="tabpanel" aria-labelledby="cgth-catalogs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.catalogs_title') }}</h4>
            <div class="card border p-4 bg-light">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <i class="fa fa-file-pdf-o text-danger" style="font-size: 4rem;"></i>
                    </div>
                    <div class="col-md-7">
                        <h5 class="font-weight-bold text-dark mb-1">{{ __('toyo.cgth.catalog_name') }}</h5>
                        <p class="text-muted mb-2">{{ __('toyo.cgth.catalog_desc') }}</p>
                        <span class="badge badge-primary px-2 py-1">{{ __('toyo.common.lang_badge') }}</span>
                        <span class="badge badge-success px-2 py-1">PDF Download</span>
                    </div>
                    <div class="col-md-3 text-md-right text-center mt-3 mt-md-0">
                        <a href="/assets/catalogs/CGTH_Series_TOYO.pdf" target="_blank" class="btn btn-danger btn-block py-2">
                            <i class="fa fa-download mr-1"></i> {{ __('toyo.common.download_pdf') }}
                        </a>
                        <small class="d-block text-muted mt-1">{{ __('toyo.common.local_server_note') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 4: CAD Files -->
        <div class="tab-pane fade" id="cgth-cad" role="tabpanel" aria-labelledby="cgth-cad-tab">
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
                <a href="https://toyo.partcommunity.com/3d-cad-models/cgth-series-built-in-guideway-slider-cylinder-toyo?info=toyo%2Fbuilt_in_guideway_slider_cylinder&cwid=1734" target="_blank" rel="noopener noreferrer" class="btn btn-primary px-4 py-2 font-weight-bold">
                    <i class="ion-ios-open mr-1"></i> {{ __('toyo.common.cad_portal_btn') }}
                </a>
            </div>
        </div>

        <!-- Tab 5: Ordering Code -->
        <div class="tab-pane fade" id="cgth-ordering" role="tabpanel" aria-labelledby="cgth-ordering-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.ordering_title') }}</h4>
            <p class="text-muted">{{ __('toyo.common.ordering_select_model') }}</p>
            <ul class="nav nav-pills mb-3" id="cgth-order-pills" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#order-cgth3">CGTH3</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-cgth4">CGTH4</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-cgth-all">CGTH Series Overview</a></li>
            </ul>
            <div class="tab-content border rounded p-3 bg-light text-center">
                <div class="tab-pane fade show active" id="order-cgth3">
                    <img src="/backend/img/products/product_53/product_spec_53/CGTH3.webp" class="img-fluid border bg-white rounded p-2" alt="CGTH3 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-cgth4">
                    <img src="/backend/img/products/product_53/product_spec_53/CGTH4.webp" class="img-fluid border bg-white rounded p-2" alt="CGTH4 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-cgth-all">
                    <img src="/backend/img/products/product_53/product_spec_53/CGTH.webp" class="img-fluid border bg-white rounded p-2" alt="CGTH Ordering Code">
                </div>
            </div>
        </div>
    </div>
</div>