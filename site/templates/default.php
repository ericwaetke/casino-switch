<h1><?= $page->title() ?></h1>
<?php snippet('header') ?>

<main class="<?= getOpenStatusClass() ?>">
    <div class="container">
        <h1><?= $page->title() ?></h1>

        <!-- Open/Closed Status Banner -->
        <div class="status-banner">
            <?php if (isOpen()): ?>
                <div class="alert alert-success">
                    <h2>🟢 <?= getOpenStatusMessage() ?></h2>
                    <p>Welcome! We're ready to serve you.</p>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <h2>🔴 <?= getOpenStatusMessage() ?></h2>
                    <p>We'll be back soon. Please check our opening hours.</p>
                </div>
            <?php endif ?>
        </div>

        <!-- Conditional Content Based on Open State -->
        <section class="main-content">
            <?= conditionalContent(
                '<div class="open-content">
                    <h3>What we\'re offering today:</h3>
                    <ul>
                        <li>Full service available</li>
                        <li>Online orders being processed</li>
                        <li>Customer support is live</li>
                    </ul>
                    <button class="btn btn-primary">Place Order Now</button>
                </div>',
                '<div class="closed-content">
                    <h3>While we\'re closed:</h3>
                    <ul>
                        <li>Browse our catalog</li>
                        <li>Sign up for notifications</li>
                        <li>Contact us via email</li>
                    </ul>
                    <button class="btn btn-secondary">Notify Me When Open</button>
                </div>'
            ) ?>
        </section>

        <!-- Admin Controls (only show if user has admin access) -->
        <?php if ($kirby->user() && $kirby->user()->role()->name() === 'admin'): ?>
            <section class="admin-controls" style="border-top: 1px solid #ccc; margin-top: 2rem; padding-top: 1rem;">
                <h4>Admin Controls</h4>
                <p>Current status: <strong><?= isOpen() ? 'OPEN' : 'CLOSED' ?></strong></p>

                <div class="switch-controls">
                    <button onclick="updateOpenStatus(true)" class="btn btn-success">
                        Set to OPEN
                    </button>
                    <button onclick="updateOpenStatus(false)" class="btn btn-danger">
                        Set to CLOSED
                    </button>
                </div>
            </section>
        <?php endif ?>

        <!-- Regular page content -->
        <section class="page-content">
            <?= $page->text()->kirbytext() ?>
        </section>
    </div>
</main>

<script>
// Real-time status checking
function checkStatus() {
    fetch('/api/open-switch')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const isCurrentlyOpen = data.data.open;

                // Update body class
                document.body.classList.toggle('site-open', isCurrentlyOpen);
                document.body.classList.toggle('site-closed', !isCurrentlyOpen);

                // Update status banner if it changed
                const currentDisplayedStatus = document.body.classList.contains('site-open');
                if (currentDisplayedStatus !== isCurrentlyOpen) {
                    // Status changed, reload page to update content
                    location.reload();
                }
            }
        })
        .catch(error => console.error('Error checking status:', error));
}

// Admin function to update status
function updateOpenStatus(isOpen) {
    fetch('/api/open-switch', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ open: isOpen })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Status updated:', data.data.message);
            // Reload page to show new state
            location.reload();
        } else {
            alert('Error updating status: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Network error occurred');
    });
}

// Check status every 30 seconds
setInterval(checkStatus, 30000);

// Check status on page load
document.addEventListener('DOMContentLoaded', checkStatus);
</script>

<style>
.site-open .status-banner .alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
}

.site-closed .status-banner .alert-warning {
    background-color: #fff3cd;
    border-color: #ffeaa7;
    color: #856404;
}

.admin-controls {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.5rem;
    margin-top: 2rem;
}

.switch-controls {
    margin-top: 1rem;
}

.switch-controls button {
    margin-right: 0.5rem;
}

.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 0.25rem;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-success {
    background-color: #28a745;
    color: white;
}

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.alert {
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: 0.25rem;
}

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 1rem;
}

@media (max-width: 768px) {
    .switch-controls button {
        display: block;
        width: 100%;
        margin-bottom: 0.5rem;
        margin-right: 0;
    }
}
</style>

<?php snippet('footer') ?>
