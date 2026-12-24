{{-- Partial แท็บข้อมูลทางเทคนิคของ TOYO Robotics ซีรีส์ Rod Type Actuator แบ่งตามรุ่นย่อย Y43, Y43D, Y43L, Y50, Y50D, Y50L, Y62, Y62D, Y62L, Y65, Y65D, Y65L --}}
<div class="toyo-tabs-container mt-4">
    <!-- Top Overview Section -->
    <div class="card mb-4 border-0 shadow-sm bg-light">
        <div class="card-body p-4">
            <h2 class="h4 font-weight-bold text-dark mb-3">{{ __('toyo.rod.overview_title') }}</h2>
            <div class="alert alert-white border bg-white p-3 mb-4" style="font-size: 1.02rem; line-height: 1.8;">
                <p class="mb-0">{{ __('toyo.rod.intro_en_note') }}</p>
            </div>

            <div class="p-3 bg-white rounded border mb-4">
                <h3 class="h6 font-weight-bold text-dark mb-2"><i class="ion-ios-information-circle text-primary mr-1"></i> {{ __('toyo.rod.th_desc_title') }}</h3>
                <p class="mb-0 text-muted" style="line-height: 1.8;">
                    {!! __('toyo.rod.th_desc_body') !!}
                </p>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 shadow-sm p-3 bg-white">
                        <h3 class="h6 font-weight-bold text-primary mb-3">
                            <i class="ion-ios-star mr-2"></i>{{ __('toyo.rod.features_title') }}
                        </h3>
                        <ul class="pl-3 mb-0" style="line-height: 1.85; font-size: 0.94rem;">
                            @foreach(__('toyo.rod.features_list') as $featItem)
                                <li>{!! $featItem !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 shadow-sm p-3 bg-white">
                        <h3 class="h6 font-weight-bold text-success mb-3">
                            <i class="ion-ios-construct mr-2"></i>{{ __('toyo.rod.apps_title') }}
                        </h3>
                        <ul class="pl-3 mb-0" style="line-height: 1.85; font-size: 0.94rem;">
                            @foreach(__('toyo.rod.apps_list') as $appItem)
                                <li>{{ $appItem }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 shadow-sm p-3 bg-white">
                        <h3 class="h6 font-weight-bold text-info mb-3">
                            <i class="ion-ios-business mr-2"></i>{{ __('toyo.rod.industries_title') }}
                        </h3>
                        <ul class="pl-3 mb-0" style="line-height: 1.85; font-size: 0.94rem;">
                            @foreach(__('toyo.rod.industries_list') as $indItem)
                                <li>{{ $indItem }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Crawlable Sub-Series Comparison Table (Y43 / Y50 / Y62 / Y65) -->
            <div class="mt-3 p-3 bg-white rounded border shadow-sm">
                <h3 class="h5 font-weight-bold text-dark mb-2"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.compare_title') }}</h3>
                <p class="small text-muted mb-3">{!! __('toyo.rod.compare_desc') !!}</p>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-2" style="font-size: 0.9rem;">
                        <thead class="thead-light">
                            <tr>
                                <th>{{ __('toyo.rod.compare_th.model') }}</th>
                                <th>{{ __('toyo.rod.compare_th.stroke') }}</th>
                                <th>{{ __('toyo.rod.compare_th.horiz') }}</th>
                                <th>{{ __('toyo.rod.compare_th.vert') }}</th>
                                <th>{{ __('toyo.rod.compare_th.thrust') }}</th>
                                <th>{{ __('toyo.rod.compare_th.speed') }}</th>
                                <th>{{ __('toyo.rod.compare_th.motor') }}</th>
                                <th>{{ __('toyo.rod.compare_th.mount') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(__('toyo.rod.compare_rows') as $cRow)
                                <tr>
                                    <td class="font-weight-bold text-primary">{{ $cRow[0] }}</td>
                                    <td>{{ $cRow[1] }}</td>
                                    <td>{{ $cRow[2] }}</td>
                                    <td>{{ $cRow[3] }}</td>
                                    <td>{{ $cRow[4] }}</td>
                                    <td>{{ $cRow[5] }}</td>
                                    <td>{{ $cRow[6] }}</td>
                                    <td>{{ $cRow[7] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="small text-muted mb-3">{{ __('toyo.rod.compare_note') }}</p>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="/request-quote?product_id=51" class="btn btn-sm font-weight-bold px-3 py-2" style="background-color: #ea580c; color: #fff;" data-drd-track="internal_cta" data-drd-track-channel="rod_quote_btn" data-drd-track-location="toyo_rod_tabs">
                        <i class="ion-ios-document mr-1"></i> {{ __('toyo.rod.cta_quote') }}
                    </a>
                    <a href="/blog/ElectricActuator" class="btn btn-sm btn-outline-primary font-weight-bold px-3 py-2" data-drd-track="internal_cta" data-drd-track-channel="rod_guide_link" data-drd-track-location="toyo_rod_tabs">
                        <i class="ion-ios-book mr-1"></i> {{ __('toyo.rod.cta_guide') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Sub-Product Tabs Navigation -->
    <h4 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-apps mr-2 text-primary"></i>{{ __('toyo.rod.select_sub') }}</h4>
    <nav class="w-100 mb-3">
        <div class="nav nav-pills custom-rod-subpills p-2 bg-light border rounded" id="rod-tab" role="tablist" style="display: flex; flex-wrap: wrap; gap: 6px;">
            <a class="nav-item nav-link active px-3 py-2 font-weight-bold text-center" id="y43-tab" data-toggle="tab" href="#y43" role="tab" aria-controls="y43" aria-selected="true" style="border-radius: 6px; min-width: 100px;">
                Y43
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y43d-tab" data-toggle="tab" href="#y43d" role="tab" aria-controls="y43d" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y43D
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y43l-tab" data-toggle="tab" href="#y43l" role="tab" aria-controls="y43l" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y43L
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y50-tab" data-toggle="tab" href="#y50" role="tab" aria-controls="y50" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y50
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y50d-tab" data-toggle="tab" href="#y50d" role="tab" aria-controls="y50d" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y50D
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y50l-tab" data-toggle="tab" href="#y50l" role="tab" aria-controls="y50l" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y50L
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y62-tab" data-toggle="tab" href="#y62" role="tab" aria-controls="y62" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y62
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y62d-tab" data-toggle="tab" href="#y62d" role="tab" aria-controls="y62d" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y62D
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y62l-tab" data-toggle="tab" href="#y62l" role="tab" aria-controls="y62l" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y62L
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y65-tab" data-toggle="tab" href="#y65" role="tab" aria-controls="y65" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y65
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y65d-tab" data-toggle="tab" href="#y65d" role="tab" aria-controls="y65d" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y65D
            </a>
            <a class="nav-item nav-link  px-3 py-2 font-weight-bold text-center" id="y65l-tab" data-toggle="tab" href="#y65l" role="tab" aria-controls="y65l" aria-selected="false" style="border-radius: 6px; min-width: 100px;">
                Y65L
            </a>
        </div>
    </nav>

    <!-- Sub-Product Tab Panes -->
    <div class="tab-content p-4 bg-white border rounded shadow-sm" id="rod-tabContent">
        <!-- Tab Pane: Y43 series -->
        <div class="tab-pane fade show active" id="y43" role="tabpanel" aria-labelledby="y43-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y43 series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y43</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y43.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y43.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y43 Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y43 series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y43 series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y43') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y43 series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="14">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="3">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>2</td>
<td>6</td>
<td>12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3600</td>
<td>3600</td>
<td>3600</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>120</td>
<td>360</td>
<td>720</td>
</tr>
<tr>
<td class="colbg" rowspan="3">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>40</td>
<td>30</td>
<td>20</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>12</td>
<td>9</td>
<td>7</td>
</tr>
<tr>
<td>Vertical regenerative resistor(Kg)</td>
<td>14</td>
<td>12</td>
<td>11</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>854</td>
<td>284</td>
<td>142</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="3">50-500mm/ 50 mm pitch</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Acceleration(G)</td>
<td>0.12</td>
<td>0.37</td>
<td>0.73</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Ball Screw </td>
<td class="secondleft">Basic Dynamic Load rating Ca(N)</td>
<td>2271</td>
<td>2243</td>
<td>1436</td>
</tr>
<tr>
<td class="secondleft">Basic Static Load rating Coa(N)</td>
<td>4837</td>
<td>3959</td>
<td>2441</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Fixed Bearing</td>
<td class="secondleft">Basic Dynamic Load rating(N)</td>
<td colspan="3">5361</td>
</tr>
<tr>
<td class="secondleft">Static Load Rating Cr(N)</td>
<td colspan="3">2880</td>
</tr>
<tr>
<th rowspan="3">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="3">100</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="3">C7⌀10</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="3">CS-6T</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y43 series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y43.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y43.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y43 Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y43 series</small>
            </div>
        </div>
        <!-- Tab Pane: Y43D series -->
        <div class="tab-pane fade " id="y43d" role="tabpanel" aria-labelledby="y43d-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y43D series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y43D</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y43D.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y43D.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y43D Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y43D series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y43D series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y43D') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y43D series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="14">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="3">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>2</td>
<td>6</td>
<td>12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3600</td>
<td>3600</td>
<td>3600</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Speed(mm/s)</td>
<td>120</td>
<td>360</td>
<td>720</td>
</tr>
<tr>
<td class="colbg" rowspan="3">Maximum Payload </td>
<td>Horizontal(KG)</td>
<td>40</td>
<td>30</td>
<td>20</td>
</tr>
<tr>
<td>Vertical(KG)</td>
<td>12</td>
<td>9</td>
<td>7</td>
</tr>
<tr>
<td>Vertical regenerative resistor(KG)</td>
<td>14</td>
<td>12</td>
<td>11</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>854</td>
<td>284</td>
<td>142</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="3">50-500mm/ 50 mm pitch</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Acceleration(G)</td>
<td>0.12</td>
<td>0.37</td>
<td>0.73</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Ball Screw </td>
<td class="secondleft">Basic Dynamic Load rating Ca(N)</td>
<td>2271</td>
<td>2243</td>
<td>1436</td>
</tr>
<tr>
<td class="secondleft">Basic Static Load rating Coa(N)</td>
<td>4837</td>
<td>3959</td>
<td>2441</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Fixed Bearing</td>
<td class="secondleft">Basic Dynamic Load rating(N)</td>
<td colspan="3">5361</td>
</tr>
<tr>
<td class="secondleft">Static Load Rating Cr(N)</td>
<td colspan="3">2880</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="3">100</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="3">C7⌀10</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling(mm)</td>
<td colspan="3">7X8</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="3">CS-6T</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y43D series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y43D.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y43D.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y43D Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y43D series</small>
            </div>
        </div>
        <!-- Tab Pane: Y43L series -->
        <div class="tab-pane fade " id="y43l" role="tabpanel" aria-labelledby="y43l-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y43L series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y43L</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y43L.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y43L.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y43L Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y43L series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y43L series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y43L') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y43L series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="14">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="3">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>2</td>
<td>6</td>
<td>12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3600</td>
<td>3600</td>
<td>3600</td>
<tr>
<td class="colbg" colspan="2">Maximum LinearSpeed(mm/s)</td>
<td>120</td>
<td>360</td>
<td>720</td>
</tr>
<tr>
<td class="colbg" rowspan="3">Maximum Payload</td>
<td>Horizontal(Kg)</td>
<td>40</td>
<td>30</td>
<td>20</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>12</td>
<td>9</td>
<td>7</td>
</tr>
<tr>
<td>Vertical regenerative resistor(Kg)</td>
<td>14</td>
<td>12</td>
<td>11</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>854</td>
<td>284</td>
<td>142</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="3">50-500mm/ 50 mm pitch</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Acceleration(G)</td>
<td>0.12</td>
<td>0.37</td>
<td>0.73</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Ball Screw </td>
<td class="secondleft">Basic Dynamic Load rating Ca(N)</td>
<td>2271</td>
<td>2243</td>
<td>1436</td>
</tr>
<tr>
<td class="secondleft">Basic Static Load rating Coa(N)</td>
<td>4837</td>
<td>3959</td>
<td>2441</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Fixed Bearing</td>
<td class="secondleft">Basic Dynamic Load rating(N)</td>
<td colspan="3">5361</td>
</tr>
<tr>
<td class="secondleft">Static Load Rating Cr(N)</td>
<td colspan="3">2880</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="3">100</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="3">C7⌀10</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling(mm)</td>
<td colspan="3">7X8</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="3">CS-6T</td>
</tr>
</tr></table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y43L series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y43L.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y43L.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y43L Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y43L series</small>
            </div>
        </div>
        <!-- Tab Pane: Y50 series -->
        <div class="tab-pane fade " id="y50" role="tabpanel" aria-labelledby="y50-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y50 series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y50</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y50.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y50.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y50 Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y50 series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y50 series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y50') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y50 series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="8">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="2">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>5</td>
<td>10</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3000</td>
<td>3000</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>250</td>
<td>500</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>30</td>
<td>15</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>12</td>
<td>5</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>341</td>
<td>170</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="2">50-300mm/ 50 mm pitch</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="2">100</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="2">C7⌀12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling(mm)</td>
<td colspan="2">7X8</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="2">CS-6T(2M Cable)</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y50 series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y50.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y50.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y50 Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y50 series</small>
            </div>
        </div>
        <!-- Tab Pane: Y50D series -->
        <div class="tab-pane fade " id="y50d" role="tabpanel" aria-labelledby="y50d-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y50D series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y50D</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y50D.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y50D.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y50D Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y50D series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y50D series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y50D') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y50D series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="8">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="2">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>5</td>
<td>10</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3000</td>
<td>3000</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>250</td>
<td>500</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>30</td>
<td>15</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>12</td>
<td>5</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>341</td>
<td>170</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="2">50-300mm/ 50 mm pitch</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="2">100</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="2">C7⌀12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling(mm)</td>
<td colspan="2">7X8</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="2">CS-6T(2M Cable)</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y50D series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y50D.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y50D.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y50D Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y50D series</small>
            </div>
        </div>
        <!-- Tab Pane: Y50L series -->
        <div class="tab-pane fade " id="y50l" role="tabpanel" aria-labelledby="y50l-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y50L series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y50L</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y50L.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y50L.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y50L Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y50L series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y50L series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y50L') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y50L series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="8">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="2">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>5</td>
<td>10</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3000</td>
<td>3000</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>250</td>
<td>500</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>30</td>
<td>15</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>12</td>
<td>5</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>341</td>
<td>170</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="2">50-300mm/ 50 mm pitch</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="2">100</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="2">C7⌀12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling(mm)</td>
<td colspan="2">7X8</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="2">CS-6T(2M Cable)</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y50L series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y50L.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y50L.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y50L Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y50L series</small>
            </div>
        </div>
        <!-- Tab Pane: Y62 series -->
        <div class="tab-pane fade " id="y62" role="tabpanel" aria-labelledby="y62-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y62 series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y62</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y62.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y62.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y62 Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y62 series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y62 series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y62') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y62 series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="14">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="2">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>6</td>
<td>12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3600</td>
<td>3600</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>360</td>
<td>720</td>
</tr>
<tr>
<td class="colbg" rowspan="3">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>100</td>
<td>80</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>33</td>
<td>20</td>
</tr>
<tr>
<td>Vertical regenerative resistor(Kg)</td>
<td>45</td>
<td>30</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>1156</td>
<td>578</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="2">50-700mm/ 50 mm pitch</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Acceleration(G)</td>
<td>0.37</td>
<td>0.73</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Ball Screw </td>
<td class="secondleft">Basic Dynamic Load rating Ca(N)</td>
<td>7733</td>
<td>5856</td>
</tr>
<tr>
<td class="secondleft">Basic Static Load rating Coa(N)</td>
<td>14200</td>
<td>10402</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Fixed Bearing</td>
<td class="secondleft">Basic Dynamic Load rating(N)</td>
<td colspan="2">8447</td>
</tr>
<tr>
<td class="secondleft">Static Load Rating Cr(N)</td>
<td colspan="2">5060</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="2">400</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="2">C7⌀14</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling</td>
<td colspan="2">10x14</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="2">CS-6T(2M Cable)</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y62 series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y62.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y62.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y62 Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y62 series</small>
            </div>
        </div>
        <!-- Tab Pane: Y62D series -->
        <div class="tab-pane fade " id="y62d" role="tabpanel" aria-labelledby="y62d-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y62D series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y62D</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y62D.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y62D.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y62D Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y62D series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y62D series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y62D') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y62D series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="14">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="2">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>6</td>
<td>12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3600</td>
<td>3600</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>360</td>
<td>720</td>
</tr>
<tr>
<td class="colbg" rowspan="3">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>100</td>
<td>80</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>33</td>
<td>20</td>
</tr>
<tr>
<td>Vertical regenerative resistor(Kg)</td>
<td>45</td>
<td>30</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>1156</td>
<td>578</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="2">50-700mm/ 50 mm pitch</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Acceleration(G)</td>
<td>0.37</td>
<td>0.73</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Ball Screw </td>
<td class="secondleft">Basic Dynamic Load rating Ca(N)</td>
<td>7733</td>
<td>5856</td>
</tr>
<tr>
<td class="secondleft">Basic Static Load rating Coa(N)</td>
<td>14200</td>
<td>10402</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Fixed Bearing</td>
<td class="secondleft">Basic Dynamic Load rating(N)</td>
<td colspan="2">8447</td>
</tr>
<tr>
<td class="secondleft">Static Load Rating Cr(N)</td>
<td colspan="2">5060</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="2">400</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="2">C7⌀14</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling</td>
<td colspan="2">10x14</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="2">CS-6T</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y62D series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y62D.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y62D.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y62D Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y62D series</small>
            </div>
        </div>
        <!-- Tab Pane: Y62L series -->
        <div class="tab-pane fade " id="y62l" role="tabpanel" aria-labelledby="y62l-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y62L series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y62L</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y62L.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y62L.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y62L Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y62L series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y62L series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y62L') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y62L series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="14">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="2">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>6</td>
<td>12</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3600</td>
<td>3600</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>360</td>
<td>720</td>
</tr>
<tr>
<td class="colbg" rowspan="3">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>100</td>
<td>80</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>33</td>
<td>20</td>
</tr>
<tr>
<td>Vertical regenerative resistor(Kg)</td>
<td>45</td>
<td>30</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>1156</td>
<td>578</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="2">50-500mm/ 50 mm pitch</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Acceleration(G)</td>
<td>0.37</td>
<td>0.73</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Ball Screw </td>
<td class="secondleft">Basic Dynamic Load rating Ca(N)</td>
<td>7733</td>
<td>5856</td>
</tr>
<tr>
<td class="secondleft">Basic Static Load rating Coa(N)</td>
<td>14200</td>
<td>10402</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Fixed Bearing</td>
<td class="secondleft">Basic Dynamic Load rating(N)</td>
<td colspan="2">8447</td>
</tr>
<tr>
<td class="secondleft">Static Load Rating Cr(N)</td>
<td colspan="2">5060</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="2">400</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="2">C7⌀14</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling</td>
<td colspan="2">10x14</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="2">CS-6T</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y62L series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y62L.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y62L.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y62L Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y62L series</small>
            </div>
        </div>
        <!-- Tab Pane: Y65 series -->
        <div class="tab-pane fade " id="y65" role="tabpanel" aria-labelledby="y65-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y65 series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y65</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y65.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y65.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y65 Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y65 series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y65 series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y65') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y65 series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="8">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="4">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>5</td>
<td>10</td>
<td>16</td>
<td>20</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3000</td>
<td>3000</td>
<td>3000</td>
<td>3000</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>250</td>
<td>500</td>
<td>800</td>
<td>1000</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>110</td>
<td>88</td>
<td>48</td>
<td>40</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>33</td>
<td>22</td>
<td>10</td>
<td>8</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>1388</td>
<td>694</td>
<td>433</td>
<td>347</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="4">50-500mm/ 50 mm pitch</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="4">400</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="4">C7⌀16</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling(mm)</td>
<td colspan="4">10X14</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="4">CS-6T(2M Cable)</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y65 series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y65.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y65.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y65 Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y65 series</small>
            </div>
        </div>
        <!-- Tab Pane: Y65D series -->
        <div class="tab-pane fade " id="y65d" role="tabpanel" aria-labelledby="y65d-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y65D series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y65D</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y65D.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y65D.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y65D Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y65D series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y65D series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y65D') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y65D series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="8">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="4">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>5</td>
<td>10</td>
<td>16</td>
<td>20</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3000</td>
<td>3000</td>
<td>3000</td>
<td>3000</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>250</td>
<td>500</td>
<td>800</td>
<td>1000</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>110</td>
<td>88</td>
<td>48</td>
<td>40</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>33</td>
<td>22</td>
<td>10</td>
<td>8</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>1388</td>
<td>694</td>
<td>433</td>
<td>347</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="4">50-500mm/ 50 mm pitch</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="4">400</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="4">C7⌀16</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling(mm)</td>
<td colspan="4">10X14</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="4">CS-6T(2M Cable)</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y65D series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y65D.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y65D.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y65D Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y65D series</small>
            </div>
        </div>
        <!-- Tab Pane: Y65L series -->
        <div class="tab-pane fade " id="y65l" role="tabpanel" aria-labelledby="y65l-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-weight-bold text-primary mb-0">Y65L series</h4>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.95rem;">Model: Y65L</span>
            </div>
            
            <div class="row my-4">
                <div class="col-md-5 text-center mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center align-items-center bg-white">
                        <picture><source srcset="/backend/img/products/product_51/product_image_51/Y65L.webp" type="image/webp"><img src="/backend/img/products/product_51/product_image_51/Y65L.png" class="img-fluid" style="max-height: 220px;" loading="lazy" decoding="async" alt="TOYO Rod Type Actuator (Electric Piston) Y65L Series"></picture>
                        <h6 class="font-weight-bold mt-2 text-dark">{{ __('toyo.rod.model_img_prefix') }}Y65L series</h6>
                    </div>
                </div>
                <div class="col-md-7 mb-3">
                    <div class="card p-3 border shadow-sm h-100 justify-content-center bg-light">
                        <h5 class="font-weight-bold text-dark mb-3"><i class="ion-ios-checkmark-circle text-success mr-2"></i>{{ __('toyo.rod.feat_prefix') }}Y65L series</h5>
                        <p class="text-muted mb-3" style="line-height: 1.8;">{{ __('toyo.rod.series_desc.Y65L') }}</p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>{!! __('toyo.rod.shared_structure') !!}</li>
                            <li>{!! __('toyo.rod.shared_repeatability') !!}</li>
                            <li>{!! __('toyo.rod.shared_usage') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-list-box text-primary mr-2"></i>{{ __('toyo.rod.spec_prefix') }}Y65L series</h5>
            <div class="table-responsive mb-4 shadow-sm border rounded bg-white p-2">
                <table class="table table-bordered toyo-rod-table" style="width: 100%; margin-bottom: 0; background-color: #ffffff; border-collapse: collapse;">
<tr>
<th rowspan="8">Specification</th>
<td class="colbg" colspan="2">Repeatability (mm)</td>
<td colspan="4">±0.01</td>
</tr>
<tr>
<td class="colbg" colspan="2">Lead(mm)</td>
<td>5</td>
<td>10</td>
<td>16</td>
<td>20</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Rotating Speed(rpm)</td>
<td>3000</td>
<td>3000</td>
<td>3000</td>
<td>3000</td>
</tr>
<tr>
<td class="colbg" colspan="2">Maximum Linear Speed(mm/s)</td>
<td>250</td>
<td>500</td>
<td>800</td>
<td>1000</td>
</tr>
<tr>
<td class="colbg" rowspan="2">Maximum Payload </td>
<td>Horizontal(Kg)</td>
<td>110</td>
<td>88</td>
<td>48</td>
<td>40</td>
</tr>
<tr>
<td>Vertical(Kg)</td>
<td>33</td>
<td>22</td>
<td>10</td>
<td>8</td>
</tr>
<tr>
<td class="colbg" colspan="2">Rated Thrust (N)</td>
<td>1388</td>
<td>694</td>
<td>433</td>
<td>347</td>
</tr>
<tr>
<td class="colbg" colspan="2">Stroke Pitch(mm)</td>
<td colspan="4">50-500mm/ 50 mm pitch</td>
</tr>
<tr>
<th rowspan="4">Parts</th>
<td class="colbg" colspan="2">AC Servo Motor Output(w)</td>
<td colspan="4">400</td>
</tr>
<tr>
<td class="colbg" colspan="2">Ball Screw</td>
<td colspan="4">C7⌀16</td>
</tr>
<tr>
<td class="colbg" colspan="2">Coupling(mm)</td>
<td colspan="4">10X14</td>
</tr>
<tr>
<td class="colbg">Home Sensor</td>
<td>Outside</td>
<td colspan="4">CS-6T(2M Cable)</td>
</tr>
</table>
            </div>

            <h5 class="font-weight-bold text-dark mt-4 mb-3"><i class="ion-ios-construct text-primary mr-2"></i>{{ __('toyo.rod.diagram_prefix') }}Y65L series</h5>
            <div class="card border p-3 bg-white text-center shadow-sm">
                <picture><source srcset="/backend/img/products/product_51/product_spec_51/Y65L.webp" type="image/webp"><img src="/backend/img/products/product_51/product_spec_51/Y65L.jpg" class="img-fluid rounded mx-auto" style="max-width: 100%; max-height: 450px;" loading="lazy" decoding="async" alt="Parts Diagram TOYO Rod Type Actuator (Electric Piston) Y65L Series"></picture>
                <small class="text-muted mt-2 d-block">{{ __('toyo.rod.diagram_caption') }}Y65L series</small>
            </div>
        </div>
    </div>
</div>

<style>
/* Exact styling matching reference site and user screenshot */
.toyo-rod-table {
    width: 100% !important;
    margin-bottom: 0 !important;
    background-color: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    border-collapse: collapse !important;
}

.toyo-rod-table th {
    vertical-align: middle !important;
    text-align: center !important;
    font-weight: 700 !important;
    font-size: 18px !important;
    color: #1a1a1a !important;
    background-color: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    padding: 12px 18px !important;
    width: 140px !important;
}

.toyo-rod-table td {
    vertical-align: middle !important;
    text-align: center !important;
    font-size: 15px !important;
    color: #212529 !important;
    background-color: #ffffff !important;
    border: 1px solid #dee2e6 !important;
    padding: 10px 14px !important;
}

.toyo-rod-table td.colbg {
    font-size: 15px !important;
    font-weight: 500 !important;
    color: #c8020a !important; /* TOYO Brand Red matching screenshot */
    text-align: left !important;
    padding-left: 18px !important;
    white-space: nowrap;
}

.toyo-rod-table td.secondleft {
    text-align: left !important;
    padding-left: 14px !important;
    font-size: 14px !important;
    color: #333333 !important;
}

/* Custom styling for sub-product pills */
.custom-rod-subpills .nav-link {
    background-color: #ffffff;
    color: #495057;
    border: 1px solid #ced4da;
    transition: all 0.2s ease-in-out;
}

.custom-rod-subpills .nav-link:hover {
    background-color: #e9ecef;
    color: #007bff;
}

.custom-rod-subpills .nav-link.active {
    background: #c8020a !important;
    color: #ffffff !important;
    border-color: #c8020a !important;
    box-shadow: 0 2px 4px rgba(200, 2, 10, 0.25);
}
</style>
