{{-- Partial แท็บข้อมูลทางเทคนิคและภาพรวมของ TOYO Robotics ซีรีส์ CHG2 (Overview / Engineering Specifications / ฯลฯ) --}}
<div class="toyo-tabs-container mt-4">
    <nav class="w-100">
        <div class="nav nav-tabs custom-toyo-nav" id="chg2-tab" role="tablist">
            <a class="nav-item nav-link active" id="chg2-overview-tab" data-toggle="tab" href="#chg2-overview" role="tab" aria-controls="chg2-overview" aria-selected="true">
                <i class="ion-ios-information-circle-outline mr-1"></i> CHG2 Series Overview
            </a>
            <a class="nav-item nav-link" id="chg2-specs-tab" data-toggle="tab" href="#chg2-specs" role="tab" aria-controls="chg2-specs" aria-selected="false">
                <i class="ion-ios-settings mr-1"></i> Engineering Specifications
            </a>
            <a class="nav-item nav-link" id="chg2-catalogs-tab" data-toggle="tab" href="#chg2-catalogs" role="tab" aria-controls="chg2-catalogs" aria-selected="false">
                <i class="ion-ios-document mr-1"></i> Catalogs &amp; Manuals
            </a>
            <a class="nav-item nav-link" id="chg2-cad-tab" data-toggle="tab" href="#chg2-cad" role="tab" aria-controls="chg2-cad" aria-selected="false">
                <i class="ion-ios-cube mr-1"></i> CAD Files
            </a>
            <a class="nav-item nav-link" id="chg2-ordering-tab" data-toggle="tab" href="#chg2-ordering" role="tab" aria-controls="chg2-ordering" aria-selected="false">
                <i class="ion-ios-barcode mr-1"></i> Ordering Code
            </a>
        </div>
    </nav>
    <div class="tab-content p-4 bg-white border border-top-0 rounded-bottom shadow-sm" id="chg2-tabContent">
        <!-- Tab 1: Overview -->
        <div class="tab-pane fade show active" id="chg2-overview" role="tabpanel" aria-labelledby="chg2-overview-tab">
            <div class="alert alert-info py-2 px-3 mb-3" style="font-size: 0.95rem;">
                <i class="ion-ios-information-circle mr-1"></i> {!! __('toyo.chg2.notice') !!}
            </div>

            <h4 class="font-weight-bold text-dark mb-3">CHG2 Series: High-Speed Electric Grippers</h4>
            <p class="lead text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                {!! __('toyo.chg2.intro') !!}
            </p>

            <div class="row align-items-center my-4">
                <div class="col-md-6 text-center mb-3">
                    <img src="/backend/img/products/product_54/product_image_54/CHG2@2x.webp" class="img-fluid rounded border shadow-sm" alt="CHG2 High Speed Angular Gripper" style="max-height: 250px;">
                    <small class="d-block text-muted mt-2">{{ __('toyo.chg2.img_caption') }}</small>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-light bg-light p-3">
                        <h5 class="font-weight-bold text-primary"><i class="ion-ios-hand mr-2"></i>{{ __('toyo.chg2.feat_title') }}</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            @foreach(__('toyo.chg2.feat_items') as $li)
                                <li>{!! $li !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3 border-left border-primary bg-light rounded">
                <h6 class="font-weight-bold text-primary mb-1"><i class="ion-ios-briefcase mr-1"></i> {{ __('toyo.common.applications') }}</h6>
                <p class="mb-0 text-muted" style="line-height: 1.7;">
                    {{ __('toyo.chg2.apps') }}
                </p>
            </div>
        </div>

        <!-- Tab 2: Engineering Specifications -->
        <div class="tab-pane fade" id="chg2-specs" role="tabpanel" aria-labelledby="chg2-specs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.chg2.specs_title') }}</h4>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-left" style="width: 50%;">{{ __('toyo.chg2.spec_param') }}</th>
                            <th style="width: 50%;">CHG2</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.chg2.spec_repeatability') }}</th>
                            <td>&plusmn;0.05 mm</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.chg2.spec_stroke') }}</th>
                            <td>30 mm</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.chg2.spec_force') }}</th>
                            <td>4.5 - 15 N</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.chg2.spec_force_adj') }}</th>
                            <td>30% - 100%</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.chg2.spec_speed') }}</th>
                            <td>150 mm/s</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.chg2.spec_freq') }}</th>
                            <td>{{ __('toyo.chg2.spec_freq_val') }}</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.chg2.spec_temp') }}</th>
                            <td>0 - 40 &deg;C</td>
                        </tr>
                        <tr>
                            <th class="text-left bg-light">{{ __('toyo.chg2.spec_weight') }}</th>
                            <td>0.35 kg</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="alert alert-secondary py-2 px-3" style="font-size: 0.9rem;">
                <small>{!! __('toyo.chg2.spec_note') !!}</small>
            </div>
        </div>

        <!-- Tab 3: Catalogs & Manuals -->
        <div class="tab-pane fade" id="chg2-catalogs" role="tabpanel" aria-labelledby="chg2-catalogs-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.catalogs_title') }}</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card border p-4 bg-light h-100">
                        <div class="text-center mb-3">
                            <i class="fa fa-file-pdf-o text-danger" style="font-size: 3.5rem;"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark mb-1 text-center">CHG2 Series Technical Catalog</h5>
                        <p class="text-muted mb-3 text-center" style="font-size: 0.9rem;">{{ __('toyo.chg2.cat_desc') }}</p>
                        <a href="/assets/catalogs/CHY2CHG2_Series_TOYO.pdf" target="_blank" class="btn btn-danger btn-block mt-auto py-2">
                            <i class="fa fa-download mr-1"></i> {{ __('toyo.common.download_catalog_pdf') }}
                        </a>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border p-4 bg-light h-100">
                        <div class="text-center mb-3">
                            <i class="fa fa-file-text-o text-primary" style="font-size: 3.5rem;"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark mb-1 text-center">{{ __('toyo.chg2.man_title') }}</h5>
                        <p class="text-muted mb-3 text-center" style="font-size: 0.9rem;">{{ __('toyo.chg2.man_desc') }}</p>
                        <a href="/assets/manuals/TOYO_CHY2_Manual.pdf" target="_blank" class="btn btn-primary btn-block mt-auto py-2">
                            <i class="fa fa-download mr-1"></i> {{ __('toyo.common.download_manual_pdf') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 4: CAD Files -->
        <div class="tab-pane fade" id="chg2-cad" role="tabpanel" aria-labelledby="chg2-cad-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.common.cad_title') }}</h4>
            <p class="text-muted" style="line-height: 1.8;">
                {{ __('toyo.chg2.cad_desc') }}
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
                <a href="https://www.toyorobot.com/Download/CAD#CH" target="_blank" rel="noopener noreferrer" class="btn btn-primary px-4 py-2 font-weight-bold">
                    <i class="ion-ios-open mr-1"></i> {{ __('toyo.common.cad_portal_btn') }}
                </a>
            </div>
        </div>

        <!-- Tab 5: Ordering Code -->
        <div class="tab-pane fade" id="chg2-ordering" role="tabpanel" aria-labelledby="chg2-ordering-tab">
            <h4 class="font-weight-bold text-dark mb-3">{{ __('toyo.chg2.order_title') }}</h4>
            <div class="p-3 bg-light border rounded">
                <div class="text-center mb-3">
                    <h5 class="font-weight-bold text-dark">{{ __('toyo.chg2.order_sub') }}</h5>
                    <span class="badge badge-primary px-3 py-2" style="font-size: 1.1rem; font-family: monospace;">CHG2 - 30 - M - P</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm bg-white mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>{{ __('toyo.chg2.th_code') }}</th>
                                <th>{{ __('toyo.chg2.th_desc') }}</th>
                                <th>{{ __('toyo.chg2.th_opt') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>CHG2</strong></td>
                                <td>{{ __('toyo.chg2.row_series') }}</td>
                                <td>CHG2 (Angular Type)</td>
                            </tr>
                            <tr>
                                <td><strong>30</strong></td>
                                <td>{{ __('toyo.chg2.row_stroke') }}</td>
                                <td>30 mm</td>
                            </tr>
                            <tr>
                                <td><strong>M</strong></td>
                                <td>{{ __('toyo.chg2.row_motor') }}</td>
                                <td>Standard Integrated Controller</td>
                            </tr>
                            <tr>
                                <td><strong>P</strong></td>
                                <td>{{ __('toyo.chg2.row_cable') }}</td>
                                <td>{{ __('toyo.chg2.row_cable_opt') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>