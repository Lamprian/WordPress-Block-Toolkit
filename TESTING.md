# Testing

Static checks: PHP syntax, JavaScript syntax, JSON metadata and ZIP integrity. No live WordPress installation was used.

Before release, install on staging and verify:
1. Activation with WP_DEBUG enabled; inspect PHP and browser logs.
2. Insert, edit, save and reopen every block; check validation and frontend output.
3. Test tabs with keyboard, counters with reduced motion, countdown timezone/expiry, comparison slider and post category filtering.
4. Test core styling controls after saving and reopening; check responsive visibility on published pages.
5. Save admin settings, verify inserter restrictions and existing content preservation; test administrator permissions and nonces.
6. Check desktop, tablet and mobile in a block theme and a classic theme.
