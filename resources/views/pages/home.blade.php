@extends('layouts.app')

@section('title', 'Deedpath Realty')
@section('meta_description', 'Denver residential brokerage with showing logs, offer timelines, and closing checklists in one ops stack — so your deal status is never a guess.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Deedpath<br>Realty</h1>
        <p>Denver residential brokerage with showing logs, offer timelines, and closing checklists in one ops stack — so your deal status is never a guess.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a buyer consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See brokerage services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Deedpath handles buyer representation, seller listing strategy, showing coordination, offer negotiation support, closing management, and relocation onboarding across metro Denver.</p>
        <div class="grid-3">
            @foreach([
                ['buyer-representation','Buyer Representation','Search, showings, and offer strategy.','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
                ['seller-listing','Seller Listing','Pricing, prep, and launch windows.','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['closing-management','Closing Management','Checklists through funded close.','https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver clients choose Deedpath</h2>
        <p class="lede">Agents who publish showing notes, contingency clocks, and closing tasks — tracked like a project, not a pile of texts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Showing notes that stick</h3>
                <p>Every tour logs feedback so pricing talks stay grounded.</p>
            </div>
            <div class="panel">
                <h3>Offer clocks visible</h3>
                <p>Contingency and response deadlines live on the deal record.</p>
            </div>
            <div class="panel">
                <h3>Closing checklists</h3>
                <p>Inspections, title, and wire steps stay assigned until done.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Deedpath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Active deals</div>
                    <div class="metric"><strong>$9.4M</strong> Pipeline</div>
                    <div class="metric"><strong>64</strong> Showings/mo</div>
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
