{{-- <head> compartilhado + bootstrap de window.QU para todos os layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' · ' : '' }}Conforme — Qualidade & ISO</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Dados canônicos compartilhados com os stores do Alpine
    // (espelha quality/react src/data + src/stores).
    window.QU = {
        processes: @json(\App\Support\QuData::processes()),
        people: @json(\App\Support\QuData::people()),
        roles: @json(\App\Support\QuData::roles()),
        ncs: @json(\App\Support\QuData::ncs()),
        audits: @json(\App\Support\QuData::audits()),
        docs: @json(\App\Support\QuData::controlledDocs()),
        indicators: @json(\App\Support\QuData::indicators()),
        trainings: @json(\App\Support\QuData::trainings()),
        standards: @json(\App\Support\QuData::standards()),
        certifications: @json(\App\Support\QuData::certifications()),
        organization: @json(\App\Support\QuData::organization()),
        policyGuidelines: @json(\App\Support\QuData::policyGuidelines()),
        ncOrigins: @json(\App\Support\QuData::NC_ORIGINS),
        ncSeverities: @json(\App\Support\QuData::NC_SEVERITIES),
        ncFlow: @json(\App\Support\QuData::NC_FLOW),
        actionKinds: @json(\App\Support\QuData::ACTION_KINDS),
        docStatuses: @json(\App\Support\QuData::DOC_STATUSES),
        causeCategories: @json(\App\Support\QuData::CAUSE_CATEGORIES),
        auditResults: @json(\App\Support\QuData::AUDIT_RESULTS),
        user: @json(session('user')),
        demo: { email: @json(\App\Support\MockUsers::DEMO_EMAIL), password: @json(\App\Support\MockUsers::DEMO_PASSWORD) },
    };
</script>
@stack('head')
