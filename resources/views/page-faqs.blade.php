@extends('layouts.app')

@section('title', 'FAQs - Tiny Dashboard')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h2 class="h5 page-title">Frequently Asked Questions</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="accordion" id="faqAccordion">
                                <div class="card">
                                    <div class="card-header" id="faq1">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                                data-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                                How do I get started with this dashboard?
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="collapse1" class="collapse show" aria-labelledby="faq1"
                                        data-parent="#faqAccordion">
                                        <div class="card-body">
                                            To get started, simply navigate through the different sections using the sidebar
                                            menu. You can explore various components, forms, tables, and charts to
                                            understand the full functionality of the dashboard.
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header" id="faq2">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                                data-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                                What features are included in this template?
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="collapse2" class="collapse" aria-labelledby="faq2" data-parent="#faqAccordion">
                                        <div class="card-body">
                                            This template includes a comprehensive set of features including responsive
                                            design, multiple dashboard layouts, UI components, forms, tables, charts,
                                            authentication pages, and much more.
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header" id="faq3">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                                data-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                                Is this template mobile responsive?
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="collapse3" class="collapse" aria-labelledby="faq3" data-parent="#faqAccordion">
                                        <div class="card-body">
                                            Yes, this template is fully responsive and works perfectly on all devices
                                            including desktops, tablets, and mobile phones.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection














