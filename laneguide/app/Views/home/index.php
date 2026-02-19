<section class="hero">
    <h1>The Trusted Lender Directory Since 1957</h1>
    <p class="hero-sub">Access 160,000+ lenders &mdash; payoff contacts, REO managers, routing numbers, and successor history &mdash; all in one place.</p>
    <?php if (!isLoggedIn()): ?>
        <div class="hero-actions">
            <a href="/register" class="btn btn-primary btn-lg">Start Your Subscription</a>
            <a href="/login" class="btn btn-outline btn-lg">Login</a>
        </div>
    <?php else: ?>
        <a href="/search" class="btn btn-primary btn-lg">Open Search Toolbox</a>
    <?php endif; ?>
</section>

<section class="features">
    <div class="feature-grid">
        <div class="feature-card">
            <h3>Lender Search</h3>
            <p>Search by name or location across 160,000+ open and closed institutions.</p>
        </div>
        <div class="feature-card">
            <h3>Payoff Contacts (DemandFast)</h3>
            <p>Quickly find the right payoff department for any lender.</p>
        </div>
        <div class="feature-card">
            <h3>REO Asset Managers</h3>
            <p>Locate REO contacts for loss mitigation and asset management.</p>
        </div>
        <div class="feature-card">
            <h3>Successor History (LenderTrace)</h3>
            <p>Track merged and closed lenders to find the current servicer.</p>
        </div>
        <div class="feature-card">
            <h3>Routing Number Search</h3>
            <p>Look up any bank by routing number instantly.</p>
        </div>
        <div class="feature-card">
            <h3>Deposit Verification (VOD)</h3>
            <p>Find VOD contacts for verification of deposit requests.</p>
        </div>
    </div>
</section>

<section class="cta-banner">
    <h2>Trusted by Attorneys, Escrow Officers, and Mortgage Professionals</h2>
    <p>Subscribe today and get instant access to the most comprehensive lender database available.</p>
    <a href="/products" class="btn btn-primary btn-lg">View Pricing</a>
</section>
