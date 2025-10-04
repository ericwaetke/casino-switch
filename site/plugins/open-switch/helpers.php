<?php

/**
 * Open Switch Plugin Helpers
 *
 * This file contains helper functions and examples for using the open-switch
 * plugin state throughout your Kirby site.
 */

/**
 * Check if the site is currently "open"
 *
 * @return bool
 */
function isOpen(): bool {
    $state = site()->getOpenSwitchState();

    // Handle Kirby Field objects
    if (is_object($state) && method_exists($state, 'toBool')) {
        return $state->toBool();
    }

    // Handle string values
    if (is_string($state)) {
        return filter_var($state, FILTER_VALIDATE_BOOLEAN);
    }

    // Handle boolean values
    return (bool) $state;
}

/**
 * Get a human-readable status message
 *
 * @return string
 */
function getOpenStatusMessage(): string {
    return isOpen() ? 'We are currently open!' : 'We are currently closed.';
}

/**
 * Get CSS class based on open state
 *
 * @return string
 */
function getOpenStatusClass(): string {
    return isOpen() ? 'site-open' : 'site-closed';
}

/**
 * Conditional content based on open state
 *
 * @param string $openContent Content to show when open
 * @param string $closedContent Content to show when closed
 * @return string
 */
function conditionalContent(string $openContent, string $closedContent): string {
    return isOpen() ? $openContent : $closedContent;
}

/**
 * Example usage in templates:
 *
 * <!-- Check if site is open -->
 * <?php if (isOpen()): ?>
 *     <div class="alert alert-success">
 *         <?= getOpenStatusMessage() ?>
 *     </div>
 * <?php else: ?>
 *     <div class="alert alert-warning">
 *         <?= getOpenStatusMessage() ?>
 *     </div>
 * <?php endif ?>
 *
 * <!-- Add CSS class to body -->
 * <body class="<?= getOpenStatusClass() ?>">
 *
 * <!-- Conditional content -->
 * <div class="business-hours">
 *     <?= conditionalContent(
 *         'Visit us now! We\'re open for business.',
 *         'We\'re currently closed. Please check our opening hours.'
 *     ) ?>
 * </div>
 *
 * <!-- JavaScript integration -->
 * <script>
 * // Fetch current status via API
 * fetch('/api/open-switch')
 *     .then(response => response.json())
 *     .then(data => {
 *         if (data.success) {
 *             console.log('Site is open:', data.data.open);
 *             document.body.classList.toggle('site-open', data.data.open);
 *             document.body.classList.toggle('site-closed', !data.data.open);
 *         }
 *     });
 *
 * // Update status via API
 * function updateOpenStatus(isOpen) {
 *     fetch('/api/open-switch', {
 *         method: 'POST',
 *         headers: {
 *             'Content-Type': 'application/json',
 *         },
 *         body: JSON.stringify({ open: isOpen })
 *     })
 *     .then(response => response.json())
 *     .then(data => {
 *         if (data.success) {
 *             console.log('Status updated:', data.data.message);
 *             location.reload(); // Refresh page to show new state
 *         } else {
 *             console.error('Error:', data.error);
 *         }
 *     });
 * }
 * </script>
 */
