{{-- Partial แท็บข้อมูลทางเทคนิคและภาพรวมของ TOYO Robotics ซีรีส์ ETH (Overview / Engineering Specifications / ฯลฯ) --}}
<div class="toyo-tabs-container mt-4">
    <nav class="w-100">
        <div class="nav nav-tabs custom-toyo-nav" id="eth-tab" role="tablist">
            <a class="nav-item nav-link active" id="eth-overview-tab" data-toggle="tab" href="#eth-overview" role="tab" aria-controls="eth-overview" aria-selected="true">
                <i class="ion-ios-information-circle-outline mr-1"></i> ETH Series Overview
            </a>
            <a class="nav-item nav-link" id="eth-specs-tab" data-toggle="tab" href="#eth-specs" role="tab" aria-controls="eth-specs" aria-selected="false">
                <i class="ion-ios-settings mr-1"></i> Engineering Specifications
            </a>
            <a class="nav-item nav-link" id="eth-catalogs-tab" data-toggle="tab" href="#eth-catalogs" role="tab" aria-controls="eth-catalogs" aria-selected="false">
                <i class="ion-ios-document mr-1"></i> Catalogs &amp; Manuals
            </a>
            <a class="nav-item nav-link" id="eth-cad-tab" data-toggle="tab" href="#eth-cad" role="tab" aria-controls="eth-cad" aria-selected="false">
                <i class="ion-ios-cube mr-1"></i> CAD Files
            </a>
            <a class="nav-item nav-link" id="eth-ordering-tab" data-toggle="tab" href="#eth-ordering" role="tab" aria-controls="eth-ordering" aria-selected="false">
                <i class="ion-ios-barcode mr-1"></i> Ordering Code
            </a>
        </div>
    </nav>
    <div class="tab-content p-4 bg-white border border-top-0 rounded-bottom shadow-sm" id="eth-tabContent">
        <!-- Tab 1: Overview -->
        <div class="tab-pane fade show active" id="eth-overview" role="tabpanel" aria-labelledby="eth-overview-tab">
            <h4 class="font-weight-bold text-dark mb-3">ETH Series: Standard Ball Screw Actuators</h4>
            <p class="lead text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                {!! __('toyo.eth.intro') !!}
            </p>

            <div class="row align-items-center my-4">
                <div class="col-md-6 text-center mb-3">
                    <img src="/backend/img/products/product_50/product_image_50/ETH.webp" class="img-fluid rounded border shadow-sm" alt="ETH Series Main" style="max-height: 250px;">
                    <small class="d-block text-muted mt-2">{{ __('toyo.eth.img_overview') }}</small>
                </div>
                <div class="col-md-6 text-center mb-3">
                    <img src="/backend/img/products/product_50/product_image_50/ETH13@2x.webp" class="img-fluid rounded border shadow-sm" alt="ETH13 Actuator" style="max-height: 250px;">
                    <small class="d-block text-muted mt-2">{{ __('toyo.eth.img_popular') }}</small>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h5 class="font-weight-bold text-primary"><i class="ion-ios-checkmark-circle mr-2"></i>{{ __('toyo.eth.feat1_title') }}</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            @foreach(__('toyo.eth.feat1_items') as $li)
                                <li>{!! $li !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h5 class="font-weight-bold text-success"><i class="ion-ios-apps mr-2"></i>{{ __('toyo.eth.feat2_title') }}</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            @foreach(__('toyo.eth.feat2_items') as $li)
                                <li>{!! $li !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3 border-left border-primary bg-light rounded">
                <h6 class="font-weight-bold text-primary mb-1"><i class="ion-ios-briefcase mr-1"></i> {{ __('toyo.common.applications') }}</h6>
                <p class="mb-0 text-muted" style="line-height: 1.7;">
                    {{ __('toyo.eth.apps') }}
                </p>
            </div>
        </div>

        <!-- Tab 2: Engineering Specifications -->
        <div class="tab-pane fade" id="eth-specs" role="tabpanel" aria-labelledby="eth-specs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.specs_title') }}</h4>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-left">Specification</th>
                            <th>ETH13</th>
                            <th>ETH14</th>
                            <th>ETH17 / 17M</th>
                            <th>ETH22 / 22M</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_size') }}</th>
                            <td>135 x 78</td>
                            <td>135 x 78</td>
                            <td>170 x 97</td>
                            <td>220 x 122</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_repeatability') }}</th>
                            <td>&plusmn;0.01 mm (&plusmn;10 &micro;m)</td>
                            <td>&plusmn;0.01 mm (&plusmn;10 &micro;m)</td>
                            <td>&plusmn;0.01 mm (&plusmn;10 &micro;m)</td>
                            <td>&plusmn;0.01 mm (&plusmn;10 &micro;m)</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.eth.spec_lead') }}</th>
                            <td>5 / 10 / 20</td>
                            <td>5 / 10 / 20</td>
                            <td>5 / 10 / 20 / 25</td>
                            <td>5 / 10 / 20 / 32</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_max_speed') }}</th>
                            <td>250 - 1,000</td>
                            <td>250 - 1,000</td>
                            <td>250 - 1,250</td>
                            <td>250 - 1,600</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_horiz_payload') }}</th>
                            <td>74</td>
                            <td>120</td>
                            <td>187.5</td>
                            <td>258.5</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_max_thrust') }}</th>
                            <td>520 - 825</td>
                            <td>520 - 825</td>
                            <td>578 - 917</td>
                            <td>1,253 - 1,799</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_stroke_range') }}</th>
                            <td>50 - 1,050</td>
                            <td>50 - 1,050</td>
                            <td>50 - 1,250</td>
                            <td>50 - 1,250</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.common.spec_motor_output') }}</th>
                            <td>100W / 200W</td>
                            <td>200W / 400W</td>
                            <td>400W / 750W</td>
                            <td>750W / 1000W</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 3: Catalogs & Manuals -->
        <div class="tab-pane fade" id="eth-catalogs" role="tabpanel" aria-labelledby="eth-catalogs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.catalogs_title') }}</h4>
            <div class="card border p-4 bg-light">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <i class="fa fa-file-pdf-o text-danger" style="font-size: 4rem;"></i>
                    </div>
                    <div class="col-md-7">
                        <h5 class="font-weight-bold text-dark mb-1">{{ __('toyo.eth.catalog_name') }}</h5>
                        <p class="text-muted mb-2">{{ __('toyo.eth.catalog_desc') }}</p>
                        <span class="badge badge-primary px-2 py-1">{{ __('toyo.common.lang_badge') }}</span>
                        <span class="badge badge-success px-2 py-1">PDF Download</span>
                    </div>
                    <div class="col-md-3 text-md-right text-center mt-3 mt-md-0">
                        <a href="/assets/catalogs/ETH_Series_TOYO.pdf" target="_blank" class="btn btn-danger btn-block py-2">
                            <i class="fa fa-download mr-1"></i> {{ __('toyo.common.download_pdf') }}
                        </a>
                        <small class="d-block text-muted mt-1">{{ __('toyo.common.local_server_note') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 4: CAD Files -->
        <div class="tab-pane fade" id="eth-cad" role="tabpanel" aria-labelledby="eth-cad-tab">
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
                <a href="https://toyo.partcommunity.com/3d-cad-models/eth-series-standard-slider-cylinder-toyo?info=toyo%2Fslider_cylinder&cwid=7874" target="_blank" rel="noopener noreferrer" class="btn btn-primary px-4 py-2 font-weight-bold">
                    <i class="ion-ios-open mr-1"></i> {{ __('toyo.common.cad_portal_btn') }}
                </a>
            </div>
        </div>

        <!-- Tab 5: Ordering Code -->
        <div class="tab-pane fade" id="eth-ordering" role="tabpanel" aria-labelledby="eth-ordering-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.ordering_title') }}</h4>
            <p class="text-muted">{{ __('toyo.common.ordering_select_model') }}</p>
            <ul class="nav nav-pills mb-3" id="eth-order-pills" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#order-eth13">ETH13</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-eth14">ETH14</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-eth17">ETH17</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#order-eth22">ETH22</a></li>
            </ul>
            <div class="tab-content border rounded p-3 bg-light text-center">
                <div class="tab-pane fade show active" id="order-eth13">
                    <img src="/backend/img/products/product_50/product_spec_50/ETH13.webp" class="img-fluid border bg-white rounded p-2" alt="ETH13 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-eth14">
                    <img src="/backend/img/products/product_50/product_spec_50/ETH14.webp" class="img-fluid border bg-white rounded p-2" alt="ETH14 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-eth17">
                    <img src="/backend/img/products/product_50/product_spec_50/ETH17.webp" class="img-fluid border bg-white rounded p-2" alt="ETH17 Ordering Code">
                </div>
                <div class="tab-pane fade" id="order-eth22">
                    <img src="/backend/img/products/product_50/product_spec_50/ETH22.webp" class="img-fluid border bg-white rounded p-2" alt="ETH22 Ordering Code">
                </div>
            </div>
        </div>
    </div>
</div>