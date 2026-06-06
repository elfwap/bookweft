<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div class="container mt-5">
    <h1 class="mb-4">Buy Tokens</h1>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="card-title">🌱 Starter</h3>
                    <h2 class="display-4 mb-2">100</h2>
                    <p class="text-muted mb-4">Tokens</p>
                    <h4 class="text-success mb-4">$4.99</h4>
                    <button class="btn btn-primary btn-lg w-100 purchase-btn" data-package="small">Buy Now</button>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center border-primary" style="border-width: 3px;">
                <div class="card-body">
                    <span class="badge bg-primary position-absolute" style="top: 10px; right: 10px;">POPULAR</span>
                    <h3 class="card-title">⭐ Standard</h3>
                    <h2 class="display-4 mb-2">500</h2>
                    <p class="text-muted mb-4">Tokens</p>
                    <h4 class="text-success mb-4">$19.99</h4>
                    <button class="btn btn-primary btn-lg w-100 purchase-btn" data-package="medium">Buy Now</button>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="card-title">👑 Premium</h3>
                    <h2 class="display-4 mb-2">1200</h2>
                    <p class="text-muted mb-4">Tokens</p>
                    <h4 class="text-success mb-4">$39.99</h4>
                    <button class="btn btn-primary btn-lg w-100 purchase-btn" data-package="large">Buy Now</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-6 offset-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">💡 Token Info</h5>
                    <ul>
                        <li>1 Token = $0.01</li>
                        <li>Use tokens to unlock premium chapters</li>
                        <li>Tokens never expire</li>
                        <li>Get bonus tokens from watching ads</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('<?= env('STRIPE_PUBLIC_KEY') ?>');
    
    document.querySelectorAll('.purchase-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const package_name = this.dataset.package;
            
            fetch('<?= $this->Url->build(['action' => 'purchase']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ package: package_name })
            })
            .then(response => response.json())
            .then(data => {
                if (data.sessionId) {
                    stripe.redirectToCheckout({ sessionId: data.sessionId });
                } else if (data.error) {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
</script>
