# Open Switch Plugin for Kirby CMS

A simple yet powerful plugin that allows you to manage an "open/closed" state for your Kirby website. Perfect for businesses, restaurants, or any site that needs to dynamically show availability status.

## Features

- **REST API endpoints** for getting and setting the open state
- **Template helpers** for easy integration in your Kirby templates
- **Site methods** for programmatic access from anywhere in Kirby
- **Persistent storage** using Kirby's site options
- **Real-time updates** with JavaScript integration
- **Admin controls** for easy state management

## Installation

1. Copy the `open-switch` folder to your `site/plugins/` directory
2. The plugin will be automatically loaded by Kirby

## Configuration

Add configuration to your `site/config/config.php`:

```php
return [
    'ericwaetke.open-switch' => [
        'defaultState' => false,
        'apiKey' => 'your-secure-api-key-here'
    ],
    'api' => [
        'allowInsecure' => true // Set to false in production
    ]
];
```

## API Endpoints

### GET /api/open-switch

Retrieves the current open state.

**Response:**
```json
{
    "success": true,
    "data": {
        "open": true,
        "timestamp": 1672531200
    }
}
```

### POST /api/open-switch

Updates the open state.

**Request Body:**
```json
{
    "open": true
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "open": true,
        "timestamp": 1672531200,
        "message": "Open state updated successfully"
    }
}
```

## Template Usage

### Helper Functions

The plugin provides several helper functions for use in your templates:

```php
// Check if the site is open
<?php if (isOpen()): ?>
    <p>We're open!</p>
<?php else: ?>
    <p>We're closed.</p>
<?php endif ?>

// Get status message
<p><?= getOpenStatusMessage() ?></p>

// Get CSS class
<body class="<?= getOpenStatusClass() ?>">

// Conditional content
<?= conditionalContent(
    'We are open for business!',
    'Sorry, we are currently closed.'
) ?>
```

### Site Methods

You can also use the built-in site methods:

```php
// Get current state
$isOpen = site()->getOpenSwitchState();

// Set state programmatically
site()->setOpenSwitchState(true);
```

## JavaScript Integration

### Fetch Current Status

```javascript
fetch('/api/open-switch')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Site is open:', data.data.open);
        }
    });
```

### Update Status

```javascript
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
            console.log('Status updated successfully');
        }
    });
}
```

## Use Cases

### Restaurant/Cafe
- Show "Open" or "Closed" status on your homepage
- Display different menus or prices based on open state
- Enable/disable online ordering

### Online Store
- Control product availability
- Show maintenance mode
- Manage limited-time offers

### Service Business
- Indicate availability for bookings
- Show emergency contact when closed
- Control live chat availability

### Event Management
- Show registration status
- Control access to event materials
- Display countdown timers

## Example Implementation

Here's a complete example for a restaurant homepage:

```php
<?php snippet('header') ?>

<main class="<?= getOpenStatusClass() ?>">
    <div class="hero">
        <h1><?= $page->title() ?></h1>
        
        <!-- Status Banner -->
        <?php if (isOpen()): ?>
            <div class="status-open">
                <h2>🍽️ We're Open!</h2>
                <p>Come dine with us or order online</p>
                <a href="/menu" class="btn btn-primary">View Menu</a>
            </div>
        <?php else: ?>
            <div class="status-closed">
                <h2>😴 We're Closed</h2>
                <p>We'll be back tomorrow at 9 AM</p>
                <a href="/hours" class="btn btn-secondary">View Hours</a>
            </div>
        <?php endif ?>
    </div>

    <!-- Conditional Content -->
    <section class="main-content">
        <?= conditionalContent(
            $page->openContent()->kirbytext(),
            $page->closedContent()->kirbytext()
        ) ?>
    </section>
</main>

<?php snippet('footer') ?>
```

## CSS Styling

Use the provided CSS classes to style your content:

```css
.site-open {
    /* Styles when open */
}

.site-closed {
    /* Styles when closed */
}

.status-open {
    background-color: #d4edda;
    color: #155724;
}

.status-closed {
    background-color: #f8d7da;
    color: #721c24;
}
```

## Admin Panel Integration

For admin users, you can add controls to easily toggle the state:

```php
<?php if ($kirby->user() && $kirby->user()->isAdmin()): ?>
    <div class="admin-controls">
        <h4>Site Status Control</h4>
        <p>Current: <?= isOpen() ? 'OPEN' : 'CLOSED' ?></p>
        
        <button onclick="updateOpenStatus(true)">Set Open</button>
        <button onclick="updateOpenStatus(false)">Set Closed</button>
    </div>
<?php endif ?>
```

## Hooks and Events

The plugin includes a hook that logs state changes:

```php
'hooks' => [
    'site.update:after' => function ($newSite, $oldSite) {
        // Logs when the open state changes
    }
]
```

## Data Storage

The open state is stored in Kirby's site options as `openSwitchState`. This ensures:
- Persistence across server restarts
- Easy backup with your content
- No additional database requirements

## Security Considerations

- The API endpoints are public by default
- For production use, consider adding authentication
- Set `allowInsecure` to `false` in production config
- Validate API requests on sensitive operations

## Troubleshooting

### State Not Persisting
- Check that your `site` folder is writable
- Ensure Kirby has permission to write to the cache folder

### API Endpoints Not Working
- Verify your `.htaccess` file includes Kirby's routing rules
- Check that `api.allowInsecure` is enabled in development

### Helper Functions Not Available
- Ensure the `helpers.php` file is included
- Check for PHP syntax errors in the plugin files

## Contributing

Feel free to submit issues and enhancement requests!

## License

MIT License - see LICENSE file for details.

## Author

Eric Wätke - [email@ericwaetke.com](mailto:email@ericwaetke.com)
