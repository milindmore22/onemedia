/**
 * WordPress dependencies
 */
import { expect, test } from '@wordpress/e2e-test-utils-playwright';

test.describe( 'plugin activation', () => {
	test( 'should activate and deactivate the plugin', async ( {
		admin,
		page,
	} ) => {
		await admin.visitAdminPage( '/plugins.php' );

		// Helper to dismiss the onboarding modal if present.
		const dismissOnboardingModal = async () => {
			const modal = page.locator( '#onemedia-site-selection-modal' );
			const backdrop = page.locator(
				'body.onemedia-site-selection-modal'
			);

			if ( await modal.isVisible() ) {
				await modal.evaluate( ( el ) => {
					el.remove();
				} );
			}

			if ( await backdrop.isVisible() ) {
				await backdrop.evaluate( ( el ) => {
					el.classList.remove( 'onemedia-site-selection-modal' );
				} );
			}
		};

		const pluginRow = page.locator(
			'tr[data-plugin="onemedia/onemedia.php"]'
		);
		await expect( pluginRow ).toBeVisible();

		// Dismiss modal before interacting with plugin row.
		await dismissOnboardingModal();

		// If the plugin is already active, deactivate it first to start clean.
		const deactivateLinkAtStart = pluginRow.getByRole( 'link', {
			name: /^Deactivate/,
		} );
		if ( await deactivateLinkAtStart.isVisible() ) {
			await Promise.all( [
				page.waitForURL( /plugins.php/ ),
				deactivateLinkAtStart.click(),
			] );
			await dismissOnboardingModal();
		}

		const activateLink = pluginRow.getByRole( 'link', {
			name: /^Activate/,
		} );

		await Promise.all( [
			page.waitForURL( /plugins.php/ ),
			activateLink.click(),
		] );

		const deactivateLink = pluginRow.getByRole( 'link', {
			name: /^Deactivate/,
		} );

		await expect( deactivateLink ).toBeVisible( { timeout: 10000 } );

		// Dismiss modal again after activation.
		await dismissOnboardingModal();

		await Promise.all( [
			page.waitForURL( /plugins.php/ ),
			deactivateLink.click(),
		] );

		const activateLinkAfter = pluginRow.getByRole( 'link', {
			name: /^Activate/,
		} );

		await expect( activateLinkAfter ).toBeVisible( { timeout: 10000 } );
	} );
} );
