@extends('layouts.app')

@section('title', 'Clearpath Screening')
@section('meta_description', 'Columbus background checks with consent capture, package SLAs, and result notes on one employer file — so hiring desks stop chasing status emails.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearpath<br>Screening</h1>
        <p>Columbus background checks with consent capture, package SLAs, and result notes on one employer file — so hiring desks stop chasing status emails.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Open a screening account</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Compare check packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearpath Screening offers employment packages, tenant packages, MVR pulls, education verifications, continuous monitoring seats, and rush adjudication support across central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['employment-package','Employment Package','Consent-first criminal and history scopes.','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
                ['tenant-package','Tenant Package','Rental screens with SLA notes.','https://images.unsplash.com/photo-1568992687947-868a62a9f521?auto=format&fit=crop&w=1600&q=80'],
                ['rush-adjudication','Rush Adjudication','Expedited review when deadlines tighten.','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why central Ohio employers use Clearpath</h2>
        <p class="lede">A screening desk that treats consent, package scope, and turnaround as tracked work — not a portal black box.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Consent on the job</h3>
                <p>Authorizations attach before searches begin.</p>
            </div>
            <div class="panel">
                <h3>Package SLAs</h3>
                <p>Employment, tenant, and MVR scopes show expected windows.</p>
            </div>
            <div class="panel">
                <h3>ERP result boards</h3>
                <p>Invoices and appointments share the same client record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearpath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>74</strong> Open screens</div>
                    <div class="metric"><strong>$61k</strong> Monthly volume</div>
                    <div class="metric"><strong>19</strong> Rush due</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
